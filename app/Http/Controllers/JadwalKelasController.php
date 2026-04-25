<?php

namespace App\Http\Controllers;

use App\Models\JadwalKelas;
use App\Models\Kelas;
use App\Models\Pembelajaran;
use App\Models\JamPelajaran;
use App\Models\HariAktif;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\JadwalKelasExport;
use Barryvdh\DomPDF\Facade\Pdf;

class JadwalKelasController extends Controller
{
    // ─── INDEX ───────────────────────────────────────────────────────
    public function index(Request $request)
    {
        $tahun    = $request->get('tahun',    date('Y'));
        $semester = $request->get('semester', 'ganjil');

        $hariList        = HariAktif::hariAktif();          // ← dinamis dari DB
        $kelasList       = Kelas::orderBy('nama_kelas')->get();
        $jamPelajarans   = JamPelajaran::where('is_istirahat', false)->orderBy('ke')->get();
        $jamHariSettings = session('jam_hari_settings', []);

        $jadwalRaw = JadwalKelas::with(['guru', 'mataPelajaran', 'kelas', 'jamPelajaran'])
            ->where('semester',     $semester)
            ->where('tahun_ajaran', $tahun)
            ->where('is_aktif',     true)
            ->get();

        $grid = [];
        foreach ($kelasList as $kelas) {
            foreach ($hariList as $hari) {
                foreach ($jamPelajarans as $jam) {
                    $grid[$kelas->id][$hari][$jam->id] = null;
                }
            }
        }
        foreach ($jadwalRaw as $j) {
            $grid[$j->kelas_id][$j->hari][$j->jam_pelajaran_id] = $j;
        }

        $pembelajaranPerKelas = Pembelajaran::with(['guru', 'mataPelajaran', 'kelas'])
            ->where('semester',     $semester)
            ->where('tahun_ajaran', $tahun)
            ->get()
            ->groupBy('kelas_id');

        return view('jadwal_kelas', compact(
            'tahun', 'semester', 'kelasList', 'jamPelajarans',
            'hariList', 'grid', 'jadwalRaw', 'pembelajaranPerKelas',
            'jamHariSettings'
        ));
    }

    // ─── GENERATE otomatis ────────────────────────────────────────────
    public function generate(Request $request)
    {
        $request->validate([
            'tahun'    => 'required|integer',
            'semester' => 'required|in:ganjil,genap',
        ]);

        $tahun    = $request->tahun;
        $semester = $request->semester;
        $hariList = HariAktif::hariAktif();   // ← dinamis

        $semuaPembelajaran = Pembelajaran::with(['guru', 'mataPelajaran'])
            ->where('semester',     $semester)
            ->where('tahun_ajaran', $tahun)
            ->get();

        $jamPelajarans   = JamPelajaran::where('is_istirahat', false)->orderBy('ke')->get();
        $jamHariSettings = session('jam_hari_settings', []);

        if ($semuaPembelajaran->isEmpty()) {
            return back()->with('error', 'Belum ada data pembelajaran untuk periode ini.');
        }
        if ($jamPelajarans->isEmpty()) {
            return back()->with('error', 'Belum ada jam pelajaran aktif. Tambahkan dulu di master jam.');
        }
        if (empty($hariList)) {
            return back()->with('error', 'Belum ada hari aktif. Aktifkan minimal satu hari di Pengaturan Jam.');
        }

        DB::beginTransaction();
        try {
            JadwalKelas::where('semester', $semester)->where('tahun_ajaran', $tahun)->delete();

            $guruSlot  = [];
            $kelasSlot = [];
            $assigned  = 0;
            $skipped   = 0;

            foreach ($semuaPembelajaran as $p) {
                $berhasil = false;

                foreach ($hariList as $hari) {
                    foreach ($jamPelajarans as $jam) {
                        $isAktif = $jamHariSettings[$hari][$jam->id] ?? true;
                        if (!$isAktif) continue;

                        $slotKey   = "{$hari}_{$jam->id}";
                        $guruBusy  = in_array($slotKey, $guruSlot[$p->guru_id]   ?? []);
                        $kelasBusy = in_array($slotKey, $kelasSlot[$p->kelas_id] ?? []);

                        if (!$guruBusy && !$kelasBusy) {
                            JadwalKelas::create([
                                'kelas_id'          => $p->kelas_id,
                                'pembelajaran_id'   => $p->id,
                                'guru_id'           => $p->guru_id,
                                'mata_pelajaran_id' => $p->mata_pelajaran_id,
                                'jam_pelajaran_id'  => $jam->id,
                                'hari'              => $hari,
                                'semester'          => $semester,
                                'tahun_ajaran'      => $tahun,
                                'is_aktif'          => true,
                            ]);

                            $guruSlot[$p->guru_id][]   = $slotKey;
                            $kelasSlot[$p->kelas_id][] = $slotKey;
                            $berhasil = true;
                            $assigned++;
                            break 2;
                        }
                    }
                }

                if (!$berhasil) $skipped++;
            }

            DB::commit();

            $msg = "Jadwal berhasil digenerate! {$assigned} slot terisi.";
            if ($skipped > 0) {
                $msg .= " {$skipped} pembelajaran tidak dapat ditempatkan (slot penuh) — assign manual.";
            }

            return back()->with('success', $msg);

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal generate: ' . $e->getMessage());
        }
    }

