<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable; // pakai ini
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable  // ← GANTI INI, bukan extends Model
{
    use HasFactory, Notifiable; // boleh tambah Notifiable juga

    protected $table = 'users';

    protected $fillable = [
        'name',
        'email',
        'password',
        'no_hp',
        'role',
        'photo_profile',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];
}
