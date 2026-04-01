<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rooms', function (Blueprint $table) {
            $table->id();
            // Ini sudah benar mencari ke 'kosts'
            $table->foreignId('kost_id')->constrained('kosts')->onDelete('cascade');
            $table->string('name'); // Contoh: Tipe Deluxe
            $table->integer('price_per_month');
            $table->integer('room_total'); // Total semua kamar
            $table->integer('room_available'); // Kamar yang masih kosong
            $table->text('room_size'); // Contoh: 3x4 meter
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rooms');
    }
};