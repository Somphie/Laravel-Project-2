<?php

namespace Database\Factories;

use App\Models\Task;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class TaskFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => \App\Models\User::factory(),
            'group_id' => \App\Models\Group::factory(),
            'naam' => fake()->sentence(),
            'content' => fake()->paragraph(),
            'status' => fake()->randomNumberBetween(0, 2),
            'prioriteit' => fake()->randomNumberBetween(0, 2),
            'deadline' => fake()->dateTimeBetween('now', '+1 year'),
        ];
    }
}