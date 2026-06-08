<?php

namespace Tests\Feature;

use App\Models\ParentProfile;
use App\Models\Student;
use App\Models\Tenant;
use App\Models\Tutor;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MasterDataModuleTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_update_tenant_profile(): void
    {
        $user = $this->adminUser();

        $this->actingAs($user)
            ->put('/master-data/tenant', [
                'name' => 'Bimbel Prima',
                'email' => 'prima@bimbel.test',
                'phone' => '081234',
                'address' => 'Jl. Belajar',
                'attendance_radius_meters' => 120,
                'latitude' => '-6.2000000',
                'longitude' => '106.8166660',
                'is_active' => '1',
            ])
            ->assertRedirect('/master-data/tenant');

        $this->assertDatabaseHas('tenants', [
            'id' => $user->tenant_id,
            'name' => 'Bimbel Prima',
            'attendance_radius_meters' => 120,
        ]);
    }

    public function test_admin_can_create_user_with_role(): void
    {
        $admin = $this->adminUser();

        $this->actingAs($admin)
            ->post('/master-data/users', [
                'name' => 'Tutor Baru',
                'email' => 'tutor@example.com',
                'password' => 'password',
                'password_confirmation' => 'password',
                'role_slug' => 'tutor',
                'is_active' => '1',
            ])
            ->assertRedirect('/master-data/users');

        $user = User::query()->where('email', 'tutor@example.com')->firstOrFail();

        $this->assertSame($admin->tenant_id, $user->tenant_id);
        $this->assertTrue($user->hasRole('tutor'));
    }

    public function test_admin_can_create_parent_student_and_link_them(): void
    {
        $admin = $this->adminUser();

        $this->actingAs($admin)
            ->post('/master-data/parents', [
                'user_id' => null,
                'name' => 'Budi Santoso',
                'phone' => '081111',
                'email' => 'budi@example.com',
                'address' => 'Jl. Orang Tua',
                'is_active' => '1',
            ])
            ->assertRedirect('/master-data/parents');

        $parent = ParentProfile::query()->firstOrFail();

        $this->actingAs($admin)
            ->post('/master-data/students', [
                'user_id' => null,
                'code' => 'SIS-001',
                'name' => 'Ani Santoso',
                'gender' => 'female',
                'birth_date' => '2012-01-10',
                'phone' => '082222',
                'address' => 'Jl. Siswa',
                'school_origin' => 'SD Harapan',
                'grade_level' => '6',
                'parent_ids' => [$parent->id],
                'relationship' => 'Ayah',
                'is_active' => '1',
            ])
            ->assertRedirect('/master-data/students');

        $student = Student::query()->where('code', 'SIS-001')->firstOrFail();

        $this->assertSame($admin->tenant_id, $student->tenant_id);
        $this->assertTrue($student->parents()->where('parent_profiles.id', $parent->id)->exists());
    }

    public function test_admin_can_create_student_with_login_account(): void
    {
        $admin = $this->adminUser();

        $this->actingAs($admin)
            ->post('/master-data/students', [
                'user_id' => null,
                'code' => 'SIS-LOGIN',
                'name' => 'Siswa Login',
                'gender' => 'male',
                'birth_date' => null,
                'phone' => null,
                'address' => null,
                'school_origin' => null,
                'grade_level' => null,
                'parent_ids' => [],
                'relationship' => null,
                'is_active' => '1',
                'login_email' => 'siswa.login@example.com',
                'login_password' => 'password',
                'login_password_confirmation' => 'password',
            ])
            ->assertRedirect('/master-data/students');

        $user = User::query()->where('email', 'siswa.login@example.com')->firstOrFail();
        $student = Student::query()->where('code', 'SIS-LOGIN')->firstOrFail();

        $this->assertSame($user->id, $student->user_id);
        $this->assertTrue($user->hasRole('siswa'));
    }

    public function test_admin_can_create_parent_with_login_account(): void
    {
        $admin = $this->adminUser();

        $this->actingAs($admin)
            ->post('/master-data/parents', [
                'user_id' => null,
                'name' => 'Orang Tua Login',
                'phone' => null,
                'email' => 'kontak.ortu@example.com',
                'address' => null,
                'is_active' => '1',
                'login_email' => 'ortu.login@example.com',
                'login_password' => 'password',
                'login_password_confirmation' => 'password',
            ])
            ->assertRedirect('/master-data/parents');

        $user = User::query()->where('email', 'ortu.login@example.com')->firstOrFail();
        $parent = ParentProfile::query()->where('name', 'Orang Tua Login')->firstOrFail();

        $this->assertSame($user->id, $parent->user_id);
        $this->assertTrue($user->hasRole('orang-tua'));
    }

    public function test_admin_can_create_tutor_with_login_account(): void
    {
        $admin = $this->adminUser();

        $this->actingAs($admin)
            ->post('/master-data/tutors', [
                'user_id' => null,
                'code' => 'TTR-LOGIN',
                'name' => 'Tutor Login',
                'phone' => null,
                'address' => null,
                'education' => null,
                'specialization' => null,
                'is_active' => '1',
                'login_email' => 'tutor.login@example.com',
                'login_password' => 'password',
                'login_password_confirmation' => 'password',
            ])
            ->assertRedirect('/master-data/tutors');

        $user = User::query()->where('email', 'tutor.login@example.com')->firstOrFail();
        $tutor = Tutor::query()->where('code', 'TTR-LOGIN')->firstOrFail();

        $this->assertSame($user->id, $tutor->user_id);
        $this->assertTrue($user->hasRole('tutor'));
    }

    public function test_one_user_account_cannot_be_linked_to_multiple_profiles(): void
    {
        $admin = $this->adminUser();
        $account = User::factory()->create([
            'tenant_id' => $admin->tenant_id,
        ]);

        $this->actingAs($admin)
            ->post('/master-data/parents', [
                'user_id' => $account->id,
                'name' => 'Budi Santoso',
                'phone' => '081111',
                'email' => 'budi@example.com',
                'address' => 'Jl. Orang Tua',
                'is_active' => '1',
            ])
            ->assertRedirect('/master-data/parents');

        $this->actingAs($admin)
            ->from('/master-data/students/create')
            ->post('/master-data/students', [
                'user_id' => $account->id,
                'code' => 'SIS-002',
                'name' => 'Akun Dipakai Lagi',
                'gender' => 'male',
                'birth_date' => null,
                'phone' => null,
                'address' => null,
                'school_origin' => null,
                'grade_level' => null,
                'parent_ids' => [],
                'relationship' => null,
                'is_active' => '1',
            ])
            ->assertRedirect('/master-data/students/create')
            ->assertSessionHasErrors('user_id');

        $this->assertDatabaseMissing('students', [
            'code' => 'SIS-002',
        ]);
    }

    public function test_admin_can_create_tutor(): void
    {
        $admin = $this->adminUser();

        $this->actingAs($admin)
            ->post('/master-data/tutors', [
                'user_id' => null,
                'code' => 'TTR-001',
                'name' => 'Rina Tutor',
                'phone' => '083333',
                'address' => 'Jl. Tutor',
                'education' => 'S1 Matematika',
                'specialization' => 'Matematika',
                'is_active' => '1',
            ])
            ->assertRedirect('/master-data/tutors');

        $this->assertDatabaseHas('tutors', [
            'tenant_id' => $admin->tenant_id,
            'code' => 'TTR-001',
            'name' => 'Rina Tutor',
        ]);
    }

    public function test_student_role_cannot_open_master_data_users(): void
    {
        $tenant = Tenant::factory()->create();
        $this->seed(RolePermissionSeeder::class);

        $user = User::factory()->create([
            'tenant_id' => $tenant->id,
        ]);
        $user->assignRole('siswa');

        $this->actingAs($user)
            ->get('/master-data/users')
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
