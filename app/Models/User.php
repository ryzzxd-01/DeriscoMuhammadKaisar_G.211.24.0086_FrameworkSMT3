<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    // Nonaktifkan timestamps karena tabel tidak punya created_at / updated_at
    public $timestamps = false;

    // Kolom yang bisa diisi mass-assignment
    protected $fillable = [
        'username',
        'password',
    ];

    // Kolom yang disembunyikan saat serialisasi
    protected $hidden = [
        'password',
    ];
}
