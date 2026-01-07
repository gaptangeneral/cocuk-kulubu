<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@cocukkulubu.com'],
            [
                'name' => 'Admin',
                'username' => 'admin',
                'password' => 'admin.12866',
                'role' => 'admin',
            ]
        );
    }
}
