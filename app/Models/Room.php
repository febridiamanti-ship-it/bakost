<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Room extends Model
{
    use HasFactory;

    protected $guarded = ['id']; // Mengizinkan mass assignment selain kolom id

    // Relasi ke tabel kosts: 1 Kamar adalah milik 1 kost (Belongs To)
    public function kost()
    {
        return $this->belongsTo(kost::class);
    }

    // Relasi Many-to-Many ke Facility
    public function facilities()
    {
        return $this->belongsToMany(Facility::class);
    }
}