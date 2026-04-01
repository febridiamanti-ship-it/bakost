<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class kost extends Model
{
    use HasFactory;

    // Mengizinkan mass assignment (agar mudah insert data)
    protected $guarded = ['id']; 

    // Relasi ke tabel users: 1 kost dimiliki oleh 1 User (Belongs To)
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relasi ke tabel rooms: 1 kost memiliki banyak Kamar (Has Many)
    public function rooms()
    {
        return $this->hasMany(Room::class);
    }
}