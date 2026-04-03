<?php

namespace App\Exports;

use App\Models\Siswa;
use Barryvdh\DomPDF\Facade\Pdf;

class SiswaPdfExport
{
    // Ukuran kertas F4 dalam satuan point (215.9mm x 330.2mm)
    private array $f4 = [0, 0, 612.28, 935.43];

    public function download()
    {
        $siswas = Siswa::all();

        $pdf = Pdf::loadView('detailsiswa_cetakpdf', compact('siswas'))
            ->setPaper($this->f4, 'portrait')
            ->setOptions([
                'defaultFont'          => 'Times New Roman',
                'isHtml5ParserEnabled' => true,
                'isRemoteEnabled'      => true,
            ]);

        return $pdf->download('data-siswa-' . now()->format('Ymd-His') . '.pdf');
    }

    public function downloadSingle(Siswa $siswa)
    {
        $siswas = collect([$siswa]);

        $pdf = Pdf::loadView('detailsiswa_cetakpdf', compact('siswas'))
            ->setPaper($this->f4, 'portrait')
            ->setOptions([
                'defaultFont'          => 'Times New Roman',
                'isHtml5ParserEnabled' => true,
                'isRemoteEnabled'      => true,
            ]);

        return $pdf->download('siswa-' . $siswa->niss . '.pdf');
    }
}