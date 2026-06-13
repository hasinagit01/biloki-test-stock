<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class ProductFactory extends Factory
{
    public function definition(): array
    {
        $quantity  = fake()->numberBetween(0, 50);
        $threshold = fake()->numberBetween(3, 10);

        return [
            'name'                => fake()->words(3, true),
            'description'         => fake()->optional()->sentence(),
            'price'               => fake()->randomFloat(2, 5, 1500),
            'quantity'            => $quantity,
            'low_stock_threshold' => $threshold,
            'category'            => fake()->randomElement(['Informatique', 'Périphériques', 'Audio', 'Stockage', 'Mobile']),
        ];
    }
}
