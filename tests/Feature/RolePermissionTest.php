<?php

namespace Tests\Feature;

use App\Models\Role;
use App\Models\Tenant;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RolePermissionTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_receive_role_and_permission(): void
    {
        $tenant = Tenant::factory()->create();
        $this->seed(RolePermissionSeeder::class);

        $user = User::factory()->create([
            'tenant_id' => $tenant->id,
        ]);

        $user->assignRole('admin-bimbel');

        $this->assertTrue($user->hasRole('admin-bimbel'));
        $this->assertTrue($user->hasPermission('users.manage'));
    }

    public function test_user_with_permission_can_open_user_access_page(): void
    {
        $tenant = Tenant::factory()->create();
        $this->seed(RolePermissionSeeder::class);

        $user = User::factory()->create([
            'tenant_id' => $tenant->id,
        ]);
        $user->assignRole('admin-bimbel');

        $this->actingAs($user)
            ->get('/admin/user-access')
            ->assertOk()
            ->assertSee('Role & Permission');
    }

    public function test_user_without_permission_is_forbidden_from_user_access_page(): void
    {
        $tenant = Tenant::factory()->create();
        $this->seed(RolePermissionSeeder::class);

        $user = User::factory()->create([
            'tenant_id' => $tenant->id,
        ]);
        $user->assignRole('siswa');

        $this->actingAs($user)
            ->get('/admin/user-access')
            ->assertForbidden();
    }

    public function test_super_admin_has_all_permissions(): void
    {
        $this->seed(RolePermissionSeeder::class);

        $user = User::factory()->create([
            'tenant_id' => null,
        ]);
        $role = Role::query()->where('slug', 'super-admin')->firstOrFail();

        $user->assignRole($role);

        $this->assertTrue($user->isSuperAdmin());
        $this->assertTrue($user->hasPermission('reports.view'));
    }

    public function test_super_admin_can_open_global_tenant_page(): void
    {
        Tenant::factory()->count(2)->create();
        $this->seed(RolePermissionSeeder::class);

        $user = User::factory()->create([
            'tenant_id' => null,
        ]);
        $user->assignRole('super-admin');

        $this->actingAs($user)
            ->get('/platform/tenants')
            ->assertOk()
            ->assertSee('Kelola Tenant');
    }

    public function test_super_admin_can_create_tenant_with_initial_admin(): void
    {
        $this->seed(RolePermissionSeeder::class);

        $user = User::factory()->create([
            'tenant_id' => null,
        ]);
        $user->assignRole('super-admin');

        $this->actingAs($user)
            ->post('/platform/tenants', [
                'name' => 'Bimbel Platform Baru',
                'slug' => 'bimbel-platform-baru',
                'email' => 'tenantbaru@example.com',
                'phone' => '08123456789',
                'address' => 'Jl. Tenant Baru',
                'attendance_radius_meters' => 100,
                'latitude' => null,
                'longitude' => null,
                'is_active' => '1',
                'admin_name' => 'Admin Tenant Baru',
                'admin_email' => 'admin.tenantbaru@example.com',
                'admin_password' => 'password',
                'admin_password_confirmation' => 'password',
            ])
            ->assertRedirect('/platform/tenants');

        $tenant = Tenant::query()->where('slug', 'bimbel-platform-baru')->firstOrFail();
        $admin = User::query()->where('email', 'admin.tenantbaru@example.com')->firstOrFail();

        $this->assertSame($tenant->id, $admin->tenant_id);
        $this->assertTrue($admin->hasRole('admin-bimbel'));
    }

    public function test_super_admin_can_update_tenant(): void
    {
        $tenant = Tenant::factory()->create();
        $this->seed(RolePermissionSeeder::class);

        $user = User::factory()->create([
            'tenant_id' => null,
        ]);
        $user->assignRole('super-admin');

        $this->actingAs($user)
            ->put('/platform/tenants/'.$tenant->id, [
                'name' => 'Tenant Diperbarui',
                'slug' => 'tenant-diperbarui',
                'email' => 'updated@example.com',
                'phone' => '080000',
                'address' => 'Alamat baru',
                'attendance_radius_meters' => 150,
                'latitude' => null,
                'longitude' => null,
                'is_active' => '0',
            ])
            ->assertRedirect('/platform/tenants');

        $this->assertDatabaseHas('tenants', [
            'id' => $tenant->id,
            'name' => 'Tenant Diperbarui',
            'slug' => 'tenant-diperbarui',
            'is_active' => false,
        ]);
    }

    public function test_admin_bimbel_cannot_open_global_tenant_page(): void
    {
        $tenant = Tenant::factory()->create();
        $this->seed(RolePermissionSeeder::class);

        $user = User::factory()->create([
            'tenant_id' => $tenant->id,
        ]);
        $user->assignRole('admin-bimbel');

        $this->actingAs($user)
            ->get('/platform/tenants')
            ->assertForbidden();
    }

    public function test_super_admin_cannot_open_tenant_scoped_profile_page(): void
    {
        $tenant = Tenant::factory()->create();
        $this->seed(RolePermissionSeeder::class);

        $user = User::factory()->create([
            'tenant_id' => $tenant->id,
        ]);
        $user->assignRole('super-admin');

        $this->actingAs($user)
            ->get('/master-data/tenant')
            ->assertForbidden();
    }
}
