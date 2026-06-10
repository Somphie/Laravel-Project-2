<?php

namespace Database\Seeders;

use App\Models\Group;
use App\Models\User;
use Illuminate\Database\Seeder;

class GroupSeeder extends Seeder
{
    public function run(): void
    {
        $groep1 = Group::create(['name' => 'Bam4a24', 'description' => 'De takenwebsite', 'deadline' => now()->addDays(7)]);
        $groep2 = Group::create(['name' => 'Bam4a25', 'description' => 'Winkelproject', 'deadline' => now()->addDays(7)]);
        $groep3 = Group::create(['name' => 'Stage', 'description' => 'Stage', 'deadline' => now()->addDays(7)]);

        $users = User::all();

        $groep1->users()->attach($users->whereIn('name', ['User', 'User2', 'Jan Software'])->pluck('id'));
        $groep2->users()->attach($users->whereIn('name', ['User2', 'Admin', 'Jan Software'])->pluck('id'));
        $groep3->users()->attach($users->pluck('id'));
    }
}
