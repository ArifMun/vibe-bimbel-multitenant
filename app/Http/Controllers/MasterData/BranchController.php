<?php

namespace App\Http\Controllers\MasterData;

use App\Http\Controllers\Controller;
use App\Http\Requests\BranchRequest;
use App\Models\Branch;
use App\Services\CurrentTenant;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class BranchController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->string('search')->toString();

        $branches = Branch::query()
            ->forCurrentTenant()
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($query) use ($search): void {
                    $query->where('name', 'like', '%'.$search.'%')
                        ->orWhere('code', 'like', '%'.$search.'%')
                        ->orWhere('address', 'like', '%'.$search.'%');
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('master-data.branches.index', [
            'branches' => $branches,
            'search' => $search,
        ]);
    }

    public function create(CurrentTenant $currentTenant): View
    {
        abort_if($currentTenant->id() === null, 403, 'Cabang harus dibuat dalam tenant aktif.');

        return view('master-data.branches.create');
    }

    public function store(BranchRequest $request, CurrentTenant $currentTenant): RedirectResponse
    {
        abort_if($currentTenant->id() === null, 403, 'Cabang harus dibuat dalam tenant aktif.');

        Branch::query()->create($request->validated());

        return redirect()
            ->route('master-data.branches.index')
            ->with('success', 'Cabang berhasil dibuat.');
    }

    public function edit(Branch $branch): View
    {
        $this->ensureBranchBelongsToCurrentTenant($branch);

        return view('master-data.branches.edit', [
            'branch' => $branch,
        ]);
    }

    public function update(BranchRequest $request, Branch $branch): RedirectResponse
    {
        $this->ensureBranchBelongsToCurrentTenant($branch);

        $branch->update($request->validated());

        return redirect()
            ->route('master-data.branches.index')
            ->with('success', 'Cabang berhasil diperbarui.');
    }

    public function destroy(Branch $branch): RedirectResponse
    {
        $this->ensureBranchBelongsToCurrentTenant($branch);

        $branch->delete();

        return redirect()
            ->route('master-data.branches.index')
            ->with('success', 'Cabang berhasil dihapus.');
    }

    private function ensureBranchBelongsToCurrentTenant(Branch $branch): void
    {
        $tenantId = app(CurrentTenant::class)->id();

        if ($tenantId !== null && $branch->tenant_id !== $tenantId) {
            abort(404);
        }
    }
}
