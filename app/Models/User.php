<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens; // <-- PASTIKAN ADA BARIS INI

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable; // <-- PASTIKAN ADA HasApiTokens DI SINI

    protected $fillable = [
        'name',
        'email',
        'password',
        'role', // Sesuai migrasi kolom role kamu kemarin
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];
}