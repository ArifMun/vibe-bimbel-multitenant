<?php

namespace Tests\Feature;

use App\Models\Branch;
use App\Models\LearningSession;
use App\Models\Program;
use App\Models\Room;
use App\Models\Student;
use App\Models\StudyClass;
use App\Models\Subject;
use App\Models\Tenant;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AttendanceModuleTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_record_attendance_with_geolocation_radius(): void
    {
        $admin = $this->userWithRole('admin-bimbel');
        [$branch, $session, $student] = $this->learningData($admin->tenant_id);

        $this->actingAs($admin)
            ->post('/attendance/records', [
                'learning_session_id' => $session->id,
                'student_id' => $student->id,
                'status' => 'present',
                'checked_in_at' => '2026-07-06T08:05',
                'latitude' => $branch->latitude,
                'longitude' => $branch->longitude,
                'notes' => 'Hadir tepat waktu.',
            ])
            ->assertRedirect('/attendance/records');

        $this->assertDatabaseHas('attendance_records', [
            'tenant_id' => $admin->tenant_id,
            'learning_session_id' => $session->id,
            'student_id' => $student->id,
            'status' => 'present',
            'within_radius' => true,
        ]);
    }

    public function test_student_can_self_attend_when_inside_branch_radius(): void
    {
        $tenant = Tenant::factory()->create();
        $this->seed(RolePermissionSeeder::class);
        [$branch, $session] = $this->learningData($tenant->id);
        $session->update(['status' => 'ongoing']);

        $user = User::factory()->create(['tenant_id' => $tenant->id]);
        $user->assignRole('siswa');
        $student = Student::query()->create([
            'tenant_id' => $tenant->id,
            'user_id' => $user->id,
            'code' => 'STD-SELF',
            'name' => 'Siswa Mandiri',
            'gender' => 'male',
            'is_active' => true,
        ]);
        $session->studyClass->students()->syncWithoutDetaching([
            $student->id => ['joined_at' => now()->toDateString()],
        ]);

        $this->actingAs($user)
            ->post(route('attendance.self.store', $session), [
                'latitude' => $branch->latitude,
                'longitude' => $branch->longitude,
            ])
            ->assertRedirect(route('attendance.self.index'));

        $this->assertDatabaseHas('attendance_records', [
            'tenant_id' => $tenant->id,
            'learning_session_id' => $session->id,
            'student_id' => $student->id,
            'status' => 'present',
            'within_radius' => true,
        ]);
    }

    public function test_student_cannot_self_attend_when_session_is_not_ongoing(): void
    {
        $tenant = Tenant::factory()->create();
        $this->seed(RolePermissionSeeder::class);
        [$branch, $session] = $this->learningData($tenant->id);

        $user = User::factory()->create(['tenant_id' => $tenant->id]);
        $user->assignRole('siswa');
        $student = Student::query()->create([
            'tenant_id' => $tenant->id,
            'user_id' => $user->id,
            'code' => 'STD-NOT-ONGOING',
            'name' => 'Siswa Belum Mulai',
            'gender' => 'male',
            'is_active' => true,
        ]);
        $session->studyClass->students()->syncWithoutDetaching([
            $student->id => ['joined_at' => now()->toDateString()],
        ]);

        $this->actingAs($user)
            ->from(route('attendance.self.index'))
            ->post(route('attendance.self.store', $session), [
                'latitude' => $branch->latitude,
                'longitude' => $branch->longitude,
            ])
            ->assertRedirect(route('attendance.self.index'))
            ->assertSessionHas('error', 'Presensi hanya bisa dilakukan saat status sesi Berlangsung.');

        $this->assertDatabaseMissing('attendance_records', [
            'tenant_id' => $tenant->id,
            'learning_session_id' => $session->id,
            'student_id' => $student->id,
        ]);
    }

    public function test_student_only_sees_sessions_from_enrolled_classes(): void
    {
        $tenant = Tenant::factory()->create();
        $this->seed(RolePermissionSeeder::class);
        [, $ownedSession] = $this->learningData($tenant->id);
        [, $otherSession] = $this->learningData($tenant->id, 'B');

        $user = User::factory()->create(['tenant_id' => $tenant->id]);
        $user->assignRole('siswa');
        $student = Student::query()->create([
            'tenant_id' => $tenant->id,
            'user_id' => $user->id,
            'code' => 'STD-FILTER',
            'name' => 'Siswa Filter',
            'gender' => 'male',
            'is_active' => true,
        ]);
        $ownedSession->studyClass->students()->syncWithoutDetaching([
            $student->id => ['joined_at' => now()->toDateString()],
        ]);

        $this->actingAs($user)
            ->get('/attendance/self')
            ->assertOk()
            ->assertSee($ownedSession->topic)
            ->assertDontSee($otherSession->topic);
    }

    public function test_student_cannot_manage_attendance_records(): void
    {
        $user = $this->userWithRole('siswa');

        $this->actingAs($user)
            ->get('/attendance/records')
            ->assertForbidden();
    }

    /**
     * @return array{Branch, LearningSession, Student}
     */
    private function learningData(int $tenantId, string $suffix = 'A'): array
    {
        $branch = Branch::factory()->create([
            'tenant_id' => $tenantId,
            'code' => 'CBG-'.$suffix,
            'latitude' => -6.2000000,
            'longitude' => 106.8166660,
            'attendance_radius_meters' => 150,
        ]);
        $program = Program::query()->create([
            'tenant_id' => $tenantId,
            'code' => 'PRG-'.$suffix,
            'name' => 'Program '.$suffix,
            'duration_months' => 6,
            'fee' => 1000000,
            'is_active' => true,
        ]);
        $subject = Subject::query()->create([
            'tenant_id' => $tenantId,
            'program_id' => $program->id,
            'code' => 'MTK-'.$suffix,
            'name' => 'Matematika',
            'is_active' => true,
        ]);
        $room = Room::query()->create([
            'tenant_id' => $tenantId,
            'branch_id' => $branch->id,
            'code' => 'R-'.$suffix,
            'name' => 'Ruang '.$suffix,
            'capacity' => 20,
            'is_active' => true,
        ]);
        $class = StudyClass::query()->create([
            'tenant_id' => $tenantId,
            'branch_id' => $branch->id,
            'program_id' => $program->id,
            'room_id' => $room->id,
            'code' => 'CLS-'.$suffix,
            'name' => 'Kelas '.$suffix,
            'capacity' => 20,
            'is_active' => true,
        ]);
        $session = LearningSession::query()->create([
            'tenant_id' => $tenantId,
            'study_class_id' => $class->id,
            'subject_id' => $subject->id,
            'room_id' => $room->id,
            'branch_id' => $branch->id,
            'session_date' => now()->toDateString(),
            'start_time' => '08:00',
            'end_time' => '10:00',
            'status' => 'scheduled',
            'topic' => 'Aljabar '.$suffix,
        ]);
        $student = Student::query()->create([
            'tenant_id' => $tenantId,
            'code' => 'STD-'.$suffix,
            'name' => 'Siswa '.$suffix,
            'gender' => 'female',
            'is_active' => true,
        ]);
        $class->students()->syncWithoutDetaching([
            $student->id => ['joined_at' => now()->toDateString()],
        ]);

        return [$branch, $session, $student];
    }

    private function userWithRole(string $role): User
    {
        $tenant = Tenant::factory()->create();
        $this->seed(RolePermissionSeeder::class);

        $user = User::factory()->create(['tenant_id' => $tenant->id]);
        $user->assignRole($role);

        return $user;
    }
}
