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
        return Guru::all();
    }

    public function headings(): array
    {
        return ['No', 'Kode', 'Nama', 'NPYP', 'Email', 'Jabatan', 'Pelajaran', 'Alamat', 'No Telp', 'Jenis Kelamin'];
    }

    protected int $no = 1;

    public function map($guru): array
    {
        return [
            $this->no++,
            $guru->kode,
            $guru->nama,
            $guru->npyp,
            $guru->email,
            $guru->jabatan,
            $guru->pelajaran,
            $guru->alamat,
            $guru->no_telp,
            $guru->jenis_kelamin,
        ];
    }

    public function styles(Worksheet $sheet): array
    {
        return [
            1 => ['font' => ['bold' => true]],
        ];
    }
}