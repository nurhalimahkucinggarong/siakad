<?php

namespace App\Exports;

use App\Models\AbsensiGuru;
use App\Models\Guru;
use Carbon\Carbon;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use Illuminate\Support\Collection;

class AbsensiGuruExport implements FromCollection, WithHeadings, WithTitle, WithStyles, ShouldAutoSize
{
    public function __construct(
        private int $bulan,
        private int $tahun
    ) {}

    public function collection(): Collection
    {
        $rekap = AbsensiGuru::rekapBulanan($this->bulan, $this->tahun);
        $no = 1;

        return collect($rekap)->map(function ($item) use (&$no) {
            $pct = $item['total'] > 0
                ? round(($item['Hadir'] / $item['total']) * 100, 1)
                : 0;

            return [
                'No'         => $no++,
                'Nama Guru'  => $item['guru']->nama ?? '-',
                'Mata Pelajaran' => $item['guru']->pelajaran ?? '-',
                'Hadir'      => $item['Hadir'],
                'Sakit'      => $item['Sakit'],
                'Izin'       => $item['Izin'],
                'Alpha'      => $item['Alpha'],
                'Total Hari' => $item['total'],
                '% Kehadiran'=> $pct . '%',
            ];
        });
    }

    public function headings(): array
    {
        return [
            'No',
            'Nama Guru',
            'Mata Pelajaran',
            'Hadir',
            'Sakit',
            'Izin',
            'Alpha',
            'Total Hari',
            '% Kehadiran',
        ];
    }

    public function title(): string
    {
        return 'Rekap ' . Carbon::create($this->tahun, $this->bulan)->translatedFormat('F Y');
    }

    public function styles(Worksheet $sheet): array
    {
        return [
            1 => [
                'font'      => ['bold' => true, 'color' => ['argb' => 'FFFFFFFF']],
                'fill'      => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['argb' => 'FF6366F1']],
                'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
            ],
        ];
    }
}