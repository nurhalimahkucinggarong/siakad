<?php

namespace App\Exports;

use App\Models\Siswa;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class SiswaExport implements FromCollection, WithHeadings, WithMapping, WithStyles, WithColumnWidths, WithEvents
{
    public function collection()
    {
        return Siswa::all();
    }

    public function headings(): array
    {
        return [
            'niss',
            'nisn',
            'nama_lengkap',
            'nama_panggilan',
            'jenis_kelamin',
            'tempat_tanggal_lahir',
            'agama',
            'kewarganegaraan',
            'anak_ke',
            'jumlah_saudara_kandung',
            'jumlah_saudara_tiri',
            'jumlah_saudara_angkat',
            'yatim_piatu',
            'bahasa_sehari_hari',
            'alamat_lengkap',
            'no_telp',
            'tinggal_dengan',
            'jarak_ke_sekolah',
            'golongan_darah',
            'penyakit_yang_pernah_diderita',
            'kelainan_jasmani',
            'tinggi_badan',
            'berat_badan',
            'tamatan_dari',
            'tanggal_ijazah',
            'nomor_ijazah',
            'lama_belajar',
            'dari_sekolah',
            'alasan_pindah',
            'di_kelas',
            'bidang_keahlian',
            'program_keahlian',
            'jurusan',
            'tanggal_masuk',
            'bulan_masuk',
            'tahun_masuk',
            'ayah_nama',
            'ayah_agama',
            'ayah_kewarganegaraan',
            'ayah_pendidikan_terakhir',
            'ayah_pekerjaan',
            'ayah_pengeluaran_perbulan',
            'ayah_alamat',
            'ayah_no_hp',
            'ayah_status',
        ];
    }

    public function map($siswa): array
    {
        return [
            $siswa->niss,
            $siswa->nisn,
            $siswa->nama_lengkap,
            $siswa->nama_panggilan,
            $siswa->jenis_kelamin,
            $siswa->tempat_tanggal_lahir,
            $siswa->agama,
            $siswa->kewarganegaraan,
            $siswa->anak_ke,
            $siswa->jumlah_saudara_kandung,
            $siswa->jumlah_saudara_tiri,
            $siswa->jumlah_saudara_angkat,
            $siswa->yatim_piatu,
            $siswa->bahasa_sehari_hari,
            $siswa->alamat_lengkap,
            $siswa->no_telp,
            $siswa->tinggal_dengan,
            $siswa->jarak_ke_sekolah,
            $siswa->golongan_darah,
            $siswa->penyakit_yang_pernah_diderita,
            $siswa->kelainan_jasmani,
            $siswa->tinggi_badan,
            $siswa->berat_badan,
            $siswa->tamatan_dari,
            $siswa->tanggal_ijazah,
            $siswa->nomor_ijazah,
            $siswa->lama_belajar,
            $siswa->dari_sekolah,
            $siswa->alasan_pindah,
            $siswa->di_kelas,
            $siswa->bidang_keahlian,
            $siswa->program_keahlian,
            $siswa->jurusan,
            $siswa->tanggal_masuk,
            $siswa->bulan_masuk,
            $siswa->tahun_masuk,
            $siswa->ayah_nama,
            $siswa->ayah_agama,
            $siswa->ayah_kewarganegaraan,
            $siswa->ayah_pendidikan_terakhir,
            $siswa->ayah_pekerjaan,
            $siswa->ayah_pengeluaran_perbulan,
            $siswa->ayah_alamat,
            $siswa->ayah_no_hp,
            $siswa->ayah_status,
        ];
    }

    public function styles(Worksheet $sheet): array
    {
        return [];
    }

    public function columnWidths(): array
    {
        return [
            'A'  => 15, // niss
            'B'  => 15, // nisn
            'C'  => 30, // nama_lengkap
            'D'  => 20, // nama_panggilan
            'E'  => 15, // jenis_kelamin
            'F'  => 25, // tempat_tanggal_lahir
            'G'  => 15, // agama
            'H'  => 18, // kewarganegaraan
            'I'  => 10, // anak_ke
            'J'  => 22, // jumlah_saudara_kandung
            'K'  => 20, // jumlah_saudara_tiri
            'L'  => 22, // jumlah_saudara_angkat
            'M'  => 15, // yatim_piatu
            'N'  => 20, // bahasa_sehari_hari
            'O'  => 35, // alamat_lengkap
            'P'  => 15, // no_telp
            'Q'  => 18, // tinggal_dengan
            'R'  => 18, // jarak_ke_sekolah
            'S'  => 15, // golongan_darah
            'T'  => 30, // penyakit_yang_pernah_diderita
            'U'  => 20, // kelainan_jasmani
            'V'  => 13, // tinggi_badan
            'W'  => 13, // berat_badan
            'X'  => 25, // tamatan_dari
            'Y'  => 18, // tanggal_ijazah
            'Z'  => 18, // nomor_ijazah
            'AA' => 15, // lama_belajar
            'AB' => 20, // dari_sekolah
            'AC' => 20, // alasan_pindah
            'AD' => 12, // di_kelas
            'AE' => 20, // bidang_keahlian
            'AF' => 22, // program_keahlian
            'AG' => 15, // jurusan
            'AH' => 15, // tanggal_masuk
            'AI' => 13, // bulan_masuk
            'AJ' => 12, // tahun_masuk
            'AK' => 25, // ayah_nama
            'AL' => 15, // ayah_agama
            'AM' => 22, // ayah_kewarganegaraan
            'AN' => 25, // ayah_pendidikan_terakhir
            'AO' => 20, // ayah_pekerjaan
            'AP' => 25, // ayah_pengeluaran_perbulan
            'AQ' => 30, // ayah_alamat
            'AR' => 18, // ayah_no_hp
            'AS' => 15, // ayah_status
        ];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $sheet   = $event->sheet->getDelegate();
                $lastCol = 'AS';

                $sheet->insertNewRowBefore(1, 3);

                // Baris 1: Judul
                $sheet->mergeCells("A1:{$lastCol}1");
                $sheet->setCellValue('A1', 'FORM DATA SISWA');
                $sheet->getStyle('A1')->applyFromArray([
                    'font'      => ['bold' => true, 'size' => 14],
                    'alignment' => ['horizontal' => 'center', 'vertical' => 'center'],
                ]);

                // Baris 2: Kosong (sudah otomatis)

                // Baris 3: Subtitle
                $sheet->mergeCells("A3:{$lastCol}3");
                $sheet->setCellValue('A3', 'Data diisi sesuai kolom yang tersedia');
                $sheet->getStyle('A3')->applyFromArray([
                    'font'      => ['italic' => true, 'color' => ['rgb' => '888888']],
                    'alignment' => ['horizontal' => 'center'],
                ]);

                // Baris 4: Header kolom
                $sheet->getStyle("A4:{$lastCol}4")->applyFromArray([
                    'font'      => ['bold' => true],
                    'fill'      => ['fillType' => 'solid', 'startColor' => ['rgb' => 'D9E1F2']],
                    'alignment' => ['horizontal' => 'center'],
                ]);
            },
        ];
    }
}