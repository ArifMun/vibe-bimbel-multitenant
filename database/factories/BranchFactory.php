<?php

namespace Database\Factories;

use App\Models\Branch;
use App\Models\Tenant;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Branch>
 */
class BranchFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = 'Cabang '.$this->faker->city();

        return [
            'tenant_id' => Tenant::factory(),
            'code' => strtoupper(Str::limit(Str::slug($name, ''), 8, '')),
            'name' => $name,
            'address' => $this->faker->address(),
            'phone' => $this->faker->phoneNumber(),
            'email' => $this->faker->safeEmail(),
            'latitude' => $this->faker->latitude(-8, -5),
            'longitude' => $this->faker->longitude(105, 112),
            'attendance_radius_meters' => 100,
            'is_active' => true,
        ];
    }
}
