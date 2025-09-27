<?php

namespace Database\Factories;

use App\Models\{Project,User};
use Illuminate\Database\Eloquent\Factories\Factory;

class TaskFactory extends Factory
{
    public function definition(): array {
        return [
            'title' => fake()->sentence(4),
            'description' => fake()->paragraph(),
            'status' => fake()->randomElement(['pending','in-progress','done']),
            'due_date' => now()->addDays(rand(1,30))->toDateString(),
            'project_id' => Project::factory(),
            'assigned_to' => User::factory()->manager(),
        ];
    }
}
