<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Siswa extends Model
{
    use HasFactory;

    protected $table = 'siswa';

    protected $fillable = [
        'niss', 'nisn', 'nama_lengkap', 'nama_panggilan', 'jenis_kelamin',
        'tempat_tanggal_lahir', 'agama', 'kewarganegaraan', 'anak_ke',
        'jumlah_saudara_kandung', 'jumlah_saudara_tiri', 'jumlah_saudara_angkat',
        'yatim_piatu', 'bahasa_sehari_hari', 'alamat_lengkap', 'no_telp',
        'tinggal_dengan', 'jarak_ke_sekolah', 'golongan_darah',
        'penyakit_yang_pernah_diderita', 'kelainan_jasmani', 'tinggi_badan',
        'berat_badan', 'tamatan_dari', 'tanggal_ijazah', 'nomor_ijazah',
        'lama_belajar', 'dari_sekolah', 'alasan_pindah', 'kelas_id',
        'bidang_keahlian', 'program_keahlian', 'jurusan',
        'tanggal_masuk', 'bulan_masuk', 'tahun_masuk',
        'ayah_nama', 'ayah_agama', 'ayah_kewarganegaraan',
        'ayah_pendidikan_terakhir', 'ayah_pekerjaan', 'ayah_pengeluaran_perbulan',
        'ayah_alamat', 'ayah_no_hp', 'ayah_status',
        // Alumni fields
        'status', 'tahun_lulus', 'keterangan_lulus',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password'          => 'hashed',
            'tahun_lulus'       => 'integer',
        ];
    }

    // ── Scopes ──

    public function scopeAktif($query)
    {
        return $query->where('status', 'aktif');
    }

    public function scopeAlumni($query)
    {
        return $query->where('status', 'alumni');
    }

    // ── Relasi ──

    public function kelas()
    {
        return $this->belongsTo(Kelas::class, 'kelas_id');
    }

    public function waliMurid(): HasOne
    {
        return $this->hasOne(User::class, 'siswa_id')
                    ->where('role', 'wali_murid');
    }

    public function nilais()
    {
        return $this->hasMany(Nilai::class);
    }

    public function absensiSiswa()
    {
        return $this->hasMany(AbsensiSiswa::class);
    }

    public function absensiTanggal($tanggal)
    {
        return $this->absensiSiswa()->whereDate('tanggal', $tanggal)->first();
    }

    public function persentaseKehadiran($bulan = null, $tahun = null)
    {
        $query = $this->absensiSiswa();
        if ($bulan) $query->whereMonth('tanggal', $bulan);
        if ($tahun)  $query->whereYear('tanggal', $tahun);

        $total = $query->count();
        $hadir = (clone $query)->where('status', 'Hadir')->count();

        return $total > 0 ? round(($hadir / $total) * 100, 1) : 0;
    }
}