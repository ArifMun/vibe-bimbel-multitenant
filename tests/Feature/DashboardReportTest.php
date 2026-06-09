<?php

namespace Tests\Feature;

use App\Models\AttendanceRecord;
use App\Models\Branch;
use App\Models\ClassSchedule;
use App\Models\Exam;
use App\Models\ExamResult;
use App\Models\Invoice;
use App\Models\LearningSession;
use App\Models\Payment;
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

class DashboardReportTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_view_dashboard_summary(): void
    {
        $admin = $this->userWithRole('admin-bimbel');
        $this->reportData($admin->tenant_id, $admin->id);

        $this->actingAs($admin)
            ->get('/dashboard')
            ->assertOk()
            ->assertSee('Ringkasan Operasional')
            ->assertSee('Ringkasan Keuangan')
            ->assertSee('Jadwal Terdekat');
    }

    public function test_admin_can_view_filtered_reports(): void
    {
        $admin = $this->userWithRole('admin-bimbel');
        [$class] = $this->reportData($admin->tenant_id, $admin->id);

        $this->actingAs($admin)
            ->get(route('reports.index', [
                'start_date' => now()->startOfMonth()->toDateString(),
                'end_date' => now()->endOfMonth()->toDateString(),
                'study_class_id' => $class->id,
            ]))
            ->assertOk()
            ->assertSee('Dashboard Laporan')
            ->assertSee('Laporan Akademik')
            ->assertSee('Pembayaran Terbaru')
            ->assertSee('Nilai Ujian Terbaru');
    }

    public function test_student_cannot_view_reports(): void
    {
        $student = $this->userWithRole('siswa');

        $this->actingAs($student)
            ->get('/reports')
            ->assertForbidden();
    }

    /**
     * @return array{StudyClass, Student}
     */
    private function reportData(int $tenantId, int $adminId): array
    {
        $branch = Branch::factory()->create(['tenant_id' => $tenantId]);
        $program = Program::query()->create([
            'tenant_id' => $tenantId,
            'code' => 'PRG-RPT',
            'name' => 'Program Laporan',
            'duration_months' => 6,
            'fee' => 1200000,
            'is_active' => true,
        ]);
        $subject = Subject::query()->create([
            'tenant_id' => $tenantId,
            'program_id' => $program->id,
            'code' => 'SBJ-RPT',
            'name' => 'Matematika Laporan',
            'is_active' => true,
        ]);
        $room = Room::query()->create([
            'tenant_id' => $tenantId,
            'branch_id' => $branch->id,
            'code' => 'R-RPT',
            'name' => 'Ruang Laporan',
            'capacity' => 20,
            'is_active' => true,
        ]);
        $class = StudyClass::query()->create([
            'tenant_id' => $tenantId,
            'branch_id' => $branch->id,
            'program_id' => $program->id,
            'room_id' => $room->id,
            'code' => 'CLS-RPT',
            'name' => 'Kelas Laporan',
            'capacity' => 20,
            'is_active' => true,
        ]);
        $tutor = Tutor::query()->create([
            'tenant_id' => $tenantId,
            'code' => 'TTR-RPT',
            'name' => 'Tutor Laporan',
            'is_active' => true,
        ]);
        $student = Student::query()->create([
            'tenant_id' => $tenantId,
            'code' => 'STD-RPT',
            'name' => 'Siswa Laporan',
            'gender' => 'female',
            'is_active' => true,
        ]);
        $class->students()->syncWithoutDetaching([$student->id => ['joined_at' => now()->toDateString()]]);
        $schedule = ClassSchedule::query()->create([
            'tenant_id' => $tenantId,
            'study_class_id' => $class->id,
            'subject_id' => $subject->id,
            'tutor_id' => $tutor->id,
            'room_id' => $room->id,
            'branch_id' => $branch->id,
            'day_of_week' => now()->dayOfWeekIso,
            'start_time' => '08:00',
            'end_time' => '10:00',
            'effective_start_date' => now()->startOfMonth()->toDateString(),
            'is_active' => true,
        ]);
        $session = LearningSession::query()->create([
            'tenant_id' => $tenantId,
            'class_schedule_id' => $schedule->id,
            'study_class_id' => $class->id,
            'subject_id' => $subject->id,
            'tutor_id' => $tutor->id,
            'room_id' => $room->id,
            'branch_id' => $branch->id,
            'session_date' => now()->toDateString(),
            'start_time' => '08:00',
            'end_time' => '10:00',
            'status' => 'completed',
        ]);
        AttendanceRecord::query()->create([
            'tenant_id' => $tenantId,
            'learning_session_id' => $session->id,
            'student_id' => $student->id,
            'recorded_by' => $adminId,
            'status' => 'present',
            'checked_in_at' => now(),
            'within_radius' => true,
        ]);
        $invoice = Invoice::query()->create([
            'tenant_id' => $tenantId,
            'student_id' => $student->id,
            'program_id' => $program->id,
            'number' => 'INV-RPT',
            'title' => 'Tagihan Laporan',
            'amount' => 1200000,
            'issued_date' => now()->toDateString(),
            'status' => 'paid',
        ]);
        Payment::query()->create([
            'tenant_id' => $tenantId,
            'invoice_id' => $invoice->id,
            'recorded_by' => $adminId,
            'number' => 'PAY-RPT',
            'payment_date' => now()->toDateString(),
            'amount' => 1200000,
            'method' => 'transfer',
        ]);
        $exam = Exam::query()->create([
            'tenant_id' => $tenantId,
            'study_class_id' => $class->id,
            'subject_id' => $subject->id,
            'tutor_id' => $tutor->id,
            'title' => 'Ujian Laporan',
            'duration_minutes' => 90,
            'max_score' => 100,
            'is_published' => true,
        ]);
        ExamResult::query()->create([
            'tenant_id' => $tenantId,
            'exam_id' => $exam->id,
            'student_id' => $student->id,
            'score' => 90,
            'graded_by' => $adminId,
        ]);

        return [$class, $student];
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
