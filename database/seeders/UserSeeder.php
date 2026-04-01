<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Akun Admin (Untuk kelola semua data)
        User::create([
            'name' => 'Administrator Bakost',
            'email' => 'admin@bakost.com',
            'password' => Hash::make('password123'),
            'role' => 'admin',
            'phone_number' => '081100001111',
        ]);

        // 2. Akun Pemilik Kost (Untuk posting & kelola kost sendiri)
        User::create([
            'name' => 'Bapak refzi (Pemilik)',
            'email' => 'pemilik@bakost.com',
            'password' => Hash::make('password123'),
            'role' => 'pemilik',
            'phone_number' => '083131965158',
        ]);

        // 3. Akun Pencari Kost (User biasa/Mahasiswa)
        User::create([
            'name' => 'Inkria (Pencari)',
            'email' => 'pencari@bakost.com',
            'password' => Hash::make('password123'),
            'role' => 'pencari',
            'phone_number' => '083322223333',
        ]);
    }
}