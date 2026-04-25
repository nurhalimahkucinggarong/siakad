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
        return Siswa::with('kelas')->get();
    }

    public function headings(): array
    {
        return [
            'niss', 'nisn', 'nama_lengkap', 'nama_panggilan', 'jenis_kelamin',
            'tempat_tanggal_lahir', 'agama', 'kewarganegaraan', 'anak_ke',
            'jumlah_saudara_kandung', 'jumlah_saudara_tiri', 'jumlah_saudara_angkat',
            'yatim_piatu', 'bahasa_sehari_hari', 'alamat_lengkap', 'no_telp',
            'tinggal_dengan', 'jarak_ke_sekolah', 'golongan_darah',
            'penyakit_yang_pernah_diderita', 'kelainan_jasmani', 'tinggi_badan',
            'berat_badan', 'tamatan_dari', 'tanggal_ijazah', 'nomor_ijazah',
            'lama_belajar', 'dari_sekolah', 'alasan_pindah',
            'di_kelas', // nama kelas (string) untuk kompatibilitas import
            'bidang_keahlian', 'program_keahlian', 'jurusan',
            'tanggal_masuk', 'bulan_masuk', 'tahun_masuk',
            'ayah_nama', 'ayah_agama', 'ayah_kewarganegaraan',
            'ayah_pendidikan_terakhir', 'ayah_pekerjaan', 'ayah_pengeluaran_perbulan',
            'ayah_alamat', 'ayah_no_hp', 'ayah_status',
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
            // FIX: ambil dari relasi, fallback ke kolom di_kelas
            $siswa->kelas->nama_kelas ?? $siswa->di_kelas,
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
            'A'  => 15, 'B'  => 15, 'C'  => 30, 'D'  => 20, 'E'  => 15,
            'F'  => 25, 'G'  => 15, 'H'  => 18, 'I'  => 10, 'J'  => 22,
            'K'  => 20, 'L'  => 22, 'M'  => 15, 'N'  => 20, 'O'  => 35,
            'P'  => 15, 'Q'  => 18, 'R'  => 18, 'S'  => 15, 'T'  => 30,
            'U'  => 20, 'V'  => 13, 'W'  => 13, 'X'  => 25, 'Y'  => 18,
            'Z'  => 18, 'AA' => 15, 'AB' => 20, 'AC' => 20, 'AD' => 12,
            'AE' => 20, 'AF' => 22, 'AG' => 15, 'AH' => 15, 'AI' => 13,
            'AJ' => 12, 'AK' => 25, 'AL' => 15, 'AM' => 22, 'AN' => 25,
            'AO' => 20, 'AP' => 25, 'AQ' => 30, 'AR' => 18, 'AS' => 15,
        ];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $sheet   = $event->sheet->getDelegate();
                $lastCol = 'AS';

                $sheet->insertNewRowBefore(1, 3);

                $sheet->mergeCells("A1:{$lastCol}1");
                $sheet->setCellValue('A1', 'FORM DATA SISWA');
                $sheet->getStyle('A1')->applyFromArray([
                    'font'      => ['bold' => true, 'size' => 14],
                    'alignment' => ['horizontal' => 'center', 'vertical' => 'center'],
                ]);

                $sheet->mergeCells("A3:{$lastCol}3");
                $sheet->setCellValue('A3', 'Data diisi sesuai kolom yang tersedia');
                $sheet->getStyle('A3')->applyFromArray([
                    'font'      => ['italic' => true, 'color' => ['rgb' => '888888']],
                    'alignment' => ['horizontal' => 'center'],
                ]);

                $sheet->getStyle("A4:{$lastCol}4")->applyFromArray([
                    'font'      => ['bold' => true],
                    'fill'      => ['fillType' => 'solid', 'startColor' => ['rgb' => 'D9E1F2']],
                    'alignment' => ['horizontal' => 'center'],
                ]);
            },
        ];
    }
}