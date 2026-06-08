<?php

namespace App\Services;

use App\Models\ParentProfile;
use App\Models\Student;
use App\Models\Tutor;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;

class ProfileUserAccountService
{
    public function createLoginUser(int $tenantId, string $name, string $email, string $password, string $roleSlug): User
    {
        $user = User::query()->create([
            'tenant_id' => $tenantId,
            'name' => $name,
            'email' => $email,
            'password' => $password,
            'is_active' => true,
        ]);

        $user->assignRole($roleSlug);

        return $user;
    }

    /**
     * @return array<int, string>
     */
    public function availableUserOptions(?int $tenantId, ?Model $currentProfile = null): array
    {
        return User::query()
            ->where('tenant_id', $tenantId)
            ->whereNotIn('id', $this->usedUserIds($currentProfile))
            ->orderBy('name')
            ->pluck('name', 'id')
            ->prepend('Tidak ditautkan', '')
            ->all();
    }

    public function isAvailable(?int $userId, ?Model $currentProfile = null): bool
    {
        if ($userId === null) {
            return true;
        }

        return ! in_array($userId, $this->usedUserIds($currentProfile), true);
    }

    /**
     * @return list<int>
     */
    private function usedUserIds(?Model $currentProfile = null): array
    {
        return collect([
            $this->usedIdsFor(Student::class, $currentProfile),
            $this->usedIdsFor(ParentProfile::class, $currentProfile),
            $this->usedIdsFor(Tutor::class, $currentProfile),
        ])
            ->flatten()
            ->unique()
            ->values()
            ->all();
    }

    /**
     * @param  class-string<Model>  $model
     * @return list<int>
     */
    private function usedIdsFor(string $model, ?Model $currentProfile): array
    {
        return $model::query()
            ->whereNotNull('user_id')
            ->when(
                $currentProfile instanceof $model,
                fn ($query) => $query->whereKeyNot($currentProfile->getKey()),
            )
            ->pluck('user_id')
            ->map(fn ($id): int => (int) $id)
            ->all();
    }
}
