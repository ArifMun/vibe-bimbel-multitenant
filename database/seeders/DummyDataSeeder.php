<?php

namespace Database\Seeders;

use App\Models\Assignment;
use App\Models\AssignmentSubmission;
use App\Models\AttendanceRecord;
use App\Models\Branch;
use App\Models\ClassSchedule;
use App\Models\Exam;
use App\Models\ExamResult;
use App\Models\Invoice;
use App\Models\LearningMaterial;
use App\Models\LearningSession;
use App\Models\ParentProfile;
use App\Models\Payment;
use App\Models\PaymentConfirmation;
use App\Models\Program;
use App\Models\Room;
use App\Models\Student;
use App\Models\StudyClass;
use App\Models\Subject;
use App\Models\Tenant;
use App\Models\Tutor;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DummyDataSeeder extends Seeder
{
    /**
     * Seed realistic dummy data for local development.
     */
    public function run(): void
    {
        DB::transaction(function (): void {
            $mainTenant = $this->tenant([
                'name' => 'Bimbel Cerdas Nusantara',
                'slug' => 'bimbel-cerdas-nusantara',
                'address' => 'Jl. Melati Raya No. 10, Jakarta Selatan',
                'phone' => '021-555-0101',
                'email' => 'halo@bimbelcerdas.test',
                'latitude' => -6.2000000,
                'longitude' => 106.8166660,
            ]);

            $secondTenant = $this->tenant([
                'name' => 'Bimbel Juara Sentosa',
                'slug' => 'bimbel-juara-sentosa',
                'address' => 'Jl. Pahlawan No. 8, Bandung',
                'phone' => '022-555-0202',
                'email' => 'kontak@bimbeljuara.test',
                'latitude' => -6.9174640,
                'longitude' => 107.6191230,
            ]);

            $this->call(RolePermissionSeeder::class);

            $this->superAdmin();
            $this->seedTenantData($mainTenant, 'cerdas');
            $this->seedTenantData($secondTenant, 'juara');
        });
    }

    /**
     * @param  array<string, mixed>  $data
     */
    private function tenant(array $data): Tenant
    {
        return Tenant::query()->updateOrCreate(
            ['slug' => $data['slug']],
            [
                ...$data,
                'attendance_radius_meters' => 120,
                'is_active' => true,
            ],
        );
    }

    private function seedTenantData(Tenant $tenant, string $prefix): void
    {
        $admin = $this->user($tenant, "admin@$prefix.test", 'Admin '.str($tenant->name)->after('Bimbel '), 'admin-bimbel');
        $tutorUser = $this->user($tenant, "tutor@$prefix.test", 'Tutor Matematika', 'tutor');
        $studentUser = $this->user($tenant, "siswa@$prefix.test", 'Siswa Demo', 'siswa');
        $parentUser = $this->user($tenant, "ortu@$prefix.test", 'Orang Tua Demo', 'orang-tua');

        $branch = Branch::query()->updateOrCreate(
            ['tenant_id' => $tenant->id, 'code' => 'CBG-UTM'],
            [
                'name' => 'Cabang Utama',
                'address' => $tenant->address,
                'phone' => $tenant->phone,
                'email' => $tenant->email,
                'latitude' => $tenant->latitude,
                'longitude' => $tenant->longitude,
                'attendance_radius_meters' => 150,
                'is_active' => true,
            ],
        );

        $program = Program::query()->updateOrCreate(
            ['tenant_id' => $tenant->id, 'code' => 'PRG-UTBK'],
            [
                'name' => 'Intensif UTBK',
                'description' => 'Program persiapan UTBK dengan sesi rutin dan evaluasi mingguan.',
                'duration_months' => 6,
                'fee' => 2500000,
                'is_active' => true,
            ],
        );

        $subject = Subject::query()->updateOrCreate(
            ['tenant_id' => $tenant->id, 'code' => 'MTK'],
            [
                'program_id' => $program->id,
                'name' => 'Matematika',
                'description' => 'Aljabar, fungsi, peluang, dan penalaran kuantitatif.',
                'is_active' => true,
            ],
        );

        $room = Room::query()->updateOrCreate(
            ['tenant_id' => $tenant->id, 'code' => 'R-101'],
            [
                'branch_id' => $branch->id,
                'name' => 'Ruang 101',
                'capacity' => 24,
                'floor' => '1',
                'description' => 'Ruang kelas utama dengan proyektor.',
                'is_active' => true,
            ],
        );

        $class = StudyClass::query()->updateOrCreate(
            ['tenant_id' => $tenant->id, 'code' => 'CLS-PAGI'],
            [
                'branch_id' => $branch->id,
                'program_id' => $program->id,
                'room_id' => $room->id,
                'name' => 'UTBK Pagi',
                'start_date' => now()->startOfMonth()->toDateString(),
                'end_date' => now()->addMonths(6)->toDateString(),
                'capacity' => 20,
                'is_active' => true,
            ],
        );

        $tutor = Tutor::query()->updateOrCreate(
            ['tenant_id' => $tenant->id, 'code' => 'TTR-001'],
            [
                'user_id' => $tutorUser->id,
                'name' => $tutorUser->name,
                'phone' => '0812-1000-0001',
                'address' => 'Jl. Tutor No. 1',
                'education' => 'S1 Pendidikan Matematika',
                'specialization' => 'Matematika UTBK',
                'is_active' => true,
            ],
        );

        $parent = ParentProfile::query()->updateOrCreate(
            ['tenant_id' => $tenant->id, 'email' => $parentUser->email],
            [
                'user_id' => $parentUser->id,
                'name' => $parentUser->name,
                'phone' => '0812-2000-0001',
                'address' => 'Jl. Keluarga No. 2',
                'is_active' => true,
            ],
        );

        $student = Student::query()->updateOrCreate(
            ['tenant_id' => $tenant->id, 'code' => 'STD-001'],
            [
                'user_id' => $studentUser->id,
                'name' => $studentUser->name,
                'gender' => 'female',
                'birth_date' => '2009-05-12',
                'phone' => '0812-3000-0001',
                'address' => 'Jl. Pelajar No. 3',
                'school_origin' => 'SMA Negeri 1',
                'grade_level' => '12',
                'is_active' => true,
            ],
        );

        $student->parents()->syncWithoutDetaching([
            $parent->id => ['relationship' => 'Ibu'],
        ]);
        $class->students()->syncWithoutDetaching([
            $student->id => ['joined_at' => now()->toDateString()],
        ]);
        $otherStudents = $this->additionalStudents($tenant, $class);
        foreach ($otherStudents as $otherStudent) {
            $otherStudent->parents()->syncWithoutDetaching([
                $parent->id => ['relationship' => 'Wali'],
            ]);
        }

        $schedule = ClassSchedule::query()->updateOrCreate(
            [
                'tenant_id' => $tenant->id,
                'study_class_id' => $class->id,
                'day_of_week' => 1,
                'start_time' => '08:00',
            ],
            [
                'subject_id' => $subject->id,
                'tutor_id' => $tutor->id,
                'room_id' => $room->id,
                'branch_id' => $branch->id,
                'end_time' => '10:00',
                'effective_start_date' => now()->startOfMonth()->toDateString(),
                'effective_end_date' => now()->addMonths(6)->toDateString(),
                'notes' => 'Jadwal rutin kelas pagi.',
                'is_active' => true,
            ],
        );

        $todaySession = $this->session($tenant, $schedule, $class, $subject, $tutor, $room, $branch, now()->toDateString(), 'Latihan aljabar dan fungsi');
        $this->session($tenant, $schedule, $class, $subject, $tutor, $room, $branch, now()->addDay()->toDateString(), 'Tryout mini penalaran kuantitatif');
        $this->seedLearningContent($tenant, $class, $subject, $tutor, $tutorUser, $student);

        AttendanceRecord::query()->updateOrCreate(
            [
                'tenant_id' => $tenant->id,
                'learning_session_id' => $todaySession->id,
                'student_id' => $student->id,
            ],
            [
                'recorded_by' => $admin->id,
                'status' => 'present',
                'checked_in_at' => now()->setTime(8, 5),
                'latitude' => $branch->latitude,
                'longitude' => $branch->longitude,
                'distance_meters' => 0,
                'within_radius' => true,
                'notes' => 'Data dummy presensi hadir.',
            ],
        );

        $this->seedInvoices($tenant, $prefix, $admin, $program, $student, $otherStudents);
    }

    private function seedLearningContent(Tenant $tenant, StudyClass $class, Subject $subject, Tutor $tutor, User $tutorUser, Student $student): void
    {
        LearningMaterial::query()->updateOrCreate(
            [
                'tenant_id' => $tenant->id,
                'study_class_id' => $class->id,
                'title' => 'Ringkasan Aljabar dan Fungsi',
            ],
            [
                'subject_id' => $subject->id,
                'tutor_id' => $tutor->id,
                'created_by' => $tutorUser->id,
                'description' => 'Materi dummy tentang bentuk aljabar, fungsi linear, dan latihan penalaran.',
                'external_url' => 'https://example.com/materi-aljabar',
                'published_date' => now()->toDateString(),
                'is_published' => true,
            ],
        );

        $assignment = Assignment::query()->updateOrCreate(
            [
                'tenant_id' => $tenant->id,
                'study_class_id' => $class->id,
                'title' => 'Latihan Aljabar Mingguan',
            ],
            [
                'subject_id' => $subject->id,
                'tutor_id' => $tutor->id,
                'created_by' => $tutorUser->id,
                'description' => 'Kerjakan 10 soal latihan aljabar dan tuliskan langkah penyelesaiannya.',
                'due_at' => now()->addWeek()->setTime(20, 0),
                'max_score' => 100,
                'is_published' => true,
            ],
        );

        AssignmentSubmission::query()->updateOrCreate(
            [
                'tenant_id' => $tenant->id,
                'assignment_id' => $assignment->id,
                'student_id' => $student->id,
            ],
            [
                'submitted_at' => now()->subDay(),
                'answer_text' => 'Jawaban dummy: siswa sudah mengerjakan latihan aljabar.',
                'score' => 86,
                'feedback' => 'Langkah pengerjaan sudah rapi, perhatikan tanda negatif.',
                'graded_by' => $tutorUser->id,
            ],
        );

        $exam = Exam::query()->updateOrCreate(
            [
                'tenant_id' => $tenant->id,
                'study_class_id' => $class->id,
                'title' => 'Tryout Aljabar 1',
            ],
            [
                'subject_id' => $subject->id,
                'tutor_id' => $tutor->id,
                'created_by' => $tutorUser->id,
                'description' => 'Tryout awal untuk mengukur pemahaman aljabar dan fungsi.',
                'exam_at' => now()->addDays(3)->setTime(9, 0),
                'duration_minutes' => 90,
                'max_score' => 100,
                'is_published' => true,
            ],
        );

        ExamResult::query()->updateOrCreate(
            [
                'tenant_id' => $tenant->id,
                'exam_id' => $exam->id,
                'student_id' => $student->id,
            ],
            [
                'score' => 88,
                'feedback' => 'Pemahaman konsep kuat, perlu latihan soal variasi grafik.',
                'graded_by' => $tutorUser->id,
            ],
        );
    }

    /**
     * @return list<Student>
     */
    private function additionalStudents(Tenant $tenant, StudyClass $class): array
    {
        $students = [
            ['code' => 'STD-002', 'name' => 'Raka Pratama', 'gender' => 'male', 'school_origin' => 'SMA Negeri 3'],
            ['code' => 'STD-003', 'name' => 'Nadia Kirana', 'gender' => 'female', 'school_origin' => 'SMA Negeri 5'],
            ['code' => 'STD-004', 'name' => 'Dimas Arya', 'gender' => 'male', 'school_origin' => 'SMA Harapan'],
        ];

        return collect($students)
            ->map(function (array $data) use ($tenant, $class): Student {
                $student = Student::query()->updateOrCreate(
                    ['tenant_id' => $tenant->id, 'code' => $data['code']],
                    [
                        ...$data,
                        'birth_date' => '2009-08-10',
                        'phone' => '0812-3000-'.substr($data['code'], -3),
                        'address' => 'Jl. Siswa '.$data['code'],
                        'grade_level' => '12',
                        'is_active' => true,
                    ],
                );

                $class->students()->syncWithoutDetaching([
                    $student->id => ['joined_at' => now()->toDateString()],
                ]);

                return $student;
            })
            ->all();
    }

    /**
     * @param  list<Student>  $otherStudents
     */
    private function seedInvoices(Tenant $tenant, string $prefix, User $admin, Program $program, Student $mainStudent, array $otherStudents): void
    {
        $prefix = strtoupper($prefix);
        $invoiceData = [
            [
                'number' => "INV-$prefix-001",
                'student' => $mainStudent,
                'title' => 'Tagihan Program UTBK',
                'amount' => 2500000,
                'status' => 'partial',
                'payments' => [[
                    'number' => "PAY-$prefix-001",
                    'amount' => 1000000,
                    'method' => 'transfer',
                    'reference' => 'TRX-DUMMY-001',
                ]],
            ],
            [
                'number' => "INV-$prefix-002",
                'student' => $otherStudents[0] ?? $mainStudent,
                'title' => 'SPP Bulan Ini',
                'amount' => 750000,
                'status' => 'unpaid',
                'payments' => [],
            ],
            [
                'number' => "INV-$prefix-003",
                'student' => $otherStudents[1] ?? $mainStudent,
                'title' => 'Biaya Modul dan Tryout',
                'amount' => 500000,
                'status' => 'paid',
                'payments' => [[
                    'number' => "PAY-$prefix-003",
                    'amount' => 500000,
                    'method' => 'qris',
                    'reference' => 'QRIS-DUMMY-003',
                ]],
            ],
            [
                'number' => "INV-$prefix-004",
                'student' => $otherStudents[2] ?? $mainStudent,
                'title' => 'Tagihan Koreksi Dibatalkan',
                'amount' => 300000,
                'status' => 'cancelled',
                'payments' => [],
            ],
        ];

        foreach ($invoiceData as $index => $data) {
            $invoice = Invoice::query()->updateOrCreate(
                ['tenant_id' => $tenant->id, 'number' => $data['number']],
                [
                    'student_id' => $data['student']->id,
                    'program_id' => $program->id,
                    'title' => $data['title'],
                    'description' => 'Data dummy tagihan dengan variasi status.',
                    'amount' => $data['amount'],
                    'issued_date' => now()->startOfMonth()->subMonths($index)->toDateString(),
                    'due_date' => now()->startOfMonth()->subMonths($index)->addDays(14)->toDateString(),
                    'status' => $data['status'],
                ],
            );

            foreach ($data['payments'] as $payment) {
                Payment::query()->updateOrCreate(
                    ['tenant_id' => $tenant->id, 'number' => $payment['number']],
                    [
                        'invoice_id' => $invoice->id,
                        'recorded_by' => $admin->id,
                        'payment_date' => now()->subDays($index)->toDateString(),
                        'amount' => $payment['amount'],
                        'method' => $payment['method'],
                        'reference' => $payment['reference'],
                        'notes' => 'Pembayaran dummy untuk variasi status.',
                    ],
                );
            }

            $invoice->refreshPaymentStatus();
            if ($data['status'] === 'cancelled') {
                $invoice->forceFill(['status' => 'cancelled'])->save();
            }
        }

        PaymentConfirmation::query()->updateOrCreate(
            ['tenant_id' => $tenant->id, 'invoice_id' => Invoice::query()->where('tenant_id', $tenant->id)->where('number', "INV-$prefix-002")->value('id'), 'reference' => "UPLOAD-$prefix-002"],
            [
                'submitted_by' => $mainStudent->user_id,
                'payment_date' => now()->toDateString(),
                'amount' => 750000,
                'method' => 'transfer',
                'proof_path' => null,
                'status' => 'pending',
                'notes' => 'Dummy bukti pending tanpa file.',
            ],
        );
    }

    private function user(Tenant $tenant, string $email, string $name, string $role): User
    {
        $user = User::query()->updateOrCreate(
            ['email' => $email],
            [
                'tenant_id' => $tenant->id,
                'name' => $name,
                'password' => 'password',
                'is_active' => true,
            ],
        );

        $user->assignRole($role);

        return $user;
    }

    private function superAdmin(): User
    {
        $user = User::query()->updateOrCreate(
            ['email' => 'superadmin@bimbel.test'],
            [
                'tenant_id' => null,
                'name' => 'Super Admin',
                'password' => 'password',
                'is_active' => true,
            ],
        );

        $user->assignRole('super-admin');

        return $user;
    }

    private function session(Tenant $tenant, ClassSchedule $schedule, StudyClass $class, Subject $subject, Tutor $tutor, Room $room, Branch $branch, string $date, string $topic): LearningSession
    {
        return LearningSession::query()->updateOrCreate(
            [
                'tenant_id' => $tenant->id,
                'study_class_id' => $class->id,
                'session_date' => $date,
                'start_time' => '08:00',
            ],
            [
                'class_schedule_id' => $schedule->id,
                'subject_id' => $subject->id,
                'tutor_id' => $tutor->id,
                'room_id' => $room->id,
                'branch_id' => $branch->id,
                'end_time' => '10:00',
                'status' => 'scheduled',
                'topic' => $topic,
                'notes' => 'Sesi dummy untuk testing.',
            ],
        );
    }
}
