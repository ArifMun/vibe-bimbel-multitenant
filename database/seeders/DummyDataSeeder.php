<?php

namespace Database\Seeders;

use App\Models\AttendanceRecord;
use App\Models\Branch;
use App\Models\ClassSchedule;
use App\Models\LearningSession;
use App\Models\ParentProfile;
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
