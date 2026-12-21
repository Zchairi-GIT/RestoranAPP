<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class MenuFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => fake()->words(3, true),
            'category' => fake()->randomElement(['Ayam', 'Seafood', 'Minuman']),
            'price' => fake()->numberBetween(10, 100) * 1000,
            'stock' => fake()->numberBetween(10, 100),
            'image' => 'https://images.unsplash.com/photo-1546069901-ba9599a7e63c?auto=format&fit=crop&w=500&q=80',
        ];
    }
}
