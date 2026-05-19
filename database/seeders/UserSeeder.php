<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'id' => 1,
            'name' => 'Sam',
            'email' => 'sam@test.nl',
            'password' => 'password',
            'isAdmin' => true,
        ]);
        User::create([
            'id' => 2,
            'name' => 'Sophie',
            'email' => 'sophie@test.nl',
            'password' => 'password',
            'isAdmin' => true,
        ]);
        User::create([
            'id' => 3,
            'name' => 'Bram',
            'email' => 'bram@test.nl',
            'password' => 'password',
            'isAdmin' => true,
        ]);
        User::create([
            'id' => 4,
            'name' => 'Bas van Cleef',
            'email' => 'gewoonbas@test.nl',
            'password' => 'password',
            'isAdmin' => false,
        ]);
    }
}