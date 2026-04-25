<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\JadwalKelas;

class Kelas extends Model
{
    use HasFactory;

    protected $table = 'kelas';

    protected $fillable = [
        'nama_kelas', 'tingkat', 'jurusan',
        'wali_kelas_id', 'tahun_ajaran', 'semester',
    ];

    // Relasi siswa lewat kolom di_kelas (string)
    public function siswa()
{
    return $this->hasMany(Siswa::class, 'kelas_id');
}

    public function waliKelas()
    {
        return $this->belongsTo(Guru::class, 'wali_kelas_id');
    }

    // Relasi nilai
    public function nilais()
    {
        return $this->hasMany(Nilai::class);
    }

    // Relasi many-to-many ke mata pelajaran
    public function mataPelajaran()
{
    return $this->belongsToMany(
        \App\Models\MataPelajaran::class,
        'kelas_mata_pelajaran',
        'kelas_id',
        'mata_pelajaran_id'
    );
}
    public function jadwalKelas()
{
    return $this->hasMany(JadwalKelas::class, 'kelas_id');
}
}