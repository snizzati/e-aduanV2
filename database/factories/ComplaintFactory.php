<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Complaint;
use App\Models\Officer;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Complaint>
 */
class ComplaintFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $status = fake()->randomElement(['pending', 'in_progress', 'resolved', 'rejected']);

        return [
            'reference_no' => 'REF-' . strtoupper(Str::random(8)),
            'user_id' => User::factory(),
            'category_id' => Category::factory(),
            'assigned_to' => null,
            'title' => fake()->sentence(6),
            'description' => fake()->paragraph(3),
            'location' => fake()->optional()->address(),
            'latitude' => fake()->optional()->latitude(),
            'longitude' => fake()->optional()->longitude(),
            'status' => $status,
            'priority' => fake()->randomElement(['low', 'medium', 'high', 'urgent']),
            'resolved_at' => $status === 'resolved' ? now() : null,
        ];
    }

    public function pending(): static
    {
        return $this->state(['status' => 'pending', 'resolved_at' => null]);
    }

    public function resolved(): static
    {
        return $this->state(['status' => 'resolved', 'resolved_at' => now()]);
    }
}
