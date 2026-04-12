<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
    // call user seeder compatible with custom users table

        User::create([
            'nama' => 'Admin',
            'email' => 'admin@gmail.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
            'status' => 'aktif',
            'file_permohonan' => 'path/to/file',
            'verif' => true
        ]);
        User::create([
            'nama' => 'user',
            'email' => 'user@gmail.com',
            'password' => bcrypt('password'),
            'role' => 'user',
            'status' => 'nonaktif',
            'file_permohonan' => 'path/to/file',
            'verif' => false
        ]);
    }
}
