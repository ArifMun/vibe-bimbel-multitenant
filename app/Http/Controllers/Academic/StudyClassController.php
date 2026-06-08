<?php

namespace App\Http\Controllers\Academic;

use App\Http\Controllers\Controller;
use App\Http\Requests\StudyClassRequest;
use App\Models\Branch;
use App\Models\Program;
use App\Models\Room;
use App\Models\StudyClass;
use App\Models\Student;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class StudyClassController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->string('search')->toString();
        $classes = StudyClass::query()
            ->with(['branch', 'program', 'room'])
            ->withCount('students')
            ->forCurrentTenant()
            ->when($search !== '', fn ($query) => $query->where(fn ($query) => $query
                ->where('name', 'like', '%'.$search.'%')
                ->orWhere('code', 'like', '%'.$search.'%')))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('academic.classes.index', compact('classes', 'search'));
    }

    public function create(): View
    {
        return view('academic.classes.create', $this->formData());
    }

    public function store(StudyClassRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $students = $data['student_ids'] ?? [];
        unset($data['student_ids']);

        $class = StudyClass::query()->create($data);
        $this->syncStudents($class, $students);

        return redirect()->route('academic.classes.index')->with('success', 'Kelas berhasil dibuat.');
    }

    public function edit(StudyClass $class): View
    {
        $this->ensureCurrentTenant($class);

        return view('academic.classes.edit', array_merge($this->formData(), ['class' => $class->load('students')]));
    }

    public function update(StudyClassRequest $request, StudyClass $class): RedirectResponse
    {
        $this->ensureCurrentTenant($class);
        $data = $request->validated();
        $students = $data['student_ids'] ?? [];
        unset($data['student_ids']);

        $class->update($data);
        $this->syncStudents($class, $students);

        return redirect()->route('academic.classes.index')->with('success', 'Kelas berhasil diperbarui.');
    }

    public function destroy(StudyClass $class): RedirectResponse
    {
        $this->ensureCurrentTenant($class);
        $class->delete();

        return redirect()->route('academic.classes.index')->with('success', 'Kelas berhasil dihapus.');
    }

    private function formData(): array
    {
        return [
            'branches' => Branch::query()->forCurrentTenant()->orderBy('name')->pluck('name', 'id')->prepend('Belum ditentukan', '')->all(),
            'programs' => Program::query()->forCurrentTenant()->orderBy('name')->pluck('name', 'id')->all(),
            'rooms' => Room::query()->forCurrentTenant()->orderBy('name')->pluck('name', 'id')->prepend('Belum ditentukan', '')->all(),
            'students' => Student::query()->forCurrentTenant()->orderBy('name')->pluck('name', 'id')->all(),
        ];
    }

    /**
     * @param  list<int|string>  $students
     */
    private function syncStudents(StudyClass $class, array $students): void
    {
        $payload = collect($students)
            ->filter()
            ->mapWithKeys(fn ($studentId) => [$studentId => ['joined_at' => now()->toDateString()]])
            ->all();

        $class->students()->sync($payload);
    }

    private function ensureCurrentTenant(StudyClass $class): void
    {
        abort_if($class->tenant_id !== auth()->user()?->tenant_id, 404);
    }
}
