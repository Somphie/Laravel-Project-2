<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class TaskFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id'   => \App\Models\User::factory(),
            'group_id'  => \App\Models\Group::factory(),
            'naam'      => fake()->sentence(),
            'content'   => fake()->paragraph(),
            'status'    => fake()->numberBetween(0, 1),
            'prioriteit'=> fake()->numberBetween(0, 2),
            'deadline'  => fake()->dateTimeBetween('now', '+1 year'),
        ];
    }
}
