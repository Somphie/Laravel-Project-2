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
            'name' => 'sam',
            'email' => 'sam@test.nl',
            'password' => 'password',
            'isAdmin' => true,
        ]);
        User::create([
            'id' => 2,
            'name' => 'sophie',
            'email' => 'sophie@test.nl',
            'password' => 'password',
            'isAdmin' => true,
        ]);
        User::create([
            'id' => 3,
            'name' => 'bram',
            'email' => 'bram@test.nl',
            'password' => 'password',
            'isAdmin' => true,
        ]);
    }
}
