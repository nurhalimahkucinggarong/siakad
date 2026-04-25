<?php

namespace App\Imports;

use App\Models\Siswa;
use App\Models\Kelas;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\SkipsEmptyRows;

class SiswaImport implements ToModel, WithHeadingRow, SkipsEmptyRows
{
    // Baris header nama kolom ada di baris ke-4
    public function headingRow(): int
    {
        return 4;
    }

    public function model(array $row): ?Siswa
    {
        if (empty($row['niss']) || empty($row['nama_lengkap'])) {
            return null;
        }

        // FIX: cari kelas_id dari di_kelas (nama kelas) yang diimport
        $namaKelas = trim($row['di_kelas'] ?? '');
        $kelasId   = null;
        if ($namaKelas) {
            $kelas   = Kelas::where('nama_kelas', $namaKelas)->first();
            $kelasId = $kelas?->id;
        }

        return new Siswa([
            'niss'                         => trim($row['niss']),
            'nisn'                         => trim($row['nisn'] ?? ''),
            'nama_lengkap'                 => trim($row['nama_lengkap']),
            'nama_panggilan'               => trim($row['nama_panggilan'] ?? ''),
            'jenis_kelamin'                => strtolower(trim($row['jenis_kelamin'] ?? '')),
            'tempat_tanggal_lahir'         => trim($row['tempat_tanggal_lahir'] ?? ''),
            'agama'                        => trim($row['agama'] ?? ''),
            'kewarganegaraan'              => trim($row['kewarganegaraan'] ?? ''),
            'anak_ke'                      => trim($row['anak_ke'] ?? ''),
            'jumlah_saudara_kandung'       => trim($row['jumlah_saudara_kandung'] ?? '0'),
            'jumlah_saudara_tiri'          => trim($row['jumlah_saudara_tiri'] ?? '0'),
            'jumlah_saudara_angkat'        => trim($row['jumlah_saudara_angkat'] ?? '0'),
            'yatim_piatu'                  => trim($row['yatim_piatu'] ?? 'tidak'),
            'bahasa_sehari_hari'           => trim($row['bahasa_sehari_hari'] ?? ''),
            'alamat_lengkap'               => trim($row['alamat_lengkap'] ?? ''),
            'no_telp'                      => trim($row['no_telp'] ?? ''),
            'tinggal_dengan'               => trim($row['tinggal_dengan'] ?? ''),
            'jarak_ke_sekolah'             => trim($row['jarak_ke_sekolah'] ?? ''),
            'golongan_darah'               => trim($row['golongan_darah'] ?? ''),
            'penyakit_yang_pernah_diderita'=> trim($row['penyakit_yang_pernah_diderita'] ?? '-'),
            'kelainan_jasmani'             => trim($row['kelainan_jasmani'] ?? '-'),
            'tinggi_badan'                 => trim($row['tinggi_badan'] ?? ''),
            'berat_badan'                  => trim($row['berat_badan'] ?? ''),
            'tamatan_dari'                 => trim($row['tamatan_dari'] ?? ''),
            'tanggal_ijazah'               => !empty($row['tanggal_ijazah']) ? trim($row['tanggal_ijazah']) : null,
            'nomor_ijazah'                 => trim($row['nomor_ijazah'] ?? ''),
            'lama_belajar'                 => trim($row['lama_belajar'] ?? ''),
            'dari_sekolah'                 => !empty($row['dari_sekolah']) ? trim($row['dari_sekolah']) : null,
            'alasan_pindah'                => !empty($row['alasan_pindah']) ? trim($row['alasan_pindah']) : null,
            // FIX: isi keduanya — di_kelas (string) dan kelas_id (foreign key)
            'di_kelas'                     => $namaKelas ?: null,
            'kelas_id'                     => $kelasId,
            'bidang_keahlian'              => trim($row['bidang_keahlian'] ?? ''),
            'program_keahlian'             => trim($row['program_keahlian'] ?? ''),
            'jurusan'                      => trim($row['jurusan'] ?? ''),
            'tanggal_masuk'                => trim($row['tanggal_masuk'] ?? ''),
            'bulan_masuk'                  => trim($row['bulan_masuk'] ?? ''),
            'tahun_masuk'                  => trim($row['tahun_masuk'] ?? ''),
            'ayah_nama'                    => !empty($row['ayah_nama']) ? trim($row['ayah_nama']) : null,
            'ayah_agama'                   => !empty($row['ayah_agama']) ? trim($row['ayah_agama']) : null,
            'ayah_kewarganegaraan'         => !empty($row['ayah_kewarganegaraan']) ? trim($row['ayah_kewarganegaraan']) : null,
            'ayah_pendidikan_terakhir'     => !empty($row['ayah_pendidikan_terakhir']) ? trim($row['ayah_pendidikan_terakhir']) : null,
            'ayah_pekerjaan'               => !empty($row['ayah_pekerjaan']) ? trim($row['ayah_pekerjaan']) : null,
            'ayah_pengeluaran_perbulan'    => !empty($row['ayah_pengeluaran_perbulan']) ? trim($row['ayah_pengeluaran_perbulan']) : null,
            'ayah_alamat'                  => !empty($row['ayah_alamat']) ? trim($row['ayah_alamat']) : null,
            'ayah_no_hp'                   => !empty($row['ayah_no_hp']) ? trim($row['ayah_no_hp']) : null,
            'ayah_status'                  => !empty($row['ayah_status']) ? trim($row['ayah_status']) : null,
        ]);
    }
}