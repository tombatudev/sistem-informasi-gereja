<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Spatie\Permission\Models\Role;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Cek apakah user dengan email admin@example.com sudah ada
        $user = User::firstOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Admin',
                'password' => bcrypt('password'), // ganti dengan password yang aman
            ]
        );

        // Pastikan role admin sudah ada, lalu assign ke user
        $adminRole = Role::firstOrCreate(['name' => 'admin']);
        $user->assignRole($adminRole);
    }
}