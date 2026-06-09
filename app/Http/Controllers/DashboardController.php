<?php

namespace App\Http\Controllers;

use App\Models\Assignment;
use App\Models\AttendanceRecord;
use App\Models\Exam;
use App\Models\Invoice;
use App\Models\LearningMaterial;
use App\Models\LearningSession;
use App\Models\PaymentConfirmation;
use App\Models\Student;
use App\Models\StudyClass;
use App\Models\Tutor;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $stats = [
            ['label' => 'Siswa Aktif', 'value' => Student::query()->forCurrentTenant()->where('is_active', true)->count(), 'icon' => 'bi-mortarboard', 'trend' => 'Master'],
            ['label' => 'Tutor Aktif', 'value' => Tutor::query()->forCurrentTenant()->where('is_active', true)->count(), 'icon' => 'bi-person-workspace', 'trend' => 'SDM'],
            ['label' => 'Kelas Aktif', 'value' => StudyClass::query()->forCurrentTenant()->where('is_active', true)->count(), 'icon' => 'bi-easel', 'trend' => 'Akademik'],
            ['label' => 'Tagihan Lunas', 'value' => Invoice::query()->forCurrentTenant()->where('status', 'paid')->count(), 'icon' => 'bi-receipt-cutoff', 'trend' => 'Finance'],
        ];

        $billing = [
            'total' => (int) Invoice::query()->forCurrentTenant()->sum('amount'),
            'paid' => (int) Invoice::query()->forCurrentTenant()->where('status', 'paid')->sum('amount'),
            'pending_confirmations' => PaymentConfirmation::query()->forCurrentTenant()->where('status', 'pending')->count(),
            'unpaid' => Invoice::query()->forCurrentTenant()->whereIn('status', ['unpaid', 'partial'])->count(),
        ];

        $attendanceByStatus = AttendanceRecord::query()
            ->forCurrentTenant()
            ->select('status', DB::raw('count(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status');

        $learning = [
            'materials' => LearningMaterial::query()->forCurrentTenant()->count(),
            'assignments' => Assignment::query()->forCurrentTenant()->count(),
            'exams' => Exam::query()->forCurrentTenant()->count(),
        ];

        $upcomingSessions = LearningSession::query()
            ->with(['studyClass', 'subject', 'tutor'])
            ->forCurrentTenant()
            ->whereDate('session_date', '>=', now()->toDateString())
            ->orderBy('session_date')
            ->orderBy('start_time')
            ->limit(5)
            ->get();

        return view('dashboard.index', compact('stats', 'billing', 'attendanceByStatus', 'learning', 'upcomingSessions'));
    }
}
