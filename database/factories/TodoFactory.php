<?php

namespace Database\Factories;

use App\Models\Todo;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Todo>
 */
class TodoFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => $this->faker->sentence(4),
            'priority' => $this->faker->randomElement(['normal', 'medium', 'high']),
            'status' => $this->faker->randomElement(['pending', 'completed']),
            'due_date' => $this->faker->optional(0.8)->dateTimeBetween('now', '+30 days')?->getTimestamp(),
        ];
    }
}
