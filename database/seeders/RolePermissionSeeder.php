<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use App\Models\Tenant;
use Illuminate\Database\Seeder;

class RolePermissionSeeder extends Seeder
{
    /**
     * Seed the application's roles and permissions.
     */
    public function run(): void
    {
        $permissions = collect([
            ['Dashboard', 'dashboard.view', 'dashboard'],
            ['Kelola Tenant', 'tenants.manage', 'tenant'],
            ['Kelola User', 'users.manage', 'akses'],
            ['Kelola Cabang', 'branches.manage', 'master-data'],
            ['Kelola Siswa', 'students.manage', 'master-data'],
            ['Kelola Orang Tua', 'parents.manage', 'master-data'],
            ['Kelola Tutor', 'tutors.manage', 'master-data'],
            ['Kelola Program', 'programs.manage', 'akademik'],
            ['Kelola Kelas', 'classes.manage', 'akademik'],
            ['Lihat Jadwal', 'schedules.view', 'jadwal'],
            ['Kelola Jadwal', 'schedules.manage', 'jadwal'],
            ['Kelola Presensi', 'attendance.manage', 'presensi'],
            ['Presensi Mandiri', 'attendance.self', 'presensi'],
            ['Lihat Presensi', 'attendance.view', 'presensi'],
            ['Kelola Tagihan', 'billing.manage', 'keuangan'],
            ['Lihat Tagihan', 'billing.view', 'keuangan'],
            ['Kelola Materi', 'learning.manage', 'pembelajaran'],
            ['Lihat Materi', 'learning.view', 'pembelajaran'],
            ['Lihat Laporan', 'reports.view', 'laporan'],
        ])->mapWithKeys(function (array $permission): array {
            [$name, $slug, $group] = $permission;

            return [
                $slug => Permission::query()->updateOrCreate(
                    ['slug' => $slug],
                    [
                        'name' => $name,
                        'group_name' => $group,
                        'description' => 'Izin '.$name,
                    ],
                ),
            ];
        });

        $this->syncRole(null, 'Super Admin', 'super-admin', $permissions->keys()->all(), true);

        Tenant::query()->each(function (Tenant $tenant): void {
            $adminRole = $this->syncRole($tenant->id, 'Admin Bimbel', 'admin-bimbel', [
                'dashboard.view',
                'tenants.manage',
                'users.manage',
                'branches.manage',
                'students.manage',
                'parents.manage',
                'tutors.manage',
                'programs.manage',
                'classes.manage',
                'schedules.view',
                'schedules.manage',
                'attendance.manage',
                'attendance.view',
                'billing.manage',
                'billing.view',
                'learning.manage',
                'learning.view',
                'reports.view',
            ], true);

            $tenant->users()
                ->whereDoesntHave('roles')
                ->oldest()
                ->first()
                ?->assignRole($adminRole);

            $this->syncRole($tenant->id, 'Tutor', 'tutor', [
                'dashboard.view',
                'schedules.view',
                'attendance.manage',
                'learning.manage',
                'reports.view',
            ]);

            $this->syncRole($tenant->id, 'Siswa', 'siswa', [
                'dashboard.view',
                'schedules.view',
                'attendance.self',
                'billing.view',
                'learning.view',
            ]);

            $this->syncRole($tenant->id, 'Orang Tua', 'orang-tua', [
                'dashboard.view',
                'schedules.view',
                'attendance.view',
                'billing.view',
                'learning.view',
            ]);
        });
    }

    /**
     * @param  list<string>  $permissionSlugs
     */
    private function syncRole(?int $tenantId, string $name, string $slug, array $permissionSlugs, bool $system = false): Role
    {
        $role = Role::query()->updateOrCreate(
            [
                'tenant_id' => $tenantId,
                'slug' => $slug,
            ],
            [
                'name' => $name,
                'description' => 'Role '.$name.' untuk akses aplikasi bimbel.',
                'is_system' => $system,
            ],
        );

        $permissionIds = Permission::query()
            ->whereIn('slug', $permissionSlugs)
            ->pluck('id')
            ->all();

        $role->permissions()->sync($permissionIds);

        return $role;
    }
}
