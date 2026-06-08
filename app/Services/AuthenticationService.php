<?php

namespace App\Services;

use App\Models\User;
use App\Repositories\TenantRepository;
use App\Repositories\UserRepository;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class AuthenticationService
{
    public function __construct(
        private readonly UserRepository $users,
        private readonly TenantRepository $tenants,
    ) {}

    /**
     * @param  array{email: string, password: string, remember?: bool}  $credentials
     */
    public function attemptLogin(array $credentials): void
    {
        $remember = (bool) ($credentials['remember'] ?? false);

        if (! Auth::attempt([
            'email' => $credentials['email'],
            'password' => $credentials['password'],
            'is_active' => true,
        ], $remember)) {
            throw ValidationException::withMessages([
                'email' => 'Email, password, atau status akun tidak valid.',
            ]);
        }
    }

    /**
     * @param  array{tenant_name: string, name: string, email: string, password: string}  $data
     */
    public function register(array $data): User
    {
        $user = DB::transaction(function () use ($data): User {
            $tenant = $this->tenants->create([
                'name' => $data['tenant_name'],
                'email' => $data['email'],
            ]);

            $user = $this->users->create([
                'tenant_id' => $tenant->id,
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => $data['password'],
            ]);

            app(RolePermissionSeeder::class)->run();
            $user->assignRole('admin-bimbel');

            return $user;
        });

        Auth::login($user);

        return $user;
    }

    public function logout(): void
    {
        Auth::logout();
    }
}
