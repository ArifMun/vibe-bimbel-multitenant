<?php

namespace App\Services;

use App\Models\Tenant;
use App\Models\User;
use Illuminate\Contracts\Auth\Factory as AuthFactory;

class CurrentTenant
{
    private ?Tenant $tenant = null;

    private bool $resolved = false;

    public function __construct(
        private readonly AuthFactory $auth,
    ) {}

    public function get(): ?Tenant
    {
        if ($this->resolved) {
            return $this->tenant;
        }

        $user = $this->auth->guard()->user();

        if ($user instanceof User) {
            $this->tenant = $user->tenant;
        }

        $this->resolved = true;

        return $this->tenant;
    }

    public function set(?Tenant $tenant): void
    {
        $this->tenant = $tenant;
        $this->resolved = true;
    }

    public function id(): ?int
    {
        return $this->get()?->id;
    }
}
