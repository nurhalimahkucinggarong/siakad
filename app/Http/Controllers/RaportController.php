<?php
// ============================================================
// FILE: app/Http/Controllers/RaportController.php
// ============================================================
namespace App\Http\Controllers;

use App\Models\Guru;
use App\Models\Kelas;
use App\Models\Nilai;
use App\Models\Siswa;
use App\Models\MataPelajaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;

class RaportController extends Controller
{
    // ── INDEX: Daftar kelas & mapel guru yg login ─────────────
    public function index(Request $request)
    {
        $tahun    = $request->get('tahun', date('Y'));
        $semester = $request->get('semester', 'ganjil');
        $guru     = Auth::user(); // pastikan guard guru aktif

        // Kelas yang diajar guru ini (via jadwal atau mata pelajaran)
        $kelasList = Kelas::where('tahun_ajaran', $tahun)
                  ->where('semester', $semester)
                  ->get();
                  
        // Mata pelajaran yang diampu guru ini
        $mapelList = MataPelajaran::where('guru_id', $guru->id)->get();

        return view('raport.index', compact('kelasList', 'mapelList', 'tahun', 'semester'));
    }

    // ── INPUT NILAI: Form input nilai per kelas per mapel ─────
    public function inputNilai(Request $request, $kelasId, $mapelId)
    {
        $tahun    = $request->get('tahun', date('Y'));
        $semester = $request->get('semester', 'ganjil');
        $guru     = Auth::user();

        $kelas = Kelas::with('siswas')->findOrFail($kelasId);
        $mapel = MataPelajaran::findOrFail($mapelId);

        // Pastikan guru yang login adalah pengampu mapel ini
        abort_if($mapel->guru_id !== $guru->id, 403, 'Anda tidak mengampu mata pelajaran ini.');

        // Ambil nilai yang sudah ada
        $nilaiExisting = Nilai::where('kelas_id', $kelasId)
            ->where('mata_pelajaran_id', $mapelId)
            ->where('tahun_ajaran', $tahun)
            ->where('semester', $semester)
            ->get()
            ->keyBy('siswa_id');

        return view('raport.input-nilai', compact(
            'kelas', 'mapel', 'nilaiExisting', 'tahun', 'semester'
        ));
    }

    // ── SIMPAN NILAI ──────────────────────────────────────────
    public function simpanNilai(Request $request, $kelasId, $mapelId)
    {
        $request->validate([
            'tahun'          => 'required|integer',
            'semester'       => 'required|in:ganjil,genap',
            'nilai'          => 'required|array',
            'nilai.*.tugas'  => 'nullable|numeric|min:0|max:100',
            'nilai.*.uh'     => 'nullable|numeric|min:0|max:100',
            'nilai.*.uts'    => 'nullable|numeric|min:0|max:100',
            'nilai.*.uas'    => 'nullable|numeric|min:0|max:100',
            'nilai.*.sikap'  => 'nullable|in:Sangat Baik,Baik,Cukup,Perlu Bimbingan',
            'nilai.*.deskripsi' => 'nullable|string|max:500',
        ]);

        $guru = Auth::user();
        $mapel = MataPelajaran::findOrFail($mapelId);
        abort_if($mapel->guru_id !== $guru->id, 403);

        foreach ($request->nilai as $siswaId => $data) {
            $tugas = $data['tugas'] ?? null;
            $uh    = $data['uh']    ?? null;
            $uts   = $data['uts']   ?? null;
            $uas   = $data['uas']   ?? null;

            // Hitung nilai akhir: Tugas 20%, UH 30%, UTS 20%, UAS 30%
            $nilaiAkhir = null;
            if (!is_null($tugas) || !is_null($uh) || !is_null($uts) || !is_null($uas)) {
                $nilaiAkhir = round(
                    (($tugas ?? 0) * 0.2) +
                    (($uh    ?? 0) * 0.3) +
                    (($uts   ?? 0) * 0.2) +
                    (($uas   ?? 0) * 0.3),
                    2
                );
            }

            Nilai::updateOrCreate(
                [
                    'siswa_id'         => $siswaId,
                    'mata_pelajaran_id'=> $mapelId,
                    'kelas_id'         => $kelasId,
                    'tahun_ajaran'     => $request->tahun,
                    'semester'         => $request->semester,
                ],
                [
                    'guru_id'     => $guru->id,
                    'nilai_tugas' => $tugas,
                    'nilai_uh'    => $uh,
                    'nilai_uts'   => $uts,
                    'nilai_uas'   => $uas,
                    'nilai_akhir' => $nilaiAkhir,
                    'sikap'       => $data['sikap']     ?? null,
                    'deskripsi'   => $data['deskripsi'] ?? null,
                ]
            );
        }

        return redirect()
            ->route('raport.input-nilai', [$kelasId, $mapelId, 'tahun' => $request->tahun, 'semester' => $request->semester])
            ->with('success', 'Nilai berhasil disimpan!');
    }

