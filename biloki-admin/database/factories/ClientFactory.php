<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class ClientFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name'    => fake()->name(),
            'email'   => fake()->optional()->safeEmail(),
            'phone'   => fake()->optional()->phoneNumber(),
            'address' => fake()->optional()->address(),
        ];
    }
}
