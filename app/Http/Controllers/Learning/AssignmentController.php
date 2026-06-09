<?php

namespace App\Http\Controllers\Learning;

use App\Http\Controllers\Controller;
use App\Http\Requests\AssignmentGradeRequest;
use App\Http\Requests\AssignmentRequest;
use App\Models\Assignment;
use App\Models\AssignmentSubmission;
use App\Models\StudyClass;
use App\Models\Subject;
use App\Models\Tutor;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class AssignmentController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->string('search')->toString();
        $assignments = Assignment::query()->with(['studyClass', 'subject', 'tutor'])->withCount('submissions')->forCurrentTenant()
            ->when($search !== '', fn ($query) => $query->where('title', 'like', '%'.$search.'%'))
            ->latest()->paginate(10)->withQueryString();

        return view('learning.assignments.index', compact('assignments', 'search'));
    }

    public function create(): View
    {
        return view('learning.assignments.create', $this->formData());
    }

    public function store(AssignmentRequest $request): RedirectResponse
    {
        $data = $request->validated();
        if ($request->hasFile('attachment')) {
            $data['attachment_path'] = $request->file('attachment')->store('assignments', 'public');
        }
        unset($data['attachment']);
        $data['created_by'] = $request->user()->id;
        Assignment::query()->create($data);

        return redirect()->route('learning.assignments.index')->with('success', 'Tugas berhasil dibuat.');
    }

    public function edit(Assignment $assignment): View
    {
        $this->ensureTenant($assignment);

        return view('learning.assignments.edit', array_merge($this->formData(), compact('assignment')));
    }

    public function update(AssignmentRequest $request, Assignment $assignment): RedirectResponse
    {
        $this->ensureTenant($assignment);
        $data = $request->validated();
        if ($request->hasFile('attachment')) {
            $data['attachment_path'] = $request->file('attachment')->store('assignments', 'public');
        }
        unset($data['attachment']);
        $assignment->update($data);

        return redirect()->route('learning.assignments.index')->with('success', 'Tugas berhasil diperbarui.');
    }

    public function destroy(Assignment $assignment): RedirectResponse
    {
        $this->ensureTenant($assignment);
        $assignment->delete();

        return redirect()->route('learning.assignments.index')->with('success', 'Tugas berhasil dihapus.');
    }

    public function submissions(Assignment $assignment): View
    {
        $this->ensureTenant($assignment);
        $assignment->load(['studyClass.students', 'submissions.student']);

        return view('learning.assignments.submissions', compact('assignment'));
    }

    public function grade(AssignmentGradeRequest $request, AssignmentSubmission $submission): RedirectResponse
    {
        abort_if($submission->tenant_id !== $request->user()?->tenant_id, 404);
        $submission->update([...$request->validated(), 'graded_by' => $request->user()->id]);

        return back()->with('success', 'Nilai tugas berhasil disimpan.');
    }

    private function formData(): array
    {
        return [
            'classes' => StudyClass::query()->forCurrentTenant()->orderBy('name')->pluck('name', 'id')->all(),
            'subjects' => Subject::query()->forCurrentTenant()->orderBy('name')->pluck('name', 'id')->prepend('Belum ditentukan', '')->all(),
            'tutors' => Tutor::query()->forCurrentTenant()->orderBy('name')->pluck('name', 'id')->prepend('Belum ditentukan', '')->all(),
        ];
    }

    private function ensureTenant(Assignment $assignment): void
    {
        abort_if($assignment->tenant_id !== auth()->user()?->tenant_id, 404);
    }
}
