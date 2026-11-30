<?php

/**
 * @author     Faiz Muhammad Syam, S.Kom, M.TI
 * @e-mail     faizmsyam@gmail.com
 * @license    FMS Signature
 */

namespace App\Modules\Users\Controllers\Backend;

use App\Core\FMSBackendController;
use App\Modules\Privileges\Repositories\FMSDatabasePrivilegesManagementRepository;
use Throwable;

final class FMSUsersBackendController extends FMSBackendController
{
    public function index(): string
    {
        $this->requireBackendPermission('users.read');

        return $this->fmsLayout('index', ['groupFilterOptions' => $this->groupFilterOptions()]);
    }

    /**
     * Opsi filter kelompok; kosong bila tidak punya izin baca grup user.
     *
     * @return list<array{id: int, name: string}>
     */
    private function groupFilterOptions(): array
    {
        $permissions = $this->refreshActiveGroupPermissions((int) $this->session->get('fms_backend_user_id'));
        $isSuperAdministrator = in_array('*', $permissions, true);
        if (! $isSuperAdministrator && ! in_array('users.read_groups', $permissions, true)) {
            return [];
        }

        try {
            $groupRows = (new FMSDatabasePrivilegesManagementRepository())->paginateGroups(1, 100, [
                'exclude_super_administrator' => ! $isSuperAdministrator,
            ])['items'] ?? [];
        } catch (Throwable $lookupException) {
            log_message('error', 'Users group filter lookup failed: {message}', [
                'message' => $lookupException->getMessage(),
            ]);

            return [];
        }

        return array_map(static fn (array $groupRow): array => [
            'id'   => (int) ($groupRow['id'] ?? 0),
            'name' => (string) ($groupRow['name'] ?? ''),
        ], $groupRows);
    }
}
