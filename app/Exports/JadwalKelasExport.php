<?php

namespace App\Exports;

use App\Models\JadwalKelas;
use App\Models\JamPelajaran;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;

class JadwalKelasExport implements FromArray, WithHeadings, WithTitle, WithStyles, WithColumnWidths
{
    protected int    $kelasId;
    protected string $semester;
    protected int    $tahun;

    private array $hariList = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat'];

    public function __construct(int $kelasId, string $semester, int $tahun)
    {
        $this->kelasId  = $kelasId;
        $this->semester = $semester;
        $this->tahun    = $tahun;
    }

    public function headings(): array
    {
        return array_merge(['JP / Jam'], $this->hariList);
    }

    public function array(): array
    {
        $jams = JamPelajaran::orderBy('ke')->get();

        $jadwal = JadwalKelas::with(['guru', 'mataPelajaran', 'jamPelajaran'])
            ->where('kelas_id',    $this->kelasId)
            ->where('semester',    $this->semester)
            ->where('tahun_ajaran', $this->tahun)
            ->get()
            ->groupBy(fn($j) => $j->jam_pelajaran_id . '_' . $j->hari);

        $rows = [];
        foreach ($jams as $jam) {
            $row = ["JP {$jam->ke}\n" . substr($jam->jam_mulai,0,5) . '–' . substr($jam->jam_selesai,0,5)];
            foreach ($this->hariList as $hari) {
                $key  = $jam->id . '_' . $hari;
                $slot = $jadwal->get($key)?->first();
                $row[] = $slot
                    ? ($slot->mataPelajaran->nama ?? '-') . "\n" . ($slot->guru->nama ?? '-')
                    : '';
            }
            $rows[] = $row;
        }

        return $rows;
    }

    public function title(): string
    {
        return "Jadwal";
    }

    public function columnWidths(): array
    {
        return ['A' => 16, 'B' => 22, 'C' => 22, 'D' => 22, 'E' => 22, 'F' => 22];
    }

    public function styles(Worksheet $sheet): array
    {
        $lastRow = $sheet->getHighestRow();

        // Header row
        $sheet->getStyle('A1:F1')->applyFromArray([
            'font'      => ['bold' => true, 'color' => ['rgb' => 'FFFFFF'], 'size' => 10],
            'fill'      => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '1e3a8a']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER, 'wrapText' => true],
        ]);

        // Data rows
        $sheet->getStyle("A2:F{$lastRow}")->applyFromArray([
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER, 'wrapText' => true],
            'borders'   => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => 'e2e8f0']]],
        ]);

        // Alternate row shading
        for ($r = 2; $r <= $lastRow; $r++) {
            if ($r % 2 === 0) {
                $sheet->getStyle("A{$r}:F{$r}")->getFill()
                    ->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('f8faff');
            }
        }

        // Row heights
        for ($r = 1; $r <= $lastRow; $r++) {
            $sheet->getRowDimension($r)->setRowHeight(42);
        }

        return [];
    }
}