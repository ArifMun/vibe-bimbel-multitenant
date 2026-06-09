<?php

namespace App\Http\Controllers\Learning;

use App\Http\Controllers\Controller;
use App\Http\Requests\ExamRequest;
use App\Http\Requests\ExamResultRequest;
use App\Models\Exam;
use App\Models\StudyClass;
use App\Models\Subject;
use App\Models\Tutor;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ExamController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->string('search')->toString();
        $exams = Exam::query()->with(['studyClass', 'subject', 'tutor'])->withCount('results')->forCurrentTenant()
            ->when($search !== '', fn ($query) => $query->where('title', 'like', '%'.$search.'%'))
            ->latest()->paginate(10)->withQueryString();

        return view('learning.exams.index', compact('exams', 'search'));
    }

    public function create(): View
    {
        return view('learning.exams.create', $this->formData());
    }

    public function store(ExamRequest $request): RedirectResponse
    {
        Exam::query()->create([...$request->validated(), 'created_by' => $request->user()->id]);

        return redirect()->route('learning.exams.index')->with('success', 'Ujian berhasil dibuat.');
    }

    public function edit(Exam $exam): View
    {
        $this->ensureTenant($exam);

        return view('learning.exams.edit', array_merge($this->formData(), compact('exam')));
    }

    public function update(ExamRequest $request, Exam $exam): RedirectResponse
    {
        $this->ensureTenant($exam);
        $exam->update($request->validated());

        return redirect()->route('learning.exams.index')->with('success', 'Ujian berhasil diperbarui.');
    }

    public function destroy(Exam $exam): RedirectResponse
    {
        $this->ensureTenant($exam);
        $exam->delete();

        return redirect()->route('learning.exams.index')->with('success', 'Ujian berhasil dihapus.');
    }

    public function results(Exam $exam): View
    {
        $this->ensureTenant($exam);
        $exam->load(['studyClass.students', 'results.student']);

        return view('learning.exams.results', compact('exam'));
    }

    public function storeResult(ExamResultRequest $request, Exam $exam): RedirectResponse
    {
        $this->ensureTenant($exam);
        abort_if(
            ! $exam->studyClass->students()->where('students.id', $request->validated('student_id'))->exists(),
            403,
            'Siswa tidak terdaftar di kelas ujian ini.'
        );

        $exam->results()->updateOrCreate(
            ['tenant_id' => $request->user()->tenant_id, 'student_id' => $request->validated('student_id')],
            ['score' => $request->validated('score'), 'feedback' => $request->validated('feedback'), 'graded_by' => $request->user()->id],
        );

        return back()->with('success', 'Nilai ujian berhasil disimpan.');
    }

    private function formData(): array
    {
        return [
            'classes' => StudyClass::query()->forCurrentTenant()->orderBy('name')->pluck('name', 'id')->all(),
            'subjects' => Subject::query()->forCurrentTenant()->orderBy('name')->pluck('name', 'id')->prepend('Belum ditentukan', '')->all(),
            'tutors' => Tutor::query()->forCurrentTenant()->orderBy('name')->pluck('name', 'id')->prepend('Belum ditentukan', '')->all(),
        ];
    }

    private function ensureTenant(Exam $exam): void
    {
        abort_if($exam->tenant_id !== auth()->user()?->tenant_id, 404);
    }
}