    // ── LIHAT RAPORT SISWA (blade) ────────────────────────────
    public function lihat(Request $request, $siswaId)
    {
        $tahun    = $request->get('tahun', date('Y'));
        $semester = $request->get('semester', 'ganjil');

        $siswa = Siswa::findOrFail($siswaId);

        // Kelas aktif siswa
        $kelas = Kelas::whereHas('siswas', fn($q) => $q->where('siswa_id', $siswaId))
                      ->where('tahun_ajaran', $tahun)
                      ->where('semester', $semester)
                      ->with('waliKelas')
                      ->first();

        // Nilai semua mapel
        $nilais = Nilai::with('mataPelajaran')
            ->where('siswa_id', $siswaId)
            ->where('tahun_ajaran', $tahun)
            ->where('semester', $semester)
            ->get()
            ->sortBy('mataPelajaran.nama');

        $rataRata = $nilais->avg('nilai_akhir');
        $tuntas   = $nilais->filter(fn($n) => $n->nilai_akhir >= ($n->mataPelajaran->kkm ?? 70))->count();
        $belum    = $nilais->count() - $tuntas;

        return view('raport.lihat', compact(
            'siswa', 'kelas', 'nilais', 'rataRata', 'tuntas', 'belum', 'tahun', 'semester'
        ));
    }

    // ── EXPORT PDF RAPORT ─────────────────────────────────────
    public function exportPdf(Request $request, $siswaId)
    {
        $tahun    = $request->get('tahun', date('Y'));
        $semester = $request->get('semester', 'ganjil');

        $siswa = Siswa::findOrFail($siswaId);

        $kelas = Kelas::whereHas('siswas', fn($q) => $q->where('siswa_id', $siswaId))
                      ->where('tahun_ajaran', $tahun)
                      ->where('semester', $semester)
                      ->with('waliKelas')
                      ->first();

        $nilais = Nilai::with('mataPelajaran')
            ->where('siswa_id', $siswaId)
            ->where('tahun_ajaran', $tahun)
            ->where('semester', $semester)
            ->get()
            ->sortBy('mataPelajaran.nama');

        $rataRata = $nilais->avg('nilai_akhir');

        $pdf = Pdf::loadView('raport.pdf', compact(
            'siswa', 'kelas', 'nilais', 'rataRata', 'tahun', 'semester'
        ))->setPaper('a4', 'portrait');

        $namaFile = 'Raport_' . str_replace(' ', '_', $siswa->nama_lengkap) . '_' . $semester . '_' . $tahun . '.pdf';

        return $pdf->download($namaFile);
    }

    // ── REKAP NILAI KELAS (untuk guru) ────────────────────────
    public function rekapKelas(Request $request, $kelasId, $mapelId)
    {
        $tahun    = $request->get('tahun', date('Y'));
        $semester = $request->get('semester', 'ganjil');

        $kelas = Kelas::with('siswas')->findOrFail($kelasId);
        $mapel = MataPelajaran::findOrFail($mapelId);

        $nilais = Nilai::with('siswa')
            ->where('kelas_id', $kelasId)
            ->where('mata_pelajaran_id', $mapelId)
            ->where('tahun_ajaran', $tahun)
            ->where('semester', $semester)
            ->get()
            ->sortBy('siswa.nama_lengkap');

        return view('raport.rekap-kelas', compact('kelas', 'mapel', 'nilais', 'tahun', 'semester'));
    }
}