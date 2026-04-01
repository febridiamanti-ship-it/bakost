<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // UBAH JADI 'kosts' (pakai 's')
        Schema::create('kosts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->string('name');
            $table->string('slug'); 
            $table->text('description');
            $table->text('address');
            $table->string('city');
            $table->enum('gender_type', ['putra', 'putri', 'campur']);
            $table->string('thumbnail')->nullable(); 
            $table->string('nama_pemilik');
            $table->string('kontak_pemilik');
            
            // TAMBAHAN: Kolom is_available agar Dashboard Admin tidak Error 500
            $table->boolean('is_available')->default(true);
            
            $table->timestamps();
        });
    }

    public function down(): void
    {
        // UBAH JADI 'kosts'
        Schema::dropIfExists('kosts');
    }
};