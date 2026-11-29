<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\BaseConnection;
use CodeIgniter\Database\Migration;

/**
 * Jejak audit pemblokiran akun.
 *
 * blocked_at     : kapan akun diblokir (NULL = tidak diblokir).
 * blocked_by     : id admin yang memblokir.
 * blocked_reason : keterangan blokir yang ditampilkan di panel admin.
 *
 * Status akun tetap disimpan di kolom `status` ('banned'); kolom ini hanya
 * melengkapi dengan alasan dan jejak pelaku agar pemulihan bisa diaudit.
 *
 * Idempoten: aman dijalankan berulang kali.
 */
final class AddBlockColumnsToUsers20261129 extends Migration
{
    public function up(): void
    {
        /** @var BaseConnection $db */
        $db = db_connect();

        $newColumns = [];

        if (! $db->fieldExists('blocked_at', 'm_users')) {
            $newColumns['blocked_at'] = [
                'type'    => 'DATETIME',
                'null'    => true,
                'default' => null,
                'after'   => 'locked_until',
            ];
        }

        if (! $db->fieldExists('blocked_by', 'm_users')) {
            $newColumns['blocked_by'] = [
                'type'     => 'INT',
                'unsigned' => true,
                'null'     => true,
                'default'  => null,
                'after'    => 'blocked_at',
            ];
        }

        if (! $db->fieldExists('blocked_reason', 'm_users')) {
            $newColumns['blocked_reason'] = [
                'type'    => 'VARCHAR',
                'constraint' => 500,
                'null'    => true,
                'default' => null,
                'after'   => 'blocked_by',
            ];
        }

        if ($newColumns !== []) {
            $this->forge->addColumn('m_users', $newColumns);
        }

        /* Akun yang sudah berstatus banned sebelum migrasi ini tetap konsisten. */
        $db->query(
            'UPDATE ' . $db->prefixTable('m_users')
            . " SET blocked_at = COALESCE(updated_at, created_at) WHERE status = 'banned' AND blocked_at IS NULL"
        );
    }

    public function down(): void
    {
        /** @var BaseConnection $db */
        $db = db_connect();

        foreach (['blocked_reason', 'blocked_by', 'blocked_at'] as $columnName) {
            if ($db->fieldExists($columnName, 'm_users')) {
                $this->forge->dropColumn('m_users', $columnName);
            }
        }
    }
}
