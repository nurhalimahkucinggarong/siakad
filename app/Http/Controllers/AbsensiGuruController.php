<?php

namespace App\Http\Controllers;

use App\Models\AbsensiGuru;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;

class AbsensiGuruController extends Controller
{
    // ─── Middleware ──────────────────────────────────────────────────────────

    // middleware ditangani di routes/web.php

    // ═════════════════════════════════════════════════════════════════════════
    // ABSENSI HARIAN
    // ═════════════════════════════════════════════════════════════════════════

    /**
     * Halaman input absensi guru (admin only untuk saat ini).
     */
    public function index(Request $request)
    {
        $tanggal = $request->tanggal ?? today()->toDateString();
        $isGuru  = false; // belum ada fitur login guru

        $gurus = \App\Models\Guru::with(['absensiHari' => function ($q) use ($tanggal) {
            $q->whereDate('tanggal', $tanggal);
        }])->orderBy('nama')->get();

        $stats = AbsensiGuru::statsTanggal($tanggal);

        return view('absensiguru', compact('gurus', 'tanggal', 'stats', 'isGuru'));
    }

    /**
     * Simpan / update absensi harian.
     */
    public function store(Request $request)
    {
        $request->validate([
            'tanggal'               => 'required|date',
            'absensi'               => 'required|array',
            'absensi.*.guru_id'    => 'required|exists:guru,id',
            'absensi.*.status'     => 'required|in:Hadir,Sakit,Izin,Alpha',
            'absensi.*.keterangan' => 'nullable|string|max:200',
        ]);

        $tanggal = $request->tanggal;

        DB::transaction(function () use ($request, $tanggal) {
            foreach ($request->absensi as $row) {
                AbsensiGuru::updateOrCreate(
                    ['guru_id' => $row['guru_id'], 'tanggal' => $tanggal],
                    [
                        'status'     => $row['status'],
                        'keterangan' => $row['keterangan'] ?? null,
                        'diisi_oleh' => 'admin',
                    ]
                );
            }
        });

        return redirect()->route('absensi.guru.index', ['tanggal' => $tanggal])
            ->with('success', 'Absensi berhasil disimpan!');
    }

    // ═════════════════════════════════════════════════════════════════════════
    // REKAP ABSENSI
    // ═════════════════════════════════════════════════════════════════════════

    /**
     * Halaman rekap bulanan + chart.
     */
    public function rekap(Request $request)
    {
        $bulan = (int) ($request->bulan ?? now()->month);
        $tahun = (int) ($request->tahun ?? now()->year);

        $rekap      = AbsensiGuru::rekapBulanan($bulan, $tahun);
        $chartData  = AbsensiGuru::chartHarian($bulan, $tahun);
        $daftarGuru = \App\Models\Guru::orderBy('nama')->get();

        // Rekap per guru per hari (untuk tabel detail)
        $guruFilter = $request->guru_id;
        $detailHarian = null;
        if ($guruFilter) {
            $detailHarian = AbsensiGuru::with('guru')
                ->bulan($bulan, $tahun)
                ->guru($guruFilter)
                ->orderBy('tanggal')
                ->get();
        }

        $namaBulan = Carbon::create($tahun, $bulan, 1)->translatedFormat('F Y');

        return view('absensiguru-rekap', compact(
            'rekap', 'chartData', 'bulan', 'tahun',
            'namaBulan', 'daftarGuru', 'guruFilter', 'detailHarian'
        ));
    }

    // ═════════════════════════════════════════════════════════════════════════
    // EXPORT
    // ═════════════════════════════════════════════════════════════════════════

    /**
     * Export rekap ke Excel.
     * Membutuhkan package: maatwebsite/excel
     */
    public function exportExcel(Request $request)
    {
        $bulan = $request->bulan ?? now()->month;
        $tahun = $request->tahun ?? now()->year;
        $nama  = 'Rekap_Absensi_Guru_' . Carbon::create($tahun, $bulan)->format('F_Y') . '.xlsx';

        return Excel::download(new \App\Exports\AbsensiGuruExport($bulan, $tahun), $nama);
    }

    /**
     * Export rekap ke PDF.
     * Membutuhkan package: barryvdh/laravel-dompdf
     */
    public function exportPdf(Request $request)
    {
        $bulan = $request->bulan ?? now()->month;
        $tahun = $request->tahun ?? now()->year;

        $rekap     = AbsensiGuru::rekapBulanan($bulan, $tahun);
        $namaBulan = Carbon::create($tahun, $bulan, 1)->translatedFormat('F Y');

        $pdf = Pdf::loadView('absensiguru-pdf', compact('rekap', 'namaBulan', 'bulan', 'tahun'))
            ->setPaper('a4', 'landscape');

        return $pdf->download('Rekap_Absensi_Guru_' . $namaBulan . '.pdf');
    }
}