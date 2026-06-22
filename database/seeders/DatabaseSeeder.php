<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Customer;
use App\Models\LaundryService;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::factory()->create([
            'name' => 'Admin Laundry',
            'email' => 'admin@laundry.test',
            'password' => bcrypt('password'),
            'role' => 'admin',
        ]);

        User::factory()->create([
            'name' => 'User Satu',
            'email' => 'user1@laundry.test',
            'password' => bcrypt('password'),
            'role' => 'user',
        ]);

        User::factory()->create([
            'name' => 'User Dua',
            'email' => 'user2@laundry.test',
            'password' => bcrypt('password'),
            'role' => 'user',
        ]);

        User::factory()->create([
            'name' => 'User Tiga',
            'email' => 'user3@laundry.test',
            'password' => bcrypt('password'),
            'role' => 'user',
        ]);

        Customer::factory()->count(10)->create();
        LaundryService::factory()->count(8)->create();
    }
}