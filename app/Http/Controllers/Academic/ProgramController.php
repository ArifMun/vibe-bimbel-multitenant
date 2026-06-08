<?php

namespace App\Http\Controllers\Academic;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProgramRequest;
use App\Models\Program;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ProgramController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->string('search')->toString();
        $programs = Program::query()
            ->withCount(['subjects', 'classes'])
            ->forCurrentTenant()
            ->when($search !== '', fn ($query) => $query->where(fn ($query) => $query
                ->where('name', 'like', '%'.$search.'%')
                ->orWhere('code', 'like', '%'.$search.'%')))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('academic.programs.index', compact('programs', 'search'));
    }

    public function create(): View
    {
        return view('academic.programs.create');
    }

    public function store(ProgramRequest $request): RedirectResponse
    {
        Program::query()->create($request->validated());

        return redirect()->route('academic.programs.index')->with('success', 'Program berhasil dibuat.');
    }

    public function edit(Program $program): View
    {
        $this->ensureCurrentTenant($program);

        return view('academic.programs.edit', compact('program'));
    }

    public function update(ProgramRequest $request, Program $program): RedirectResponse
    {
        $this->ensureCurrentTenant($program);
        $program->update($request->validated());

        return redirect()->route('academic.programs.index')->with('success', 'Program berhasil diperbarui.');
    }

    public function destroy(Program $program): RedirectResponse
    {
        $this->ensureCurrentTenant($program);
        $program->delete();

        return redirect()->route('academic.programs.index')->with('success', 'Program berhasil dihapus.');
    }

    private function ensureCurrentTenant(Program $program): void
    {
        abort_if($program->tenant_id !== auth()->user()?->tenant_id, 404);
    }
}
