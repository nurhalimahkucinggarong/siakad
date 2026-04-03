<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use App\Models\Guru;
use App\Models\Kelas;
use App\Models\Pembelajaran;
use App\Models\JadwalKelas;
use App\Models\JamPelajaran;
use App\Models\AbsensiSiswa;
use App\Models\AbsensiGuru;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RekapitulasiController extends Controller
{
    public function index(Request $request)
    {
        // ── Filter tahun & semester (dari toolbar blade) ─────────────
        $tahun    = (int) $request->get('tahun', date('Y'));
        $semester = $request->get('semester', $this->getSemester());

        // ── Stat dasar ───────────────────────────────────────────────
        $totalSiswa          = Siswa::count();
        $totalSiswaLaki      = Siswa::where('jenis_kelamin', 'laki-laki')->count();
        $totalSiswaPerempuan = Siswa::where('jenis_kelamin', 'perempuan')->count();
        $totalGuru           = Guru::count();

        // ── Pembelajaran ─────────────────────────────────────────────
        $totalPembelajaran = Pembelajaran::where('semester', $semester)
            ->where('tahun_ajaran', $tahun)
            ->count();

        // ── Jadwal Kelas ─────────────────────────────────────────────
        $totalJamAktif = JamPelajaran::where('is_istirahat', false)->count();
        $hariAktif     = 5;
        $kelasList     = Kelas::orderBy('nama_kelas')->get();

        $jadwalPerKelas = JadwalKelas::where('semester', $semester)
            ->where('tahun_ajaran', $tahun)
            ->where('is_aktif', true)
            ->get()
            ->groupBy('kelas_id')
            ->map(fn($items) => $items->count());

        $slotMax         = $hariAktif * $totalJamAktif;
        $totalSlotMax    = $kelasList->count() * $slotMax;
        $totalSlotTerisi = $jadwalPerKelas->sum();
        $pctJadwal       = $totalSlotMax > 0
            ? round($totalSlotTerisi / $totalSlotMax * 100) : 0;

        // ── Rekap per kelas ──────────────────────────────────────────
        $rekapPerKelas = $kelasList->map(function ($k) use (
            $jadwalPerKelas, $slotMax, $semester, $tahun
        ) {
            $terisi     = $jadwalPerKelas[$k->id] ?? 0;
            $mapel      = Pembelajaran::where('kelas_id', $k->id)
                ->where('semester', $semester)
                ->where('tahun_ajaran', $tahun)
                ->count();
            $siswaCount = $k->siswas()->count();

            return [
                'kelas'       => $k,
                'siswa'       => $siswaCount,
                'mapel'       => $mapel,
                'slot_terisi' => $terisi,
                'slot_max'    => $slotMax,
                'pct'         => $slotMax > 0 ? round($terisi / $slotMax * 100) : 0,
            ];
        });

        // ── Kehadiran Siswa ──────────────────────────────────────────
        $totalHadir   = AbsensiSiswa::where('status', 'hadir')->count();
        $totalSakit   = AbsensiSiswa::where('status', 'sakit')->count();
        $totalIzin    = AbsensiSiswa::where('status', 'izin')->count();
        $totalAlpha   = AbsensiSiswa::where('status', 'alpha')->count();
        $totalAbsensi = $totalHadir + $totalSakit + $totalIzin + $totalAlpha;

        $kehadiranSiswa = $totalAbsensi > 0
            ? round($totalHadir / $totalAbsensi * 100) : 0;

        // ── Kehadiran Guru ───────────────────────────────────────────
        $totalHadirGuru   = AbsensiGuru::where('status', 'hadir')->count();
        $totalAbsensiGuru = AbsensiGuru::count();
        $kehadiranGuru    = $totalAbsensiGuru > 0
            ? round($totalHadirGuru / $totalAbsensiGuru * 100) : 0;

        $rataKehadiran = round(($kehadiranSiswa + $kehadiranGuru) / 2);

        // ── Nilai Raport ─────────────────────────────────────────────
        $rataNilai      = 0;
        $lulusKkm       = 0;
        $tidakLulusKkm  = 0;
        $persenLulusKkm = 0;
        $totalMapel     = $totalPembelajaran;

        
        $topMapel = collect();
        try {
            $topMapel = DB::table('raports')
                ->join('pembelajarans', 'raports.pembelajaran_id', '=', 'pembelajarans.id')
                ->join('mata_pelajarans', 'pembelajarans.mata_pelajaran_id', '=', 'mata_pelajarans.id')
                ->where('pembelajarans.semester', $semester)
                ->where('pembelajarans.tahun_ajaran', $tahun)
                ->select(
                    'mata_pelajarans.nama_mapel',
                    DB::raw('ROUND(AVG(raports.nilai), 1) as rata_nilai')
                )
                ->groupBy('mata_pelajarans.id', 'mata_pelajarans.nama_mapel')
                ->orderByDesc('rata_nilai')
                ->limit(5)
                ->get()
                ->map(fn($row) => [
                    'nama_mapel' => $row->nama_mapel,
                    'rata_nilai' => (float) $row->rata_nilai,
                ]);
        } catch (\Exception $e) {
            // Tabel/kolom belum tersedia — card Top Mapel tampil kosong
            $topMapel = collect();
        }

        return view('rekapitulasi', compact(
            'tahun', 'semester',
            // Siswa & Guru
            'totalSiswa', 'totalSiswaLaki', 'totalSiswaPerempuan',
            'totalGuru',
            // Pembelajaran
            'totalPembelajaran',
            // Jadwal
            'totalSlotTerisi', 'totalSlotMax', 'pctJadwal',
            'jadwalPerKelas', 'slotMax',
            // Rekap tabel
            'kelasList', 'rekapPerKelas',
            // Kehadiran
            'rataKehadiran', 'kehadiranSiswa', 'kehadiranGuru',
            'totalHadir', 'totalSakit', 'totalIzin', 'totalAlpha',
            // Nilai
            'rataNilai', 'persenLulusKkm', 'lulusKkm', 'tidakLulusKkm', 'totalMapel',
            // Top 5 Mapel (card baru)
            'topMapel'
        ));
    }

    private function getSemester(): string
    {
        $bulan = (int) date('m');
        return ($bulan >= 7 && $bulan <= 12) ? 'ganjil' : 'genap';
    }
}