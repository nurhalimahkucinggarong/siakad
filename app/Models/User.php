<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasFactory, Notifiable, SoftDeletes, HasRoles;

    
    protected $fillable = [
        'name',
        'email',
        'username',
        'password',
        'role',
        'guru_id',
        'siswa_id',
        'foto',
        'is_active',
    ];

    
    protected $hidden = [
        'password',
        'remember_token',
    ];

    
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password'          => 'hashed',
        'is_active'         => 'boolean',
    ];

    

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
    public function isKepala_Sekolah(): bool
    {
        return $this->role === 'kepala_sekolah';
    }
    
    public function isSiswa(): bool
    {
        return $this->role === 'wali_kelas';
    }
    public function isWali_Murid(): bool
    {
        return $this->role === 'wali_murid';
    }
// Di dalam class User

    public function guru()
    {
        return $this->belongsTo(\App\Models\Guru::class, 'guru_id');
    }
    public function siswa()
{
    return $this->belongsTo(\App\Models\Siswa::class, 'siswa_id');
}

public function isWaliDari(int $siswaId): bool
{
    return $this->siswa_id === $siswaId;
}

    public function kelasWali()
    {
        return $this->hasOneThrough(
            \App\Models\Kelas::class,
            \App\Models\Guru::class,
            'id',          // FK di guru → users.guru_id
            'wali_kelas_id', // FK di kelas → guru.id
            'guru_id',     // kolom di users
            'id'           // kolom di guru
        );
    }
    /** Ambil URL foto profil */
    public function getFotoUrlAttribute(): string
    {
        return $this->foto
            ? asset('storage/foto_profil/' . $this->foto)
            : asset('images/default-avatar.png');
    }
}