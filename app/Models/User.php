<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable, SoftDeletes;

    /*
    |--------------------------------------------------------------------------
    | MASS ASSIGNABLE
    |--------------------------------------------------------------------------
    */
    protected $fillable = [
        'name',
        'email',
        'username',
        'password',
        'role',
        'foto',
        'is_active',
    ];

    /*
    |--------------------------------------------------------------------------
    | HIDDEN ATTRIBUTES
    |--------------------------------------------------------------------------
    */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /*
    |--------------------------------------------------------------------------
    | CASTS
    |--------------------------------------------------------------------------
    */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password'          => 'hashed',
        'is_active'         => 'boolean',
    ];

    /*
    |--------------------------------------------------------------------------
    | HELPER METHODS
    |--------------------------------------------------------------------------
    */

    /** Cek apakah user adalah Admin */
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    /** Cek apakah user adalah Guru */
    public function isGuru(): bool
    {
        return $this->role === 'guru';
    }

    /** Cek apakah user adalah Siswa */
    public function isSiswa(): bool
    {
        return $this->role === 'siswa';
    }

    /** Ambil URL foto profil */
    public function getFotoUrlAttribute(): string
    {
        return $this->foto
            ? asset('storage/foto_profil/' . $this->foto)
            : asset('images/default-avatar.png');
    }
}