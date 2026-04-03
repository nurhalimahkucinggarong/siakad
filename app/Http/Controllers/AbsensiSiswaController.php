<?php

namespace App\Http\Controllers;

use App\Models\AbsensiSiswa;
use App\Models\Pembelajaran;
use App\Models\Siswa;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class AbsensiSiswaController extends Controller
{
    /**
     * Pilih pembelajaran (kelas + mapel) dulu sebelum absen.
     */
    public function index(Request $request)
    {
        $pembelajaranList = Pembelajaran::with(['kelas', 'mataPelajaran', 'guru'])
            ->orderBy('kelas_id')
            ->get();

        return view('absensisiswa', compact('pembelajaranList'));
    }

    /**
     * Form absensi per pembelajaran (per pertemuan).
     */
    public function form(Request $request, $pembelajaran_id)
    {
        $pembelajaran = Pembelajaran::with(['kelas', 'mataPelajaran', 'guru'])
            ->findOrFail($pembelajaran_id);

        // Ambil siswa dari kelas pembelajaran ini
        $siswas = Siswa::where('di_kelas', $pembelajaran->kelas->nama_kelas)
            ->orderBy('nama_lengkap')
            ->get();

        // Hitung pertemuan berikutnya
        $pertemuanTerakhir = AbsensiSiswa::where('pembelajaran_id', $pembelajaran_id)
            ->max('pertemuan_ke') ?? 0;

        // Ambil semua pertemuan yang sudah ada
        $pertemuanList = AbsensiSiswa::where('pembelajaran_id', $pembelajaran_id)
            ->select('pertemuan_ke', 'tanggal')
            ->distinct()
            ->orderBy('pertemuan_ke')
            ->get()
            ->unique('pertemuan_ke');

        $pertemuanBaru = $pertemuanTerakhir + 1;
        $tanggal = $request->get('tanggal', today()->toDateString());
        $pertemuan = $request->get('pertemuan', $pertemuanBaru);

        // Ambil absensi yang sudah ada untuk pertemuan ini
        $absensiExisting = AbsensiSiswa::where('pembelajaran_id', $pembelajaran_id)
            ->where('pertemuan_ke', $pertemuan)
            ->get()
            ->keyBy('siswa_id');

        return view('absensisiswaform', compact(
            'pembelajaran', 'siswas', 'pertemuanList',
            'pertemuanBaru', 'pertemuan', 'tanggal', 'absensiExisting'
        ));
    }

    /**
     * Simpan absensi per pertemuan.
     */
    public function store(Request $request)
    {
        $request->validate([
            'pembelajaran_id' => 'required|exists:pembelajaran,id',
            'pertemuan_ke'    => 'required|integer|min:1',
            'tanggal'         => 'required|date',
            'absensi'         => 'required|array',
            'absensi.*.siswa_id' => 'required|exists:siswa,id',
            'absensi.*.status'   => 'required|in:Hadir,Sakit,Izin,Alpha,Dispensasi',
        ]);

        foreach ($request->absensi as $item) {
            AbsensiSiswa::updateOrCreate(
                [
                    'siswa_id'        => $item['siswa_id'],
                    'pembelajaran_id' => $request->pembelajaran_id,
                    'pertemuan_ke'    => $request->pertemuan_ke,
                ],
                [
                    'tanggal'     => $request->tanggal,
                    'status'      => $item['status'],
                    'keterangan'  => $item['keterangan'] ?? null,
                ]
            );
        }

        return redirect()
            ->route('absensi.siswa.form', $request->pembelajaran_id)
            ->with('success', "Absensi pertemuan ke-{$request->pertemuan_ke} berhasil disimpan.");
    }

    /**
     * Rekap absensi per pembelajaran — tampilan seperti kertas absensi.
     */
    public function rekap(Request $request)
    {
        $pembelajaran_id = $request->get('pembelajaran_id');

        $pembelajaranList = Pembelajaran::with(['kelas', 'mataPelajaran', 'guru'])
            ->orderBy('kelas_id')
            ->get();

        $pembelajaran = null;
        $siswas       = collect();
        $pertemuans   = collect();

        if ($pembelajaran_id) {
            $pembelajaran = Pembelajaran::with(['kelas', 'mataPelajaran', 'guru'])
                ->findOrFail($pembelajaran_id);

            $siswas = Siswa::where('di_kelas', $pembelajaran->kelas->nama_kelas)
                ->orderBy('nama_lengkap')
                ->get();

            $pertemuans = AbsensiSiswa::where('pembelajaran_id', $pembelajaran_id)
                ->select('pertemuan_ke', 'tanggal')
                ->distinct()
                ->orderBy('pertemuan_ke')
                ->get()
                ->unique('pertemuan_ke');

            // Attach absensi ke setiap siswa
            $allAbsensi = AbsensiSiswa::where('pembelajaran_id', $pembelajaran_id)
                ->get()
                ->groupBy('siswa_id');

            $siswas = $siswas->map(function ($siswa) use ($allAbsensi) {
                $siswa->absensiMapel = $allAbsensi[$siswa->id] ?? collect();
                return $siswa;
            });
        }

        return view('rekapabsensisiswa', compact(
            'pembelajaranList', 'pembelajaran', 'siswas', 'pertemuans', 'pembelajaran_id'
        ));
    }

    /**
     * Export CSV rekap.
     */
    public function exportCsv(Request $request)
    {
        $pembelajaran_id = $request->get('pembelajaran_id');
        $pembelajaran = Pembelajaran::with(['kelas', 'mataPelajaran'])->findOrFail($pembelajaran_id);

        $siswas = Siswa::where('di_kelas', $pembelajaran->kelas->nama_kelas)
            ->orderBy('nama_lengkap')->get();

        $pertemuans = AbsensiSiswa::where('pembelajaran_id', $pembelajaran_id)
            ->select('pertemuan_ke', 'tanggal')->distinct()->orderBy('pertemuan_ke')
            ->get()->unique('pertemuan_ke');

        $allAbsensi = AbsensiSiswa::where('pembelajaran_id', $pembelajaran_id)
            ->get()->groupBy('siswa_id');

        $filename = 'absensi_' . str_replace(' ', '_', $pembelajaran->mataPelajaran->nama) . '.csv';
        $headers  = ['Content-Type' => 'text/csv', 'Content-Disposition' => "attachment; filename=$filename"];

        $callback = function () use ($siswas, $pertemuans, $allAbsensi) {
            $file = fopen('php://output', 'w');
            $head = ['No', 'NIPD', 'NISN', 'Nama Siswa'];
            foreach ($pertemuans as $p) {
                $head[] = 'P-' . $p->pertemuan_ke;
            }
            $head = array_merge($head, ['Hadir', 'Sakit', 'Izin', 'Alpha', 'Dispensasi']);
            fputcsv($file, $head);

            foreach ($siswas as $i => $siswa) {
                $absensi = $allAbsensi[$siswa->id] ?? collect();
                $row = [$i + 1, $siswa->niss, $siswa->nisn, $siswa->nama_lengkap];
                foreach ($pertemuans as $p) {
                    $a = $absensi->firstWhere('pertemuan_ke', $p->pertemuan_ke);
                    $row[] = $a ? substr($a->status, 0, 1) : '-';
                }
                $row[] = $absensi->where('status', 'Hadir')->count();
                $row[] = $absensi->where('status', 'Sakit')->count();
                $row[] = $absensi->where('status', 'Izin')->count();
                $row[] = $absensi->where('status', 'Alpha')->count();
                $row[] = $absensi->where('status', 'Dispensasi')->count();
                fputcsv($file, $row);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
    

public function cetakNilai(Request $request)
{
    $pembelajaran_id = $request->pembelajaran_id;
    $pembelajaran    = \App\Models\Pembelajaran::with(['kelas', 'mataPelajaran', 'guru'])
                        ->findOrFail($pembelajaran_id);

    $pertemuans = \App\Models\AbsensiSiswa::where('pembelajaran_id', $pembelajaran_id)
                    ->select('pertemuan_ke', 'tanggal')
                    ->distinct()
                    ->orderBy('pertemuan_ke')
                    ->get();

    $siswas = $pembelajaran->kelas->siswas()
                ->with(['absensiSiswa' => fn($q) =>  // ← ganti absensiMapel → absensiSiswa
                    $q->where('pembelajaran_id', $pembelajaran_id)
                ])
                ->get();

    $pdf = Pdf::loadView('rekap_absensisiswa_pdf', compact(
            'pembelajaran', 'pertemuans', 'siswas'
        ))
        ->setPaper([0, 0, 612.28, 935.43], 'portrait')
        ->setOptions(['defaultFont' => 'serif', 'isHtml5ParserEnabled' => true]);

    return $pdf->download('daftar-nilai-' . $pembelajaran->kelas->nama_kelas . '.pdf');
}
}