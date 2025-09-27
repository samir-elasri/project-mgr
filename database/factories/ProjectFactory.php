<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProjectFactory extends Factory
{
    public function definition(): array {
        return [
            'title' => fake()->sentence(3),
            'description' => fake()->paragraph(),
            'start_date' => now()->subDays(rand(1,30))->toDateString(),
            'end_date' => now()->addDays(rand(1,60))->toDateString(),
            'created_by' => User::factory()->admin(),
        ];
    }
}
