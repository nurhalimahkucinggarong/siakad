<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NilaiGuru extends Model
{
    protected $table = 'nilai_guru';

    protected $fillable = [
        'siswa_id',
        'kelas_id',
        'mapel_id',
        'guru_id',
        'semester',
        'tahun_ajaran',
        'nilai_pertemuan',
        'rata_pertemuan',
        'nilai_uts',
        'nilai_pas',
        'nilai_akhir',
    ];

    protected $casts = [
        'nilai_pertemuan' => 'array',
        'rata_pertemuan'  => 'decimal:2',
        'nilai_uts'       => 'decimal:2',
        'nilai_pas'       => 'decimal:2',
        'nilai_akhir'     => 'decimal:2',
    ];

    public function siswa()
    {
        return $this->belongsTo(Siswa::class);
    }

    public function kelas()
    {
        return $this->belongsTo(Kelas::class);
    }

    public function mataPelajaran()
    {
        return $this->belongsTo(MataPelajaran::class, 'mapel_id');
    }

    public function guru()
    {
        return $this->belongsTo(Guru::class);
    }

    /**
     * Hitung nilai akhir: Tugas 40% + UTS 30% + PAS 30%
     */
    public function hitungNilaiAkhir(): float
    {
        $rata = (float) ($this->rata_pertemuan ?? 0);
        $uts  = (float) ($this->nilai_uts ?? 0);
        $pas  = (float) ($this->nilai_pas ?? 0);

        return round($rata * 0.4 + $uts * 0.3 + $pas * 0.3, 2);
    }

    public function getPredikatAttribute(): string
    {
        $n = (float) ($this->nilai_akhir ?? 0);
        if ($n >= 90) return 'A';
        if ($n >= 80) return 'B';
        if ($n >= 70) return 'C';
        return 'D';
    }

    public function getKeteranganAttribute(): string
    {
        return ((float) ($this->nilai_akhir ?? 0)) >= 75 ? 'Tuntas' : 'Belum Tuntas';
    }
}