    // ─── STORE manual ─────────────────────────────────────────────────
    public function store(Request $request)
    {
        $hariValid = implode(',', HariAktif::semuaHari());   // semua pilihan valid

        $request->validate([
            'kelas_id'         => 'required|exists:kelas,id',
            'pembelajaran_id'  => 'required|exists:pembelajaran,id',
            'jam_pelajaran_id' => 'required|exists:jam_pelajarans,id',
            'hari'             => 'required|in:' . $hariValid,
            'semester'         => 'required|in:ganjil,genap',
            'tahun_ajaran'     => 'required|integer',
        ]);

        $p = Pembelajaran::findOrFail($request->pembelajaran_id);

        $konflikGuru = JadwalKelas::where('guru_id',         $p->guru_id)
            ->where('hari',             $request->hari)
            ->where('jam_pelajaran_id', $request->jam_pelajaran_id)
            ->where('semester',         $request->semester)
            ->where('tahun_ajaran',     $request->tahun_ajaran)
            ->where('kelas_id',         '!=', $request->kelas_id)
            ->exists();

        if ($konflikGuru) {
            return back()->with('error',
                'Guru ' . ($p->guru->nama ?? '') . ' sudah mengajar di kelas lain pada slot yang sama!');
        }

        JadwalKelas::updateOrCreate(
            [
                'kelas_id'         => $request->kelas_id,
                'hari'             => $request->hari,
                'jam_pelajaran_id' => $request->jam_pelajaran_id,
                'semester'         => $request->semester,
                'tahun_ajaran'     => $request->tahun_ajaran,
            ],
            [
                'pembelajaran_id'   => $request->pembelajaran_id,
                'guru_id'           => $p->guru_id,
                'mata_pelajaran_id' => $p->mata_pelajaran_id,
                'is_aktif'          => true,
            ]
        );

        return back()->with('success', 'Jadwal berhasil disimpan!');
    }

    // ─── DESTROY ──────────────────────────────────────────────────────
    public function destroy(JadwalKelas $jadwalKelas)
    {
        $jadwalKelas->delete();
        return back()->with('success', 'Slot jadwal dihapus.');
    }

    // ─── RESET periode ────────────────────────────────────────────────
    public function reset(Request $request)
    {
        $request->validate([
            'tahun'    => 'required|integer',
            'semester' => 'required|in:ganjil,genap',
        ]);

        JadwalKelas::where('semester', $request->semester)
            ->where('tahun_ajaran', $request->tahun)
            ->delete();

        return back()->with('success', 'Semua jadwal kelas periode ini telah direset.');
    }

