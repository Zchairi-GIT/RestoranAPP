<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Carbon\Carbon;

class OrderFactory extends Factory
{
    public function definition(): array
    {
        return [
            'order_code' => 'ORD-' . fake()->unique()->numerify('####'),
            'items' => fake()->numberBetween(1, 3) . 'x ' . fake()->words(2, true),
            'total' => fake()->numberBetween(20, 200) * 1000,
            'status' => fake()->randomElement(['pending', 'cooking', 'ready', 'completed']),
            'payment_method' => fake()->randomElement(['Tunai', 'QRIS', 'Transfer Bank']),
            'order_date' => Carbon::now()->format('Y-m-d'),
        ];
    }
}
