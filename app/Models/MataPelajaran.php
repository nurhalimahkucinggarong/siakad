<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MataPelajaran extends Model
{
    protected $table = 'mata_pelajaran';

    protected $fillable = [
        'kode','nama_mapel', 'kelompok','urutan', 'kkm', 'jam_per_minggu', 'guru_id',
    ];

    public function guru()
    {
        return $this->belongsTo(Guru::class);
    }

    public function nilais()
    {
        return $this->hasMany(Nilai::class);
    }
}