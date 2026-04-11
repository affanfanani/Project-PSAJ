<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Admin user (idempotent)
        User::updateOrCreate(
            ['email' => 'admin@gmail.com'],
            [
                'nama' => 'Admin',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'status' => 'aktif',
                'file_permohonan' => 'permohonan/admin_dummy.pdf',
                'is_verified' => true,
            ]
        );

        // Regular user (idempotent)
        User::updateOrCreate(
            ['email' => 'user@gmail.com'],
            [
                'nama' => 'Regular User',
                'password' => Hash::make('password'),
                'role' => 'user',
                'status' => 'aktif',
                'file_permohonan' => 'permohonan/user_dummy.pdf',
                'is_verified' => false,
            ]
        );
    }
}
