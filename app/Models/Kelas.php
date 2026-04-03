<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kelas extends Model
{
    use HasFactory;

    protected $table = 'kelas';

    protected $fillable = [
        'nama_kelas', 'tingkat', 'jurusan',
        'wali_kelas_id', 'tahun_ajaran', 'semester',
    ];

    // Relasi siswa lewat kolom di_kelas (string)
    public function siswas()
    {
        return $this->hasMany(Siswa::class, 'di_kelas', 'nama_kelas');
    }

    // Relasi wali kelas
    public function waliKelas()
    {
        return $this->belongsTo(Guru::class, 'wali_kelas_id');
    }

    // Relasi jadwal
    public function jadwal()
    {
        return $this->hasMany(Jadwal::class);
    }

    // Relasi nilai
    public function nilais()
    {
        return $this->hasMany(Nilai::class);
    }

    // Relasi many-to-many ke mata pelajaran
    public function mataPelajarans()
    {
        return $this->belongsToMany(
            MataPelajaran::class,
            'kelas_mata_pelajaran',
            'kelas_id',
            'mata_pelajaran_id'
        );
    }
}