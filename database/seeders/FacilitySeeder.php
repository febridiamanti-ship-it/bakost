<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class FacilitySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $now = Carbon::now();

        $facilities = [
            ['name' => 'WiFi', 'icon' => 'wifi.png'],
            ['name' => 'AC', 'icon' => 'ac.png'],
            ['name' => 'Kamar Mandi Dalam', 'icon' => 'wc.png'],
            ['name' => 'Lemari', 'icon' => 'cupboard.png'],
            ['name' => 'Kasur', 'icon' => 'bed.png'],
        ];

        foreach ($facilities as $f) {
            DB::table('facilities')->updateOrInsert(
                ['name' => $f['name']], // Cek berdasarkan nama agar tidak duplikat
                [
                    'icon' => $f['icon'],
                    'created_at' => $now,
                    'updated_at' => $now,
                ]
            );
        }
    }
}