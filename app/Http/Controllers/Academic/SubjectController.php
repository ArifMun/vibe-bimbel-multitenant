<?php

namespace App\Http\Controllers\Academic;

use App\Http\Controllers\Controller;
use App\Http\Requests\SubjectRequest;
use App\Models\Program;
use App\Models\Subject;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class SubjectController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->string('search')->toString();
        $subjects = Subject::query()
            ->with('program')
            ->forCurrentTenant()
            ->when($search !== '', fn ($query) => $query->where(fn ($query) => $query
                ->where('name', 'like', '%'.$search.'%')
                ->orWhere('code', 'like', '%'.$search.'%')))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('academic.subjects.index', compact('subjects', 'search'));
    }

    public function create(): View
    {
        return view('academic.subjects.create', $this->formData());
    }

    public function store(SubjectRequest $request): RedirectResponse
    {
        Subject::query()->create($request->validated());

        return redirect()->route('academic.subjects.index')->with('success', 'Mapel berhasil dibuat.');
    }

    public function edit(Subject $subject): View
    {
        $this->ensureCurrentTenant($subject);

        return view('academic.subjects.edit', array_merge($this->formData(), compact('subject')));
    }

    public function update(SubjectRequest $request, Subject $subject): RedirectResponse
    {
        $this->ensureCurrentTenant($subject);
        $subject->update($request->validated());

        return redirect()->route('academic.subjects.index')->with('success', 'Mapel berhasil diperbarui.');
    }

    public function destroy(Subject $subject): RedirectResponse
    {
        $this->ensureCurrentTenant($subject);
        $subject->delete();

        return redirect()->route('academic.subjects.index')->with('success', 'Mapel berhasil dihapus.');
    }

    private function formData(): array
    {
        return [
            'programs' => Program::query()->forCurrentTenant()->orderBy('name')->pluck('name', 'id')->prepend('Umum / lintas program', '')->all(),
        ];
    }

    private function ensureCurrentTenant(Subject $subject): void
    {
        abort_if($subject->tenant_id !== auth()->user()?->tenant_id, 404);
    }
}
