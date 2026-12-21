<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class NotificationFactory extends Factory
{
    public function definition(): array
    {
        return [
            'title' => fake()->sentence(3),
            'message' => fake()->sentence(6),
            'type' => fake()->randomElement(['order', 'stock', 'info']),
            'is_read' => fake()->boolean(20),
        ];
    }
}
