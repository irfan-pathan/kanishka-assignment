<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /** All sample accounts use the password "password". */
    public function run(): void
    {
        User::factory()->admin()->create(['name' => 'Aisha Admin', 'email' => 'admin@gmail.com']);
        User::factory()->admin()->create(['name' => 'Rahul Manager', 'email' => 'manager@gmail.com']);

        User::factory()->employee()->create(['name' => 'Priya Sharma', 'email' => 'priya@gmail.com']);
        User::factory()->employee()->create(['name' => 'Arjun Mehta', 'email' => 'arjun@gmail.com']);
        User::factory()->employee()->create(['name' => 'Sneha Patil', 'email' => 'sneha@gmail.com']);

        User::factory()->employee()->inactive()->create(['name' => 'Former Employee', 'email' => 'former@gmail.com']);
    }
}
