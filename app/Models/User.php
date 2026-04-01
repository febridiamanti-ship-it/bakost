<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable; 

    // Kolom yang diizinkan untuk diisi
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'telepon',
    ];

    // Kolom yang disembunyikan demi keamanan
    protected $hidden = [
        'password',
        'remember_token',
    ];

    // Konversi tipe data otomatis
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed', 
        ];
    }

    // Relasi ke tabel kost
    public function kosts()
    {
        return $this->hasMany(kost::class);
    }

    // === TAMBAHKAN 3 FUNGSI INI DI BAWAH RELASI KOST ===

    public function isAdmin()
    {
        return $this->role === 'admin';
    }

    public function isPemilik()
    {
        return $this->role === 'pemilik';
    }

    public function isPencari()
    {
        return $this->role === 'pencari';
    }
}