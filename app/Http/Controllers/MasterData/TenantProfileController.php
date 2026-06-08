<?php

namespace App\Http\Controllers\MasterData;

use App\Http\Controllers\Controller;
use App\Http\Requests\TenantProfileRequest;
use App\Services\CurrentTenant;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class TenantProfileController extends Controller
{
    public function edit(CurrentTenant $currentTenant): View
    {
        abort_if(request()->user()?->isSuperAdmin(), 403, 'Super Admin mengelola tenant dari halaman global.');

        $tenant = $currentTenant->get();

        abort_if($tenant === null, 403, 'Profil tenant hanya tersedia untuk user tenant.');

        return view('master-data.tenant.edit', compact('tenant'));
    }

    public function update(TenantProfileRequest $request, CurrentTenant $currentTenant): RedirectResponse
    {
        abort_if($request->user()?->isSuperAdmin(), 403, 'Super Admin mengelola tenant dari halaman global.');

        $tenant = $currentTenant->get();

        abort_if($tenant === null, 403, 'Profil tenant hanya tersedia untuk user tenant.');

        $tenant->update($request->validated());

        return redirect()
            ->route('master-data.tenant.edit')
            ->with('success', 'Profil tenant berhasil diperbarui.');
    }
}
