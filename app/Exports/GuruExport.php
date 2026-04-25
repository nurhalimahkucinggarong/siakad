<?php

namespace App\Exports;

use App\Models\Guru;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class GuruExport implements FromCollection, WithHeadings, WithMapping, WithStyles
{
    public function collection()
    {
        return Guru::orderBy('nama')->get();
    }

    public function headings(): array
    {
        return [
            'No', 'Kode', 'Nama', 'NPYP', 'Jabatan',
            'Jenis Kelamin', 'Pendidikan', 'Tempat Lahir', 'Tanggal Lahir',
            'Tanggal Mulai Kerja', 'Email', 'No Telp', 'Alamat', 'Keterangan',
        ];
    }

    protected int $no = 1;

    public function map($guru): array
    {
        return [
            $this->no++,
            $guru->kode,
            $guru->nama,
            $guru->npyp,
            $guru->jabatan,
            $guru->jenis_kelamin,
            $guru->pendidikan,
            $guru->tempat_lahir,
            $guru->tanggal_lahir,
            $guru->tanggal_mulai_kerja,
            $guru->email,
            $guru->no_telp,
            $guru->alamat,
            $guru->keterangan,
        ];
    }

    public function styles(Worksheet $sheet): array
    {
        return [
            1 => ['font' => ['bold' => true]],
        ];
    }
}