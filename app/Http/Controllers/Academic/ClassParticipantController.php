<?php

namespace App\Http\Controllers\Academic;

use App\Http\Controllers\Controller;
use App\Http\Requests\ClassParticipantRequest;
use App\Models\Student;
use App\Models\StudyClass;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ClassParticipantController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->string('search')->toString();
        $classes = StudyClass::query()
            ->with(['program', 'students'])
            ->withCount('students')
            ->forCurrentTenant()
            ->when($search !== '', fn ($query) => $query->where(fn ($query) => $query
                ->where('name', 'like', '%'.$search.'%')
                ->orWhere('code', 'like', '%'.$search.'%')))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('academic.participants.index', compact('classes', 'search'));
    }

    public function edit(StudyClass $class): View
    {
        $this->ensureCurrentTenant($class);

        return view('academic.participants.edit', [
            'class' => $class->load(['program', 'students']),
            'students' => Student::query()->forCurrentTenant()->orderBy('name')->pluck('name', 'id')->all(),
        ]);
    }

    public function update(ClassParticipantRequest $request, StudyClass $class): RedirectResponse
    {
        $this->ensureCurrentTenant($class);

        $payload = collect($request->validated('student_ids') ?? [])
            ->filter()
            ->mapWithKeys(fn ($studentId) => [$studentId => ['joined_at' => now()->toDateString()]])
            ->all();

        $class->students()->sync($payload);

        return redirect()->route('academic.participants.index')->with('success', 'Peserta kelas berhasil diperbarui.');
    }

    private function ensureCurrentTenant(StudyClass $class): void
    {
        abort_if($class->tenant_id !== auth()->user()?->tenant_id, 404);
    }
}
