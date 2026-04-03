<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class JadwalKelas extends Model
{
    protected $table = 'jadwal_kelas';

    protected $fillable = [
        'kelas_id',
        'pembelajaran_id',
        'guru_id',
        'mata_pelajaran_id',
        'jam_pelajaran_id',
        'hari',
        'ruangan',
        'semester',
        'tahun_ajaran',
        'is_aktif',
    ];

    protected $casts = [
        'is_aktif'     => 'boolean',
        'tahun_ajaran' => 'integer',
    ];

    // ── Relasi ──────────────────────────────────────────────────────

    public function kelas(): BelongsTo
    {
        return $this->belongsTo(Kelas::class, 'kelas_id');
    }

    public function pembelajaran(): BelongsTo
    {
        return $this->belongsTo(Pembelajaran::class, 'pembelajaran_id');
    }

    public function guru(): BelongsTo
    {
        // Tabel 'guru' (bukan 'gurus') — sesuai migration existing
        return $this->belongsTo(Guru::class, 'guru_id');
    }

    public function mataPelajaran(): BelongsTo
    {
        return $this->belongsTo(MataPelajaran::class, 'mata_pelajaran_id');
    }

    public function jamPelajaran(): BelongsTo
    {
        // Pakai JamPelajaran yang sudah ada dari migration jadwals
        return $this->belongsTo(JamPelajaran::class, 'jam_pelajaran_id');
    }

    // ── Scope helper ────────────────────────────────────────────────

    public function scopePeriode($query, $tahun, $semester)
    {
        return $query->where('tahun_ajaran', $tahun)->where('semester', $semester);
    }

    public function scopeAktif($query)
    {
        return $query->where('is_aktif', true);
    }
}