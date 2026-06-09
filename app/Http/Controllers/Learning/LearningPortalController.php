<?php

namespace App\Http\Controllers\Learning;

use App\Http\Controllers\Controller;
use App\Http\Requests\AssignmentSubmissionRequest;
use App\Models\Assignment;
use App\Models\AssignmentSubmission;
use App\Models\Exam;
use App\Models\LearningMaterial;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class LearningPortalController extends Controller
{
    public function index(Request $request): View
    {
        [$studentIds, $classIds] = $this->accessibleIds($request);

        $materials = LearningMaterial::query()->with(['studyClass', 'subject'])->forCurrentTenant()
            ->where('is_published', true)->whereIn('study_class_id', $classIds)->latest()->get();
        $assignments = Assignment::query()->with(['studyClass', 'subject', 'submissions' => fn ($query) => $query->whereIn('student_id', $studentIds)])
            ->forCurrentTenant()->where('is_published', true)->whereIn('study_class_id', $classIds)->latest()->get();
        $exams = Exam::query()->with(['studyClass', 'subject', 'results' => fn ($query) => $query->whereIn('student_id', $studentIds)])
            ->forCurrentTenant()->where('is_published', true)->whereIn('study_class_id', $classIds)->latest()->get();

        return view('learning.portal.index', compact('materials', 'assignments', 'exams', 'studentIds'));
    }

    public function submit(AssignmentSubmissionRequest $request, Assignment $assignment): RedirectResponse
    {
        $user = $request->user();
        $student = $user->student;
        abort_if(! $student, 403, 'Akun ini belum tertaut ke data siswa.');
        abort_if($assignment->tenant_id !== $user->tenant_id, 404);
        abort_if(! $assignment->studyClass->students()->where('students.id', $student->id)->exists(), 403);

        $data = $request->validated();
        $filePath = $request->hasFile('file') ? $request->file('file')->store('assignment-submissions', 'public') : null;
        AssignmentSubmission::query()->updateOrCreate(
            ['tenant_id' => $user->tenant_id, 'assignment_id' => $assignment->id, 'student_id' => $student->id],
            ['submitted_at' => now(), 'file_path' => $filePath, 'answer_text' => $data['answer_text'] ?? null],
        );

        return redirect()->route('learning.portal.index')->with('success', 'Tugas berhasil dikumpulkan.');
    }

    private function accessibleIds(Request $request): array
    {
        $user = $request->user();
        $students = collect();

        if ($user->student) {
            $students->push($user->student);
        }

        if ($user->parentProfile) {
            $students = $students->merge($user->parentProfile->students);
        }

        $studentIds = $students->pluck('id')->unique()->values();
        $classIds = $students->flatMap(fn ($student) => $student->studyClasses()->pluck('study_classes.id'))->unique()->values();

        return [$studentIds, $classIds];
    }
}
