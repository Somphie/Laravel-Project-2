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
            'group_id' => 1,
            'naam' => 'Task 1',
            'content' => 'Content for Task 1',
            'status' => 0,
            'prioriteit' => 2,
            'deadline' => now()->addDays(7),
        ]);
        Task::create([
            'group_id' => 1,
            'naam' => 'Task 2',
            'content' => 'Content for Task 2',
            'status' => 1,
            'prioriteit' => 1,
            'deadline' => now()->addDays(7),
        ]);
        Task::create([
            'group_id' => 3,
            'naam' => 'Task 3',
            'content' => 'Content for Task 3',
            'status' => 0,
            'prioriteit' => 3,
            'deadline' => now()->addDays(7),
        ]);
        Task::create([
            'group_id' => 2,
            'naam' => 'Task 4',
            'content' => 'Content for Task 4',
            'status' => 0,
            'prioriteit' => 3,
            'deadline' => now()->addDays(7),
        ]);
    }
}
