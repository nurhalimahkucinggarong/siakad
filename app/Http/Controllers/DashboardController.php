<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use App\Models\JamPelajaran;
use App\Models\HariAktif;
use App\Traits\NotifikasiTrait;

class DashboardController extends Controller
{
    use NotifikasiTrait; // ✅ Trait untuk notifikasi

    public function index()
    {
        $user = Auth::user();

        // ── Waktu & semester ─────────────────────────────────────────────────
        Carbon::setLocale('id');
        $now      = Carbon::now();
        $tahun    = $now->year;
        $today    = $now->translatedFormat('l, d F Y');
        $semester = $now->month >= 7 ? 'ganjil' : 'genap';

        // ── Statistik Siswa ──────────────────────────────────────────────────
        try {
            $totalSiswa     = DB::table('siswa')->count();
            $totalLaki      = DB::table('siswa')->where('jenis_kelamin', 'laki-laki')->count();
            $totalPerempuan = DB::table('siswa')->where('jenis_kelamin', 'perempuan')->count();
            $siswasTerbaru  = \App\Models\Siswa::latest()->take(5)->get();
            $siswaPerKelas  = DB::table('siswa')
                ->select('di_kelas', DB::raw('count(*) as total'))
                ->groupBy('di_kelas')
                ->orderBy('di_kelas')
                ->get();
        } catch (\Throwable $e) {
            $totalSiswa = $totalLaki = $totalPerempuan = 0;
            $siswasTerbaru = $siswaPerKelas = collect();
        }

        // ── Kelas ────────────────────────────────────────────────────────────
        try {
            $kelas = DB::table('kelas')
                ->leftJoin('siswa', 'kelas.nama_kelas', '=', 'siswa.di_kelas')
                ->select('kelas.*', DB::raw('count(siswa.id) as siswas_count'))
                ->groupBy('kelas.id', 'kelas.nama_kelas', 'kelas.jurusan', 'kelas.tahun_ajaran')
                ->get();
            $totalKelas = $kelas->count();
        } catch (\Throwable $e) {
            $kelas      = collect();
            $totalKelas = 0;
        }

        // ── Pembelajaran ─────────────────────────────────────────────────────
        try {
            $totalPembelajaran = DB::table('pembelajaran')->count();
        } catch (\Throwable $e) {
            try {
                $totalPembelajaran = DB::table('mata_pelajaran')->count();
            } catch (\Throwable $e2) {
                $totalPembelajaran = 0;
            }
        }

        // ── Jadwal ───────────────────────────────────────────────────────────
        try {
            $totalSlotTerisi = DB::table('jadwal_kelas')->count();
        } catch (\Throwable $e) {
            try {
                $totalSlotTerisi = DB::table('jadwal')->count();
            } catch (\Throwable $e2) {
                $totalSlotTerisi = 0;
            }
        }
        $totalSlotMax = max($totalKelas * 36, 1);
        $pctJadwal    = min(100, round($totalSlotTerisi / $totalSlotMax * 100));

        // ── Jadwal hari ini ──────────────────────────────────────────────────
        $hariIni       = $now->translatedFormat('l');
        $jadwalHariIni = collect();
        try {
            $jadwalHariIni = \App\Models\JadwalKelas::with(['kelas', 'mataPelajaran', 'guru', 'jamPelajaran'])
                ->where('hari', $hariIni)
                ->get()
                ->groupBy('kelas_id');
        } catch (\Throwable $e) {
            try {
                $jadwalHariIni = \App\Models\Jadwal::with(['kelas', 'mataPelajaran', 'guru', 'jamPelajaran'])
                    ->where('hari', $hariIni)
                    ->get()
                    ->groupBy('kelas_id');
            } catch (\Throwable $e2) {
                $jadwalHariIni = collect();
            }
        }

        // ── Notifikasi (dari Trait) ──────────────────────────────────────────
        $notifikasi = $this->getNotifikasi();

        return view('dashboard', compact(
            'user',
            'tahun',
            'semester',
            'today',
            'totalSiswa',
            'totalLaki',
            'totalPerempuan',
            'totalKelas',
            'kelas',
            'totalPembelajaran',
            'totalSlotMax',
            'totalSlotTerisi',
            'pctJadwal',
            'siswasTerbaru',
            'siswaPerKelas',
            'jadwalHariIni',
            'notifikasi'
        ));
    }

    public function create() {}
    public function store(Request $request) {}
    public function show(string $id) {}
    public function edit(string $id) {}
    public function update(Request $request, string $id) {}
    public function destroy(string $id) {}
}