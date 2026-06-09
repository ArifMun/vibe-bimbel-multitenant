<?php

namespace App\Http\Controllers;

use App\Models\AssignmentSubmission;
use App\Models\AttendanceRecord;
use App\Models\ExamResult;
use App\Models\Invoice;
use App\Models\LearningSession;
use App\Models\Payment;
use App\Models\PaymentConfirmation;
use App\Models\StudyClass;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function index(Request $request): View
    {
        $filters = [
            'start_date' => $request->date('start_date')?->toDateString() ?? now()->startOfMonth()->toDateString(),
            'end_date' => $request->date('end_date')?->toDateString() ?? now()->toDateString(),
            'study_class_id' => $request->integer('study_class_id') ?: null,
        ];

        $start = Carbon::parse($filters['start_date'])->startOfDay();
        $end = Carbon::parse($filters['end_date'])->endOfDay();

        $classes = StudyClass::query()->forCurrentTenant()->orderBy('name')->pluck('name', 'id')->all();

        $sessionQuery = LearningSession::query()->forCurrentTenant()
            ->when($filters['study_class_id'], fn ($query, $classId) => $query->where('study_class_id', $classId))
            ->whereBetween('session_date', [$filters['start_date'], $filters['end_date']]);

        $attendanceQuery = AttendanceRecord::query()
            ->forCurrentTenant()
            ->whereHas('learningSession', function ($query) use ($filters): void {
                $query->whereBetween('session_date', [$filters['start_date'], $filters['end_date']])
                    ->when($filters['study_class_id'], fn ($innerQuery, $classId) => $innerQuery->where('study_class_id', $classId));
            });

        $invoiceQuery = Invoice::query()->forCurrentTenant()
            ->whereBetween('issued_date', [$filters['start_date'], $filters['end_date']]);

        $paymentQuery = Payment::query()->forCurrentTenant()
            ->whereBetween('payment_date', [$filters['start_date'], $filters['end_date']]);

        $confirmationQuery = PaymentConfirmation::query()->forCurrentTenant()
            ->whereBetween('payment_date', [$filters['start_date'], $filters['end_date']]);

        $submissionQuery = AssignmentSubmission::query()
            ->forCurrentTenant()
            ->whereBetween('submitted_at', [$start, $end])
            ->when($filters['study_class_id'], function ($query, $classId): void {
                $query->whereHas('assignment', fn ($assignmentQuery) => $assignmentQuery->where('study_class_id', $classId));
            });

        $examResultQuery = ExamResult::query()
            ->forCurrentTenant()
            ->whereBetween('updated_at', [$start, $end])
            ->when($filters['study_class_id'], function ($query, $classId): void {
                $query->whereHas('exam', fn ($examQuery) => $examQuery->where('study_class_id', $classId));
            });

        $summary = [
            'sessions' => (clone $sessionQuery)->count(),
            'completed_sessions' => (clone $sessionQuery)->where('status', 'completed')->count(),
            'attendance_records' => (clone $attendanceQuery)->count(),
            'revenue' => (int) (clone $paymentQuery)->sum('amount'),
            'invoice_total' => (int) (clone $invoiceQuery)->sum('amount'),
            'submissions' => (clone $submissionQuery)->count(),
            'average_assignment_score' => round((float) (clone $submissionQuery)->whereNotNull('score')->avg('score'), 1),
            'average_exam_score' => round((float) (clone $examResultQuery)->whereNotNull('score')->avg('score'), 1),
        ];

        $attendanceByStatus = (clone $attendanceQuery)
            ->select('status', DB::raw('count(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status');

        $invoiceByStatus = (clone $invoiceQuery)
            ->select('status', DB::raw('count(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status');

        $confirmationByStatus = (clone $confirmationQuery)
            ->select('status', DB::raw('count(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status');

        $recentPayments = (clone $paymentQuery)
            ->with(['invoice.student'])
            ->latest('payment_date')
            ->limit(8)
            ->get();

        $recentScores = (clone $examResultQuery)
            ->with(['student', 'exam'])
            ->latest()
            ->limit(8)
            ->get();

        return view('reports.index', compact(
            'filters',
            'classes',
            'summary',
            'attendanceByStatus',
            'invoiceByStatus',
            'confirmationByStatus',
            'recentPayments',
            'recentScores',
        ));
    }
}
