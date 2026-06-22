<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class LaundryServiceFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => fake()->randomElement(['Cuci Kering', 'Setrika', 'Cuci Komplit', 'Express Wash', 'Dry Cleaning']),
            'unit_type' => fake()->randomElement(['kilo', 'pcs', 'set']),
            'estimated_duration_minutes' => fake()->numberBetween(30, 240),
            'unit_price' => fake()->randomFloat(2, 5000, 50000),
            'category' => fake()->randomElement(['cuci', 'setrika', 'komplit', 'express']),
            'description' => fake()->sentence(),
            'is_active' => true,
        ];
    }
}