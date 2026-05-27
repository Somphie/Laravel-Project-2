<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Group;

class GroupSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Group::create([
            'name' => 'Groep 1',
            'description' => 'welkom in de groep',
            'deadline' => now()->addDays(7),
        ]);
        Group::create([
            'name' => 'Groep 2',
            'description' => 'je bent NIET welkom in de grupe',
            'deadline' => now()->addDays(7),
        ]);
        Group::create([
            'name' => 'Groep 3',
            'description' => 'je bent misschien welkom in de grouppe',
            'deadline' => now()->addDays(7),
        ]);
    }
}
