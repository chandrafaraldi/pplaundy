<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Atribut yang dapat diisi secara massal (Mass Assignment).
     * Kolom 'username' dan 'id_level' ditambahkan agar sesuai dengan tabel laundry Anda.
     */
    protected $fillable = [
        'name',
        'username',
        'password',
        'id_level',
    ];

    /**
     * Atribut yang harus disembunyikan untuk array (saat pengambilan data).
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Atribut yang harus dikonversi tipe datanya (casting).
     */
    protected function casts(): array
    {
        return [
            'password' => 'hashed',
        ];
    }
}