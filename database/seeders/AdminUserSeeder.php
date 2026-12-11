<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     * Seed or update the administrator account safely without modifying other users.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@serverone.com'],
            [
                'name' => 'Administrator SERVER ONE',
                'phone' => '081234567890',
                'password' => Hash::make('password123'),
                'role' => 'admin',
                'status' => 'active',
            ]
        );
    }
}
