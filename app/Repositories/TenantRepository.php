<?php

namespace App\Repositories;

use App\Models\Tenant;
use Illuminate\Support\Str;

class TenantRepository
{
    /**
     * @param  array{name: string, email?: string|null}  $data
     */
    public function create(array $data): Tenant
    {
        return Tenant::query()->create([
            'name' => $data['name'],
            'slug' => $this->uniqueSlug($data['name']),
            'email' => $data['email'] ?? null,
            'is_active' => true,
            'attendance_radius_meters' => 100,
        ]);
    }

    private function uniqueSlug(string $name): string
    {
        $baseSlug = Str::slug($name);
        $baseSlug = $baseSlug === '' ? 'tenant' : $baseSlug;
        $slug = $baseSlug;
        $counter = 2;

        while (Tenant::query()->where('slug', $slug)->exists()) {
            $slug = $baseSlug.'-'.$counter;
            $counter++;
        }

        return $slug;
    }
}
