<?php

namespace App\Http\Controllers\MasterData;

use App\Http\Controllers\Controller;
use App\Http\Requests\UserManagementRequest;
use App\Models\Role;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class UserManagementController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->string('search')->toString();

        $users = User::query()
            ->with('roles')
            ->where('tenant_id', $request->user()?->tenant_id)
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($query) use ($search): void {
                    $query->where('name', 'like', '%'.$search.'%')
                        ->orWhere('email', 'like', '%'.$search.'%');
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('master-data.users.index', [
            'users' => $users,
            'search' => $search,
        ]);
    }

    public function create(Request $request): View
    {
        return view('master-data.users.create', [
            'roles' => $this->roles($request),
        ]);
    }

    public function store(UserManagementRequest $request): RedirectResponse
    {
        $data = $request->validated();

        $user = User::query()->create([
            'tenant_id' => $request->user()?->tenant_id,
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => $data['password'],
            'is_active' => $data['is_active'],
        ]);

        $this->syncRole($user, $data['role_slug'] ?? null);

        return redirect()
            ->route('master-data.users.index')
            ->with('success', 'User berhasil dibuat.');
    }

    public function edit(Request $request, User $user): View
    {
        $this->ensureTenantUser($request, $user);

        return view('master-data.users.edit', [
            'managedUser' => $user->load('roles'),
            'roles' => $this->roles($request),
        ]);
    }

    public function update(UserManagementRequest $request, User $user): RedirectResponse
    {
        $this->ensureTenantUser($request, $user);

        $data = $request->validated();
        $payload = [
            'name' => $data['name'],
            'email' => $data['email'],
            'is_active' => $data['is_active'],
        ];

        if (! empty($data['password'])) {
            $payload['password'] = $data['password'];
        }

        $user->update($payload);
        $this->syncRole($user, $data['role_slug'] ?? null);

        return redirect()
            ->route('master-data.users.index')
            ->with('success', 'User berhasil diperbarui.');
    }

    public function destroy(Request $request, User $user): RedirectResponse
    {
        $this->ensureTenantUser($request, $user);

        abort_if($request->user()?->is($user), 422, 'User aktif tidak bisa menghapus dirinya sendiri.');

        $user->delete();

        return redirect()
            ->route('master-data.users.index')
            ->with('success', 'User berhasil dihapus.');
    }

    private function ensureTenantUser(Request $request, User $user): void
    {
        abort_if($user->tenant_id !== $request->user()?->tenant_id, 404);
    }

    /**
     * @return array<string, string>
     */
    private function roles(Request $request): array
    {
        return Role::query()
            ->where('tenant_id', $request->user()?->tenant_id)
            ->orderBy('name')
            ->pluck('name', 'slug')
            ->prepend('Tanpa role', '')
            ->all();
    }

    private function syncRole(User $user, ?string $roleSlug): void
    {
        $user->roles()->detach();

        if ($roleSlug) {
            $user->assignRole($roleSlug);
        }
    }
}
