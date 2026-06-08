<?php

namespace Tests\Feature;

use App\Models\Branch;
use App\Models\Tenant;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BranchManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_branch(): void
    {
        $user = $this->adminUser();

        $this->actingAs($user)
            ->get('/master-data/branches/create')
            ->assertOk()
            ->assertSee('branchLocationMap');

        $this->actingAs($user)
            ->post('/master-data/branches', [
                'code' => 'CBG-001',
                'name' => 'Cabang Utama',
                'address' => 'Jl. Pendidikan No. 1',
                'phone' => '08123456789',
                'email' => 'utama@bimbel.test',
                'latitude' => '-6.2000000',
                'longitude' => '106.8166660',
                'attendance_radius_meters' => '150',
                'is_active' => '1',
            ])
            ->assertRedirect('/master-data/branches');

        $this->assertDatabaseHas('branches', [
            'tenant_id' => $user->tenant_id,
            'code' => 'CBG-001',
            'name' => 'Cabang Utama',
            'attendance_radius_meters' => 150,
            'is_active' => true,
        ]);
    }

    public function test_admin_only_sees_current_tenant_branches(): void
    {
        $user = $this->adminUser();
        $otherTenant = Tenant::factory()->create();

        Branch::factory()->create([
            'tenant_id' => $user->tenant_id,
            'name' => 'Cabang Tenant Sendiri',
        ]);
        Branch::factory()->create([
            'tenant_id' => $otherTenant->id,
            'name' => 'Cabang Tenant Lain',
        ]);

        $this->actingAs($user)
            ->get('/master-data/branches')
            ->assertOk()
            ->assertSee('Cabang Tenant Sendiri')
            ->assertDontSee('Cabang Tenant Lain');
    }

    public function test_admin_can_update_branch(): void
    {
        $user = $this->adminUser();
        $branch = Branch::factory()->create([
            'tenant_id' => $user->tenant_id,
        ]);

        $this->actingAs($user)
            ->put('/master-data/branches/'.$branch->id, [
                'code' => $branch->code,
                'name' => 'Cabang Diperbarui',
                'address' => 'Alamat baru',
                'phone' => null,
                'email' => null,
                'latitude' => null,
                'longitude' => null,
                'attendance_radius_meters' => '75',
                'is_active' => '0',
            ])
            ->assertRedirect('/master-data/branches');

        $this->assertDatabaseHas('branches', [
            'id' => $branch->id,
            'name' => 'Cabang Diperbarui',
            'attendance_radius_meters' => 75,
            'is_active' => false,
        ]);
    }

    public function test_admin_can_delete_branch(): void
    {
        $user = $this->adminUser();
        $branch = Branch::factory()->create([
            'tenant_id' => $user->tenant_id,
        ]);

        $this->actingAs($user)
            ->delete('/master-data/branches/'.$branch->id)
            ->assertRedirect('/master-data/branches');

        $this->assertDatabaseMissing('branches', [
            'id' => $branch->id,
        ]);
    }

    public function test_user_without_branch_permission_is_forbidden(): void
    {
        $tenant = Tenant::factory()->create();
        $this->seed(RolePermissionSeeder::class);

        $user = User::factory()->create([
            'tenant_id' => $tenant->id,
        ]);
        $user->assignRole('siswa');

        $this->actingAs($user)
            ->get('/master-data/branches')
            ->assertForbidden();
    }

    private function adminUser(): User
    {
        $tenant = Tenant::factory()->create();
        $this->seed(RolePermissionSeeder::class);

        $user = User::factory()->create([
            'tenant_id' => $tenant->id,
        ]);
        $user->assignRole('admin-bimbel');

        return $user;
    }
}
