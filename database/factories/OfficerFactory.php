<?php

namespace Database\Factories;

use App\Models\Agency;
use App\Models\Officer;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Officer>
 */
class OfficerFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'agency_id' => Agency::factory(),
            'badge_number' => strtoupper(fake()->unique()->bothify('??-####')),
            'department' => fake()->optional()->word(),
            'position' => fake()->optional()->jobTitle(),
        ];
    }
}
