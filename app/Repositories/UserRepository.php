<?php

namespace App\Repositories;

use App\Models\User;

class UserRepository
{
    /**
     * @param  array{name: string, email: string, password: string, tenant_id?: int|null}  $data
     */
    public function create(array $data): User
    {
        return User::query()->create([
            'tenant_id' => $data['tenant_id'] ?? null,
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => $data['password'],
            'is_active' => true,
        ]);
    }
}
