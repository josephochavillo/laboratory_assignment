<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;

class UserSeeder extends Seeder
{

public function run(): void
{
    // Create a known test user
    User::create([
        'username' => 'admin',
        'name' => 'Test Admin',
        'email' => 'admin@example.com',
        'password' => bcrypt('admin123'),
        'is_active' => true,
    ]);

    // Create 99 random users
    User::factory(99)->create();
    }
}