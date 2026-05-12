<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Task;

class TaskSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Task::create([
            'user_id' => 1,
            'naam' => 'Task 1',
            'content' => 'Content for Task 1',
            'status' => 0,
            'prioriteit' => 2,
            'deadline' => now()->addDays(7),
        ]);
    }
}
