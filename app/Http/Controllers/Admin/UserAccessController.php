<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Role;
use App\Models\User;
use Illuminate\Contracts\View\View;

class UserAccessController extends Controller
{
    public function index(): View
    {
        $user = request()->user();

        $roles = Role::query()
            ->withCount(['users', 'permissions'])
            ->where(function ($query) use ($user): void {
                $query->whereNull('tenant_id')
                    ->orWhere('tenant_id', $user?->tenant_id);
            })
            ->orderByDesc('is_system')
            ->orderBy('name')
            ->get();

        $users = User::query()
            ->with('roles')
            ->where('tenant_id', $user?->tenant_id)
            ->latest()
            ->limit(8)
            ->get();

        return view('admin.user-access.index', [
            'roles' => $roles,
            'users' => $users,
        ]);
    }
}
