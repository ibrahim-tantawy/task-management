<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(RoleSeeder::class);

        $admin = User::create([
            'name' => 'Admin User',
            'email' => 'test@admin.com',
            'password' => bcrypt('password'),
        ]);
        $admin->assignRole('Admin');
    }
}