    // ─── EXPORT EXCEL ─────────────────────────────────────────────────
    public function exportExcel(Request $request, $kelasId)
    {
        $tahun    = $request->get('tahun',    date('Y'));
        $semester = $request->get('semester', 'ganjil');
        $kelas    = Kelas::findOrFail($kelasId);

        return Excel::download(
            new JadwalKelasExport($kelasId, $semester, $tahun),
            "Jadwal_{$kelas->nama_kelas}_{$semester}_{$tahun}.xlsx"
        );
    }

    // ─── PENGATURAN JAM PER HARI ──────────────────────────────────────
    public function pengaturanJam()
    {
        $semuaHari     = HariAktif::orderBy('urutan')->get();   // ← semua hari dari DB
        $hariList      = $semuaHari->where('is_aktif', true)->pluck('nama_hari')->toArray();
        $jamPelajarans = JamPelajaran::where('is_istirahat', false)->orderBy('ke')->get();
        $settings      = session('jam_hari_settings', []);

        return view('pengaturan-jam', compact('semuaHari', 'hariList', 'jamPelajarans', 'settings'));
    }

    // ─── SIMPAN PENGATURAN HARI AKTIF ────────────────────────────────
    public function simpanHariAktif(Request $request)
    {
        $semuaHari = HariAktif::all();

        foreach ($semuaHari as $hari) {
            $hari->update([
                'is_aktif' => isset($request->hari_aktif[$hari->id]),
            ]);
        }

        return back()->with('success', 'Pengaturan hari aktif berhasil disimpan!');
    }

    // ─── SIMPAN PENGATURAN JAM KE SESSION ────────────────────────────
    public function simpanPengaturanJam(Request $request)
    {
        $hariList      = HariAktif::hariAktif();   // ← dinamis
        $jamPelajarans = JamPelajaran::where('is_istirahat', false)->orderBy('ke')->get();

        $settings = [];
        foreach ($hariList as $hari) {
            foreach ($jamPelajarans as $jam) {
                $settings[$hari][$jam->id] = isset($request->jam[$hari][$jam->id]);
            }
        }

        session(['jam_hari_settings' => $settings]);

        return back()->with('success', 'Pengaturan jam berhasil disimpan!');
    }

    // ─── UPDATE JAM PELAJARAN (AJAX) ──────────────────────────────────
    public function updateJam(Request $request, JamPelajaran $jamPelajaran)
    {
        $request->validate([
            'jam_mulai'   => 'required|date_format:H:i',
            'jam_selesai' => 'required|date_format:H:i|after:jam_mulai',
        ]);

        $jamPelajaran->update([
            'jam_mulai'   => $request->jam_mulai,
            'jam_selesai' => $request->jam_selesai,
        ]);

        return response()->json(['success' => true, 'message' => 'Jam berhasil diperbarui!']);
    }
    public function exportPdf(Kelas $kelas, Request $request)
{
    $tahun    = $request->tahun    ?? date('Y');
    $semester = $request->semester ?? 'ganjil';

    $jadwals = JadwalKelas::with(['mataPelajaran', 'guru', 'jamPelajaran'])
        ->where('kelas_id', $kelas->id)
        ->where('tahun_ajaran', $tahun)
        ->where('semester', $semester)
        ->get();

    $hariList      = HariAktif::hariAktif(); // ← pakai dinamis, konsisten dengan method lain

    $jamPelajarans = JamPelajaran::where('is_istirahat', false) // ← fix di sini
                        ->orderBy('ke')
                        ->get();

    $grid = [];
    foreach ($jadwals as $j) {
        $grid[$j->hari][$j->jam_pelajaran_id] = $j;
    }

    $pdf = Pdf::loadView('jadwal-exportpdf', compact(
        'kelas','tahun','semester','hariList','jamPelajarans','grid'
    ))->setPaper('a4', 'landscape');

    return $pdf->download("jadwal-{$kelas->nama_kelas}-{$semester}-{$tahun}.pdf");
}
}