<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HariAktif extends Model
{
    protected $table    = 'hari_aktif';
    protected $fillable = ['nama_hari', 'urutan', 'is_aktif'];
    protected $casts    = ['is_aktif' => 'boolean'];

    // Semua hari yang tersedia (urut)
    public static function semuaHari(): array
    {
        return ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'];
    }

    // Ambil hanya hari aktif, urut
    public static function hariAktif(): array
    {
        return static::where('is_aktif', true)
            ->orderBy('urutan')
            ->pluck('nama_hari')
            ->toArray();
    }
}