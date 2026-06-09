<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::create(['name' => 'Sam',          'email' => 'sam@test.nl',        'password' => Hash::make('password'), 'isAdmin' => true]);
        User::create(['name' => 'Sophie',       'email' => 'sophie@test.nl',     'password' => Hash::make('password'), 'isAdmin' => true]);
        User::create(['name' => 'Bram',         'email' => 'bram@test.nl',       'password' => Hash::make('password'), 'isAdmin' => true]);
        User::create(['name' => 'Bas van Cleef','email' => 'gewoonbas@test.nl',  'password' => Hash::make('password'), 'isAdmin' => false]);
    }
}
