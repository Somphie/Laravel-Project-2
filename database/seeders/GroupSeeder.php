<?php

namespace Database\Seeders;

use App\Models\Group;
use App\Models\User;
use Illuminate\Database\Seeder;

class GroupSeeder extends Seeder
{
    public function run(): void
    {
        $groep1 = Group::create(['name' => 'Groep 1', 'description' => 'Welkom in de groep',                     'deadline' => now()->addDays(7)]);
        $groep2 = Group::create(['name' => 'Groep 2', 'description' => 'Je bent NIET welkom in deze groep',      'deadline' => now()->addDays(7)]);
        $groep3 = Group::create(['name' => 'Groep 3', 'description' => 'Je bent misschien welkom in deze groep', 'deadline' => now()->addDays(7)]);

        $users = User::all();

        $groep1->users()->attach($users->whereIn('name', ['Sam', 'Sophie'])->pluck('id'));
        $groep2->users()->attach($users->whereIn('name', ['Sophie', 'Bram'])->pluck('id'));
        $groep3->users()->attach($users->pluck('id'));
    }
}
