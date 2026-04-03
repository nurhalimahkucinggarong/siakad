<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\AbsensiGuru;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Guru extends Model
{
    use HasFactory;

    protected $table = 'guru';

    protected $fillable = [
    'kode', 'nama', 'password', 'npyp', 'email',
    'jabatan', 'alamat', 'no_telp', 'jenis_kelamin',
];

    protected $hidden = ['password'];

    // Relasi jadwal (sudah ada)
    public function jadwals()
    {
        return $this->hasMany(Jadwal::class);
    }

    public function jadwalAktif()
    {
        return $this->hasMany(Jadwal::class)->where('is_aktif', true);
    }

    // Accessor inisial (sudah ada)
    public function getInisialAttribute(): string
    {
        $parts = explode(' ', $this->nama);
        return strtoupper(substr($parts[0], 0, 1) . (isset($parts[1]) ? substr($parts[1], 0, 1) : ''));
    }

    // Relasi raport (baru)

    public function mataPelajarans()
    {
        return $this->belongsToMany(MataPelajaran::class, 'guru_mata_pelajaran', 'guru_id', 'mata_pelajaran_id');
    }
    public function kelasWali()
    {
        return $this->hasMany(Kelas::class, 'wali_kelas_id');
    }
    // Relasi absensi
    public function absensiGuru()
    {
        return $this->hasMany(AbsensiGuru::class);
    }
 
    public function absensiTanggal($tanggal)
    {
        return $this->absensiGuru()->whereDate('tanggal', $tanggal)->first();
    }
 
    public function persentaseKehadiran($bulan = null, $tahun = null)
    {
        $query = $this->absensiGuru();
        if ($bulan) $query->whereMonth('tanggal', $bulan);
        if ($tahun)  $query->whereYear('tanggal', $tahun);
 
        $total = $query->count();
        $hadir = (clone $query)->where('status', 'Hadir')->count();
 
        return $total > 0 ? round(($hadir / $total) * 100, 1) : 0;
    }
    public function absensi(): HasMany
    {
    return $this->hasMany(AbsensiGuru::class, 'guru_id');
    }
    public function absensiHari(): HasMany
    {
        return $this->hasMany(AbsensiGuru::class, 'guru_id');
    }
}