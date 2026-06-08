<?php

namespace Tests\Feature;

use App\Models\Branch;
use App\Models\LearningSession;
use App\Models\Program;
use App\Models\Room;
use App\Models\StudyClass;
use App\Models\Subject;
use App\Models\Tenant;
use App\Models\Tutor;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SchedulingModuleTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_schedule_and_session(): void
    {
        $admin = $this->adminUser();
        [$branch, $program, $subject, $room, $class, $tutor] = $this->academicData($admin->tenant_id);

        $this->actingAs($admin)
            ->post('/scheduling/schedules', [
                'study_class_id' => $class->id,
                'subject_id' => $subject->id,
                'tutor_id' => $tutor->id,
                'room_id' => $room->id,
                'branch_id' => $branch->id,
                'day_of_week' => 1,
                'start_time' => '08:00',
                'end_time' => '10:00',
                'effective_start_date' => '2026-07-01',
                'effective_end_date' => '2026-12-31',
                'notes' => 'Jadwal kelas pagi.',
                'is_active' => '1',
            ])
            ->assertRedirect('/scheduling/schedules');

        $this->assertDatabaseHas('class_schedules', [
            'tenant_id' => $admin->tenant_id,
            'study_class_id' => $class->id,
            'day_of_week' => 1,
            'start_time' => '08:00',
        ]);

        $scheduleId = $this->getConnection()
            ->table('class_schedules')
            ->where('study_class_id', $class->id)
            ->value('id');

        $this->actingAs($admin)
            ->post('/scheduling/sessions', [
                'class_schedule_id' => $scheduleId,
                'study_class_id' => $class->id,
                'subject_id' => $subject->id,
                'tutor_id' => $tutor->id,
                'room_id' => $room->id,
                'branch_id' => $branch->id,
                'session_date' => '2026-07-06',
                'start_time' => '08:00',
                'end_time' => '10:00',
                'status' => 'scheduled',
                'topic' => 'Aljabar dasar',
                'notes' => 'Pertemuan pertama.',
            ])
            ->assertRedirect('/scheduling/sessions');

        $this->assertDatabaseHas('learning_sessions', [
            'tenant_id' => $admin->tenant_id,
            'class_schedule_id' => $scheduleId,
            'study_class_id' => $class->id,
            'session_date' => '2026-07-06 00:00:00',
            'status' => 'scheduled',
            'topic' => 'Aljabar dasar',
        ]);
    }

    public function test_student_role_cannot_manage_schedules(): void
    {
        $tenant = Tenant::factory()->create();
        $this->seed(RolePermissionSeeder::class);

        $user = User::factory()->create(['tenant_id' => $tenant->id]);
        $user->assignRole('siswa');

        $this->actingAs($user)
            ->get('/scheduling/schedules')
            ->assertForbidden();
    }

    public function test_tutor_can_view_sessions_and_update_only_owned_session_status(): void
    {
        $tenant = Tenant::factory()->create();
        $this->seed(RolePermissionSeeder::class);
        [$branch, $program, $subject, $room, $class] = $this->academicData($tenant->id);

        $tutorUser = User::factory()->create(['tenant_id' => $tenant->id]);
        $tutorUser->assignRole('tutor');
        $otherTutorUser = User::factory()->create(['tenant_id' => $tenant->id]);
        $otherTutorUser->assignRole('tutor');

        $tutor = Tutor::query()->create([
            'tenant_id' => $tenant->id,
            'user_id' => $tutorUser->id,
            'code' => 'TTR-OWN',
            'name' => 'Tutor Sendiri',
            'is_active' => true,
        ]);
        $otherTutor = Tutor::query()->create([
            'tenant_id' => $tenant->id,
            'user_id' => $otherTutorUser->id,
            'code' => 'TTR-OTH',
            'name' => 'Tutor Lain',
            'is_active' => true,
        ]);

        $ownedSession = $this->learningSession($tenant->id, $class->id, $subject->id, $room->id, $branch->id, $tutor->id, 'Topik milik tutor');
        $otherSession = $this->learningSession($tenant->id, $class->id, $subject->id, $room->id, $branch->id, $otherTutor->id, 'Topik tutor lain');

        $this->actingAs($tutorUser)
            ->get('/scheduling/sessions')
            ->assertOk()
            ->assertSee('Topik milik tutor')
            ->assertDontSee('Topik tutor lain');

        $this->actingAs($tutorUser)
            ->patch(route('scheduling.sessions.status', $ownedSession), ['status' => 'ongoing'])
            ->assertRedirect('/scheduling/sessions');

        $this->assertDatabaseHas('learning_sessions', [
            'id' => $ownedSession->id,
            'status' => 'ongoing',
        ]);

        $this->actingAs($tutorUser)
            ->patch(route('scheduling.sessions.status', $otherSession), ['status' => 'cancelled'])
            ->assertForbidden();
    }

    /**
     * @return array{Branch, Program, Subject, Room, StudyClass, Tutor}
     */
    private function academicData(int $tenantId): array
    {
        $branch = Branch::factory()->create(['tenant_id' => $tenantId]);
        $program = Program::query()->create([
            'tenant_id' => $tenantId,
            'code' => 'PRG-UTBK',
            'name' => 'Intensif UTBK',
            'duration_months' => 6,
            'fee' => 2500000,
            'is_active' => true,
        ]);
        $subject = Subject::query()->create([
            'tenant_id' => $tenantId,
            'program_id' => $program->id,
            'code' => 'MTK',
            'name' => 'Matematika',
            'is_active' => true,
        ]);
        $room = Room::query()->create([
            'tenant_id' => $tenantId,
            'branch_id' => $branch->id,
            'code' => 'R-101',
            'name' => 'Ruang 101',
            'capacity' => 20,
            'is_active' => true,
        ]);
        $class = StudyClass::query()->create([
            'tenant_id' => $tenantId,
            'branch_id' => $branch->id,
            'program_id' => $program->id,
            'room_id' => $room->id,
            'code' => 'CLS-001',
            'name' => 'UTBK Pagi',
            'capacity' => 20,
            'is_active' => true,
        ]);
        $tutor = Tutor::query()->create([
            'tenant_id' => $tenantId,
            'code' => 'TTR-001',
            'name' => 'Tutor Matematika',
            'specialization' => 'Matematika',
            'is_active' => true,
        ]);

        return [$branch, $program, $subject, $room, $class, $tutor];
    }

    private function learningSession(int $tenantId, int $classId, int $subjectId, int $roomId, int $branchId, int $tutorId, string $topic): LearningSession
    {
        return LearningSession::query()->create([
            'tenant_id' => $tenantId,
            'study_class_id' => $classId,
            'subject_id' => $subjectId,
            'tutor_id' => $tutorId,
            'room_id' => $roomId,
            'branch_id' => $branchId,
            'session_date' => now()->toDateString(),
            'start_time' => '08:00',
            'end_time' => '10:00',
            'status' => 'scheduled',
            'topic' => $topic,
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
