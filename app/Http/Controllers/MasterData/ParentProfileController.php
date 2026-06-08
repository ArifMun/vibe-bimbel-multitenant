<?php

namespace App\Http\Controllers\MasterData;

use App\Http\Controllers\Controller;
use App\Http\Requests\ParentProfileRequest;
use App\Models\ParentProfile;
use App\Services\ProfileUserAccountService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ParentProfileController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->string('search')->toString();

        $parents = ParentProfile::query()
            ->withCount('students')
            ->forCurrentTenant()
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($query) use ($search): void {
                    $query->where('name', 'like', '%'.$search.'%')
                        ->orWhere('phone', 'like', '%'.$search.'%')
                        ->orWhere('email', 'like', '%'.$search.'%');
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('master-data.parents.index', compact('parents', 'search'));
    }

    public function create(): View
    {
        return view('master-data.parents.create', $this->formData());
    }

    public function store(ParentProfileRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $loginEmail = $data['login_email'] ?? null;
        $loginPassword = $data['login_password'] ?? null;
        unset($data['login_email'], $data['login_password']);

        if ($loginEmail && $loginPassword) {
            $data['user_id'] = app(ProfileUserAccountService::class)
                ->createLoginUser($request->user()->tenant_id, $data['name'], $loginEmail, $loginPassword, 'orang-tua')
                ->id;
        }

        ParentProfile::query()->create($data);

        return redirect()->route('master-data.parents.index')->with('success', 'Orang tua berhasil dibuat.');
    }

    public function edit(ParentProfile $parent): View
    {
        $this->ensureCurrentTenant($parent);

        return view('master-data.parents.edit', array_merge($this->formData($parent), compact('parent')));
    }

    public function update(ParentProfileRequest $request, ParentProfile $parent): RedirectResponse
    {
        $this->ensureCurrentTenant($parent);

        $data = $request->validated();
        $loginEmail = $data['login_email'] ?? null;
        $loginPassword = $data['login_password'] ?? null;
        unset($data['login_email'], $data['login_password']);

        if ($loginEmail && $loginPassword) {
            $data['user_id'] = app(ProfileUserAccountService::class)
                ->createLoginUser($request->user()->tenant_id, $data['name'], $loginEmail, $loginPassword, 'orang-tua')
                ->id;
        }

        $parent->update($data);

        return redirect()->route('master-data.parents.index')->with('success', 'Orang tua berhasil diperbarui.');
    }

    public function destroy(ParentProfile $parent): RedirectResponse
    {
        $this->ensureCurrentTenant($parent);

        $parent->delete();

        return redirect()->route('master-data.parents.index')->with('success', 'Orang tua berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function formData(?ParentProfile $parent = null): array
    {
        return [
            'users' => app(ProfileUserAccountService::class)
                ->availableUserOptions(auth()->user()?->tenant_id, $parent),
        ];
    }

    private function ensureCurrentTenant(ParentProfile $parent): void
    {
        abort_if($parent->tenant_id !== auth()->user()?->tenant_id, 404);
    }
}
