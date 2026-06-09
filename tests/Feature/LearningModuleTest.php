<?php

namespace Tests\Feature;

use App\Models\Assignment;
use App\Models\Branch;
use App\Models\Exam;
use App\Models\LearningMaterial;
use App\Models\ParentProfile;
use App\Models\Program;
use App\Models\Room;
use App\Models\Student;
use App\Models\StudyClass;
use App\Models\Subject;
use App\Models\Tenant;
use App\Models\Tutor;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LearningModuleTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_material_assignment_and_exam(): void
    {
        $admin = $this->userWithRole('admin-bimbel');
        [$class, $subject, $tutor] = $this->academicData($admin->tenant_id);

        $this->actingAs($admin)
            ->post('/learning/materials', [
                'study_class_id' => $class->id,
                'subject_id' => $subject->id,
                'tutor_id' => $tutor->id,
                'title' => 'Materi Fungsi',
                'description' => 'Catatan fungsi linear.',
                'external_url' => 'https://example.com/fungsi',
                'published_date' => '2026-06-09',
                'is_published' => true,
            ])
            ->assertRedirect('/learning/materials');

        $this->actingAs($admin)
            ->post('/learning/assignments', [
                'study_class_id' => $class->id,
                'subject_id' => $subject->id,
                'tutor_id' => $tutor->id,
                'title' => 'Tugas Fungsi',
                'description' => 'Kerjakan latihan fungsi.',
                'due_at' => '2026-06-16 20:00:00',
                'max_score' => 100,
                'is_published' => true,
            ])
            ->assertRedirect('/learning/assignments');

        $this->actingAs($admin)
            ->post('/learning/exams', [
                'study_class_id' => $class->id,
                'subject_id' => $subject->id,
                'tutor_id' => $tutor->id,
                'title' => 'Ujian Fungsi',
                'description' => 'Ujian bab fungsi.',
                'exam_at' => '2026-06-20 09:00:00',
                'duration_minutes' => 90,
                'max_score' => 100,
                'is_published' => true,
            ])
            ->assertRedirect('/learning/exams');

        $this->assertDatabaseHas('learning_materials', ['tenant_id' => $admin->tenant_id, 'title' => 'Materi Fungsi']);
        $this->assertDatabaseHas('assignments', ['tenant_id' => $admin->tenant_id, 'title' => 'Tugas Fungsi']);
        $this->assertDatabaseHas('exams', ['tenant_id' => $admin->tenant_id, 'title' => 'Ujian Fungsi']);
    }

    public function test_student_can_view_class_learning_portal_and_submit_assignment(): void
    {
        $tenant = Tenant::factory()->create();
        $this->seed(RolePermissionSeeder::class);
        $studentUser = User::factory()->create(['tenant_id' => $tenant->id]);
        $studentUser->assignRole('siswa');
        [$class, $subject, $tutor] = $this->academicData($tenant->id);
        $student = Student::query()->create([
            'tenant_id' => $tenant->id,
            'user_id' => $studentUser->id,
            'code' => 'STD-LEARN-001',
            'name' => 'Siswa Belajar',
            'gender' => 'female',
            'is_active' => true,
        ]);
        $class->students()->syncWithoutDetaching([$student->id => ['joined_at' => now()->toDateString()]]);
        $material = LearningMaterial::query()->create([
            'tenant_id' => $tenant->id,
            'study_class_id' => $class->id,
            'subject_id' => $subject->id,
            'tutor_id' => $tutor->id,
            'title' => 'Materi Portal',
            'is_published' => true,
        ]);
        $assignment = Assignment::query()->create([
            'tenant_id' => $tenant->id,
            'study_class_id' => $class->id,
            'subject_id' => $subject->id,
            'tutor_id' => $tutor->id,
            'title' => 'Tugas Portal',
            'max_score' => 100,
            'is_published' => true,
        ]);

        $this->actingAs($studentUser)
            ->get('/learning/my')
            ->assertOk()
            ->assertSee($material->title)
            ->assertSee($assignment->title);

        $this->actingAs($studentUser)
            ->post(route('learning.portal.assignments.submit', $assignment), [
                'answer_text' => 'Jawaban saya.',
            ])
            ->assertRedirect(route('learning.portal.index'));

        $this->assertDatabaseHas('assignment_submissions', [
            'tenant_id' => $tenant->id,
            'assignment_id' => $assignment->id,
            'student_id' => $student->id,
            'answer_text' => 'Jawaban saya.',
        ]);
    }

    public function test_parent_can_view_child_learning_portal(): void
    {
        $tenant = Tenant::factory()->create();
        $this->seed(RolePermissionSeeder::class);
        $parentUser = User::factory()->create(['tenant_id' => $tenant->id]);
        $parentUser->assignRole('orang-tua');
        [$class, $subject, $tutor] = $this->academicData($tenant->id);
        $student = Student::query()->create([
            'tenant_id' => $tenant->id,
            'code' => 'STD-LEARN-002',
            'name' => 'Anak Belajar',
            'gender' => 'male',
            'is_active' => true,
        ]);
        $parent = ParentProfile::query()->create([
            'tenant_id' => $tenant->id,
            'user_id' => $parentUser->id,
            'name' => 'Orang Tua Belajar',
            'email' => $parentUser->email,
            'is_active' => true,
        ]);
        $parent->students()->syncWithoutDetaching([$student->id => ['relationship' => 'Ayah']]);
        $class->students()->syncWithoutDetaching([$student->id => ['joined_at' => now()->toDateString()]]);
        LearningMaterial::query()->create([
            'tenant_id' => $tenant->id,
            'study_class_id' => $class->id,
            'subject_id' => $subject->id,
            'tutor_id' => $tutor->id,
            'title' => 'Materi Anak',
            'is_published' => true,
        ]);
        Exam::query()->create([
            'tenant_id' => $tenant->id,
            'study_class_id' => $class->id,
            'subject_id' => $subject->id,
            'tutor_id' => $tutor->id,
            'title' => 'Ujian Anak',
            'duration_minutes' => 90,
            'max_score' => 100,
            'is_published' => true,
        ]);

        $this->actingAs($parentUser)
            ->get('/learning/my')
            ->assertOk()
            ->assertSee('Materi Anak')
            ->assertSee('Ujian Anak');
    }

    public function test_student_cannot_manage_learning_content(): void
    {
        $student = $this->userWithRole('siswa');

        $this->actingAs($student)
            ->get('/learning/materials')
            ->assertForbidden();
    }

    /**
     * @return array{StudyClass, Subject, Tutor}
     */
    private function academicData(int $tenantId): array
    {
        $branch = Branch::factory()->create(['tenant_id' => $tenantId]);
        $program = Program::query()->create([
            'tenant_id' => $tenantId,
            'code' => 'PRG-LEARN',
            'name' => 'Program Belajar',
            'duration_months' => 6,
            'fee' => 1500000,
            'is_active' => true,
        ]);
        $subject = Subject::query()->create([
            'tenant_id' => $tenantId,
            'program_id' => $program->id,
            'code' => 'SBJ-LEARN',
            'name' => 'Matematika',
            'is_active' => true,
        ]);
        $room = Room::query()->create([
            'tenant_id' => $tenantId,
            'branch_id' => $branch->id,
            'code' => 'R-LEARN',
            'name' => 'Ruang Belajar',
            'capacity' => 20,
            'is_active' => true,
        ]);
        $class = StudyClass::query()->create([
            'tenant_id' => $tenantId,
            'branch_id' => $branch->id,
            'program_id' => $program->id,
            'room_id' => $room->id,
            'code' => 'CLS-LEARN',
            'name' => 'Kelas Belajar',
            'capacity' => 20,
            'is_active' => true,
        ]);
        $tutor = Tutor::query()->create([
            'tenant_id' => $tenantId,
            'code' => 'TTR-LEARN',
            'name' => 'Tutor Belajar',
            'is_active' => true,
        ]);

        return [$class, $subject, $tutor];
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
