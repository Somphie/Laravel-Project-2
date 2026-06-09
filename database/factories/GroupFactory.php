<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class GroupFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name'        => fake()->company(),
            'description' => fake()->paragraph(),
            'deadline'    => fake()->dateTimeBetween('+1 week', '+1 month'),
        ];
    }
}
