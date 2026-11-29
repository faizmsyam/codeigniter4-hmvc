<?php
namespace App\Database\Migrations;
use CodeIgniter\Database\BaseConnection;
use CodeIgniter\Database\Migration;
use RuntimeException;
/**
 * Permission khusus blokir akun pengguna.
 *
 * Sebelumnya block/unblock memakai users.change_status (toggle aktif/nonaktif),
 * sehingga grup yang hanya boleh mengubah status ikut bisa memblokir akun.
 * Keduanya kini punya permission terpisah: users.block dan users.unblock.
 *
 * Grup Administrator otomatis mendapat keduanya; grup lain yang sudah punya
 * users.change_status hanya diberi users.block bila pernah memakai fitur
 * blokir (ditandai adanya log users.blocked).
 *
 * Idempoten: aman dijalankan berulang kali.
 */
final class AddBlockUnblockPermissionsToUsers20261129 extends Migration
{
    private const PERMISSIONS = [
        'users.block' => [
            'action_name' => 'block',
            'description' => 'Hak block pada modul users.',
        ],
        'users.unblock' => [
            'action_name' => 'unblock',
            'description' => 'Hak unblock pada modul users.',
        ],
    ];

    public function up(): void
    {
        /** @var BaseConnection $db */
        $db = db_connect();
        $ts = date('Y-m-d H:i:s');
        $db->transStart();

        $permissionIds = [];
        $permTable = $db->table('c_permissions');
        foreach (self::PERMISSIONS as $key => $definition) {
            $existing = $permTable->where('permission_key', $key)->get()->getRowArray();
            if ($existing !== null) {
                $permissionIds[$key] = (int) $existing['id'];
                $permTable->where('id', $permissionIds[$key])->update([
                    'module_name' => 'users',
                    'action_name' => $definition['action_name'],
                    'is_active'   => 1,
                    'is_system'   => 0,
                    'deleted_by'  => null,
                    'deleted_at'  => null,
                    'updated_by'  => 1,
                    'updated_at'  => $ts,
                ]);
                continue;
            }
            $permTable->insert([
                'uuid'           => $this->uuid4(),
                'permission_key' => $key,
                'module_name'    => 'users',
                'action_name'    => $definition['action_name'],
                'description'    => $definition['description'],
                'is_active'      => 1,
                'is_system'      => 0,
                'created_by'     => 1,
                'created_at'     => $ts,
            ]);
            $permissionIds[$key] = (int) $db->insertID();
        }

        /* Petakan permission baru ke menu users. */
        $menu = $db->table('c_menus')->where('url', 'users')->get()->getRowArray();
        if ($menu !== null) {
            $mpTable = $db->table('t_menu_permissions');
            foreach ($permissionIds as $permissionId) {
                $exists = $mpTable
                    ->where('menu_id', (int) $menu['id'])
                    ->where('permission_id', $permissionId)
                    ->countAllResults() > 0;
                if (! $exists) {
                    $mpTable->insert([
                        'menu_id'       => (int) $menu['id'],
                        'permission_id' => $permissionId,
                        'created_by'    => 1,
                        'created_at'    => $ts,
                    ]);
                }
            }
        }

        /* Grup Administrator (id 2) selalu mendapat keduanya. */
        $gpTable = $db->table('t_group_permissions');
        foreach ($permissionIds as $permissionId) {
            $exists = $gpTable
                ->where('group_id', 2)
                ->where('permission_id', $permissionId)
                ->countAllResults() > 0;
            if (! $exists) {
                $gpTable->insert([
                    'group_id'      => 2,
                    'permission_id' => $permissionId,
                    'effect'        => 'allow',
                    'created_by'    => 1,
                    'created_at'    => $ts,
                ]);
            }
        }

        /* Grup lain yang punya users.change_status dan pernah memakai blokir
         * ikut mendapat users.block agar tombolnya tidak hilang. */
        $changeStatusPermission = $permTable->where('permission_key', 'users.change_status')->get()->getRowArray();
        if ($changeStatusPermission !== null) {
            $usedBlockGroupIds = $db->table('t_activity_logs')
                ->select('actor_user_id')
                ->where('event', 'users.blocked')
                ->get()
                ->getResultArray();
            $actorIds = array_values(array_filter(array_map(
                static fn (array $row): int => (int) ($row['actor_user_id'] ?? 0),
                $usedBlockGroupIds,
            )));
            if ($actorIds !== []) {
                $groupIds = $db->table('t_user_groups')
                    ->whereIn('user_id', $actorIds)
                    ->get()
                    ->getResultArray();
                $targetGroupIds = array_values(array_unique(array_map(
                    static fn (array $row): int => (int) ($row['group_id'] ?? 0),
                    $groupIds,
                )));
                foreach ($targetGroupIds as $groupId) {
                    if ($groupId === 2 || $groupId === 0) {
                        continue;
                    }
                    $hasChangeStatus = $gpTable
                        ->where('group_id', $groupId)
                        ->where('permission_id', (int) $changeStatusPermission['id'])
                        ->countAllResults() > 0;
                    if (! $hasChangeStatus) {
                        continue;
                    }
                    $exists = $gpTable
                        ->where('group_id', $groupId)
                        ->where('permission_id', $permissionIds['users.block'])
                        ->countAllResults() > 0;
                    if (! $exists) {
                        $gpTable->insert([
                            'group_id'      => $groupId,
                            'permission_id' => $permissionIds['users.block'],
                            'effect'        => 'allow',
                            'created_by'    => 1,
                            'created_at'    => $ts,
                        ]);
                    }
                }
            }
        }

        $db->transComplete();
        if (! $db->transStatus()) {
            throw new RuntimeException('AddBlockUnblockPermissionsToUsers gagal di-commit.');
        }
    }

    public function down(): void
    {
        /** @var BaseConnection $db */
        $db = db_connect();
        $keys = array_keys(self::PERMISSIONS);
        $rows = $db->table('c_permissions')->whereIn('permission_key', $keys)->get()->getResultArray();
        if ($rows === []) {
            return;
        }
        $db->transStart();
        $permissionIds = array_map(static fn (array $row): int => (int) $row['id'], $rows);
        $db->table('t_group_permissions')->whereIn('permission_id', $permissionIds)->delete();
        $db->table('t_menu_permissions')->whereIn('permission_id', $permissionIds)->delete();
        $db->table('c_permissions')->whereIn('id', $permissionIds)->delete();
        $db->transComplete();
    }

    private function uuid4(): string
    {
        $b    = random_bytes(16);
        $b[6] = chr((ord($b[6]) & 0x0f) | 0x40);
        $b[8] = chr((ord($b[8]) & 0x3f) | 0x80);
        $h    = bin2hex($b);
        return sprintf('%s-%s-%s-%s-%s',
            substr($h, 0, 8), substr($h, 8, 4), substr($h, 12, 4),
            substr($h, 16, 4), substr($h, 20, 12));
    }
}
