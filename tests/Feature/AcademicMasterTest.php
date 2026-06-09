<?php

namespace Tests\Feature;

use App\Models\Branch;
use App\Models\Program;
use App\Models\Room;
use App\Models\Student;
use App\Models\StudyClass;
use App\Models\Tenant;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AcademicMasterTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_program_subject_room_and_class(): void
    {
        $admin = $this->adminUser();
        $branch = Branch::factory()->create(['tenant_id' => $admin->tenant_id]);

        $this->actingAs($admin)
            ->post('/academic/programs', [
                'code' => 'PRG-001',
                'name' => 'Intensif UTBK',
                'description' => 'Program persiapan UTBK.',
                'duration_months' => 6,
                'fee' => 2500000,
                'is_active' => '1',
            ])
            ->assertRedirect('/academic/programs');

        $program = Program::query()->where('code', 'PRG-001')->firstOrFail();

        $this->actingAs($admin)
            ->post('/academic/subjects', [
                'program_id' => $program->id,
                'code' => 'MTK',
                'name' => 'Matematika',
                'description' => 'Mapel matematika.',
                'is_active' => '1',
            ])
            ->assertRedirect('/academic/subjects');

        $this->actingAs($admin)
            ->post('/academic/rooms', [
                'branch_id' => $branch->id,
                'code' => 'R-101',
                'name' => 'Ruang 101',
                'capacity' => 20,
                'floor' => '1',
                'description' => null,
                'is_active' => '1',
            ])
            ->assertRedirect('/academic/rooms');

        $room = Room::query()->where('code', 'R-101')->firstOrFail();

        $this->actingAs($admin)
            ->post('/academic/classes', [
                'branch_id' => $branch->id,
                'program_id' => $program->id,
                'room_id' => $room->id,
                'code' => 'CLS-001',
                'name' => 'UTBK Pagi',
                'start_date' => '2026-07-01',
                'end_date' => '2026-12-31',
                'capacity' => 20,
                'is_active' => '1',
            ])
            ->assertRedirect('/academic/classes');

        $this->assertDatabaseHas('study_classes', [
            'tenant_id' => $admin->tenant_id,
            'code' => 'CLS-001',
            'program_id' => $program->id,
            'room_id' => $room->id,
        ]);
    }

    public function test_student_role_cannot_open_program_management(): void
    {
        $tenant = Tenant::factory()->create();
        $this->seed(RolePermissionSeeder::class);

        $user = User::factory()->create(['tenant_id' => $tenant->id]);
        $user->assignRole('siswa');

        $this->actingAs($user)
            ->get('/academic/programs')
            ->assertForbidden();
    }

    public function test_admin_can_manage_class_participants_from_dedicated_menu(): void
    {
        $admin = $this->adminUser();
        $branch = Branch::factory()->create(['tenant_id' => $admin->tenant_id]);
        $program = Program::query()->create([
            'tenant_id' => $admin->tenant_id,
            'code' => 'PRG-PESERTA',
            'name' => 'Program Peserta',
            'duration_months' => 3,
            'fee' => 1000000,
            'is_active' => true,
        ]);
        $room = Room::query()->create([
            'tenant_id' => $admin->tenant_id,
            'branch_id' => $branch->id,
            'code' => 'R-PESERTA',
            'name' => 'Ruang Peserta',
            'capacity' => 20,
            'is_active' => true,
        ]);
        $class = StudyClass::query()->create([
            'tenant_id' => $admin->tenant_id,
            'branch_id' => $branch->id,
            'program_id' => $program->id,
            'room_id' => $room->id,
            'code' => 'CLS-PESERTA',
            'name' => 'Kelas Peserta',
            'capacity' => 20,
            'is_active' => true,
        ]);
        $student = Student::query()->create([
            'tenant_id' => $admin->tenant_id,
            'code' => 'STD-PESERTA',
            'name' => 'Siswa Peserta',
            'gender' => 'male',
            'is_active' => true,
        ]);

        $this->actingAs($admin)
            ->get('/academic/participants')
            ->assertOk()
            ->assertSee('Kelas Peserta');

        $this->actingAs($admin)
            ->put(route('academic.participants.update', $class), [
                'student_ids' => [$student->id],
            ])
            ->assertRedirect('/academic/participants');

        $this->assertDatabaseHas('study_class_student', [
            'study_class_id' => $class->id,
            'student_id' => $student->id,
        ]);
    }

    private function adminUser(): User
    {
        $tenant = Tenant::factory()->create();
        $this->seed(RolePermissionSeeder::class);

        $user = User::factory()->create(['tenant_id' => $tenant->id]);
        $user->assignRole('admin-bimbel');

        return $user;
    }
}
