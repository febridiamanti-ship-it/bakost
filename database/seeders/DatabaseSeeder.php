<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
        FacilitySeeder::class, // 1. Master fasilitas (Wifi, AC, dll)
        kostSeeder::class,     // 2. Data kost & User
        RoomSeeder::class,     // 3. Data Kamar (yang nanti akan ditempelkan fasilitas)
        UserSeeder::class,
    ]);
    
}
}
