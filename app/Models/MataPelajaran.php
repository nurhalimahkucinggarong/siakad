<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MataPelajaran extends Model
{
    protected $table = 'mata_pelajarans';

    protected $fillable = [
        'kode', 'nama', 'kelompok', 'kkm', 'jam_per_minggu', 'guru_id',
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