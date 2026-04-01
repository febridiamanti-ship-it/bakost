<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Kost; // Tambahkan ini
use Carbon\Carbon;

class RoomSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $now = Carbon::now();

        // 1. Ambil semua ID dari tabel kosts yang baru saja dibuat oleh kostSeeder
        $kosts = Kost::all();

        // Cek jika data kost kosong, batalkan seeding room agar tidak error
        if ($kosts->isEmpty()) {
            $this->command->warn("Data Kost kosong! Jalankan kostSeeder terlebih dahulu.");
            return;
        }

        // 2. Mapping data rooms menggunakan ID yang benar-benar ada di database
        $dataRooms = [
            [
                'kost_id' => $kosts->skip(0)->first()->id ?? null, // Terhubung ke Kost ke-1
                'name' => 'Kamar Standar',
                'price_per_month' => 700000,
                'room_total' => 10,
                'room_available' => 3,
                'room_size' => '3x3 meter',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'kost_id' => $kosts->skip(1)->first()->id ?? null, // Terhubung ke Kost ke-2
                'name' => 'Kamar AC Eksklusif',
                'price_per_month' => 850000,
                'room_total' => 15,
                'room_available' => 5,
                'room_size' => '4x4 meter',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'kost_id' => $kosts->skip(2)->first()->id ?? null, // Terhubung ke Kost ke-3
                'name' => 'Kamar Standar Plus',
                'price_per_month' => 800000,
                'room_total' => 8,
                'room_available' => 2,
                'room_size' => '3x4 meter',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'kost_id' => $kosts->skip(3)->first()->id ?? null, // Terhubung ke Kost ke-4
                'name' => 'Kamar Ekonomi',
                'price_per_month' => 600000,
                'room_total' => 12,
                'room_available' => 4,
                'room_size' => '3x3 meter',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'kost_id' => $kosts->skip(4)->first()->id ?? null, // Terhubung ke Kost ke-5
                'name' => 'Kamar Reguler',
                'price_per_month' => 600000,
                'room_total' => 20,
                'room_available' => 8,
                'room_size' => '3x4 meter',
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ];

        // 3. Filter data agar hanya memasukkan yang kost_id nya tidak null
        $filteredRooms = array_filter($dataRooms, function ($room) {
            return !is_null($room['kost_id']);
        });

        if (!empty($filteredRooms)) {
            DB::table('rooms')->insert($filteredRooms);
        }
    }
}