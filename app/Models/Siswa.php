<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Siswa extends Model
{
    use HasFactory;

    protected $table = 'siswa';

    protected $fillable = [
        'niss', 'nisn', 'nama_lengkap', 'nama_panggilan', 'jenis_kelamin',
        'laki-laki', 'perempuan', 'tempat_tanggal_lahir', 'agama',
        'kewarganegaraan', 'anak_ke', 'jumlah_saudara', 'jumlah_saudara_kandung',
        'jumlah_saudara_tiri', 'jumlah_saudara_angkat', 'tidak', 'yatim',
        'piatu', 'yatim_piatu', 'bahasa_sehari_hari', 'alamat_lengkap',
        'no_telp', 'tinggal_dengan', 'orang_tua', 'saudara', 'asrama',
        'jarak_ke_sekolah', 'golongan_darah', 'penyakit_yang_pernah_diderita',
        'kelainan_jasmani', 'tinggi_badan', 'berat_badan', 'tamatan_dari',
        'tanggal_ijazah', 'nomor_ijazah', 'lama_belajar', 'dari_sekolah',
        'alasan_pindah', 'di_kelas', 'bidang_keahlian', 'program_keahlian',
        'jurusan', 'tanggal_masuk', 'bulan_masuk', 'tahun_masuk',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts()
    {
        return [
            'email_verified_at' => 'datetime',
            'password'          => 'hashed',
        ];
    }

    // Relasi raport (baru)
    public function kelas()
    {
        return $this->belongsToMany(Kelas::class, 'kelas_siswa')
                    ->withPivot('nomor_absen');
    }

    public function nilais()
    {
        return $this->hasMany(Nilai::class);
    }

    // Relasi absensi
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