<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::create(['name' => 'User', 'email' => 'user@test.nl', 'password' => Hash::make('password'), 'isAdmin' => false]);
        User::create(['name' => 'User2', 'email' => 'user2@test.nl', 'password' => Hash::make('password'), 'isAdmin' => false]);
        User::create(['name' => 'Jan Software', 'email' => 'jan.software@test.nl', 'password' => Hash::make('password'), 'isAdmin' => false]);
        User::create(['name' => 'Admin','email' => 'admin@test.nl', 'password' => Hash::make('password'), 'isAdmin' => true]);
    }
}
