<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Carbon\Carbon;

class kostSeeder extends Seeder
{
    public function run(): void
    {
        $now = Carbon::now();

        // 1. Buat 1 User fiktif
        $userId = DB::table('users')->insertGetId([
            'name' => 'Admin kost Pandu',
            'email' => 'adminpandu@bakost.com',
            'password' => Hash::make('password123'),
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        // 2. Data kost (Disesuaikan dengan migration)
        $datakost = [
            [
                'user_id' => $userId,
                'name' => 'Daren kost',
                'slug' => Str::slug('Daren kost'),
                'description' => 'kost nyaman dengan fasilitas lengkap dan lahan parkir yang luas.',
                'address' => 'Kelurahan Pandu',
                'city' => 'Manado',
                'gender_type' => 'campur',
                'thumbnail' => null,
                'nama_pemilik' => 'Bapak Daren',
                'kontak_pemilik' => '081234560001',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'user_id' => $userId,
                'name' => 'Palm Tree',
                'slug' => Str::slug('Palm Tree'),
                'description' => 'kost asri dengan taman dan fasilitas AC di setiap kamar.',
                'address' => 'Kelurahan Pandu',
                'city' => 'Manado',
                'gender_type' => 'campur',
                'thumbnail' => null,
                'nama_pemilik' => 'Ibu Palma',
                'kontak_pemilik' => '081234560002',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'user_id' => $userId,
                'name' => 'Hallo Dek kost',
                'slug' => Str::slug('Hallo Dek kost'),
                'description' => 'kost bersih dengan fasilitas WC dalam dan free kasur.',
                'address' => 'Kelurahan Pandu',
                'city' => 'Manado',
                'gender_type' => 'putra',
                'thumbnail' => null,
                'nama_pemilik' => 'Kak Adek',
                'kontak_pemilik' => '081234560003',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'user_id' => $userId,
                'name' => 'kost Berkat',
                'slug' => Str::slug('kost Berkat'),
                'description' => 'kost strategis dengan fasilitas dapur umum dan lahan parkir luar.',
                'address' => 'Kelurahan Pandu',
                'city' => 'Manado',
                'gender_type' => 'putri',
                'thumbnail' => null,
                'nama_pemilik' => 'Keluarga Berkat',
                'kontak_pemilik' => '081234560004',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'user_id' => $userId,
                'name' => 'Opa kost',
                'slug' => Str::slug('Opa kost'),
                'description' => 'kost tenang dekat dengan kantin, cocok untuk mahasiswa.',
                'address' => 'Kelurahan Pandu',
                'city' => 'Manado',
                'gender_type' => 'campur',
                'thumbnail' => null,
                'nama_pemilik' => 'Opa Hans',
                'kontak_pemilik' => '081234560005',
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ];

        // 3. Masukkan data ke tabel kosts
        DB::table('kosts')->insert($datakost);
    }
}