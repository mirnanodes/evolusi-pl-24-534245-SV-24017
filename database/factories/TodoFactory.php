<?php

namespace Database\Factories;

use App\Models\Todo;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Todo>
 */
class TodoFactory extends Factory
{
    public function definition(): array
    {
        $createdAt = fake()->dateTimeBetween('2025-12-01', '2026-12-01')->format('Y-m-d H:i:s');

        return [
            'title' => fake()->sentence(6),
            'is_done' => fake()->boolean(40),
            'created_at' => $createdAt,
            'updated_at' => $createdAt,
        ];
    }
}
