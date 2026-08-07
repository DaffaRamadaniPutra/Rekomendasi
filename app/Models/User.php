<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;

/**
 * Model User — merepresentasikan akun administrator/pakar yang mengelola sistem.
 * Tabel: users
 */
class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * Kolom yang diizinkan untuk mass assignment.
     */
    protected $fillable = [
        'name',     // Nama administrator
        'email',    // Email administrator (digunakan untuk login)
        'password', // Password (akan ter-hash otomatis)
        'role'      // Peran akun (misal: admin, pakar)
    ];

    /**
     * Kolom yang disembunyikan saat data dikonversi ke array/JSON.
     */
    protected $hidden = [
        'password',
        'remember_token'
    ];

    /**
     * Cast tipe data untuk kolom tertentu.
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed', // Otomatis meng-hash password saat disimpan
        ];
    }
}