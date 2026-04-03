<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Carbon\Carbon;
use App\Traits\NotifikasiTrait;

class AktivitasController extends Controller
{
    use NotifikasiTrait;

    public function index()
    {
        Carbon::setLocale('id');
        $now      = Carbon::now();
        $tahun    = $now->year;
        $semester = $now->month >= 7 ? 'ganjil' : 'genap';

        $logs = collect();

        // 1. Siswa baru 30 hari terakhir
        try {
            $siswasBaru = \App\Models\Siswa::where('created_at', '>=', now()->subDays(30))
                ->latest()->get();
            foreach ($siswasBaru as $s) {
                $logs->push([
                    'menu'  => 'Siswa',
                    'icon'  => 'users',
                    'color' => '#6366f1',
                    'bg'    => '#eef2ff',
                    'title' => 'Siswa baru: ' . $s->nama_lengkap,
                    'desc'  => 'Kelas ' . ($s->di_kelas ?? '-'),
                    'time'  => $s->created_at->diffForHumans(),
                    'ts'    => $s->created_at,
                    'route' => route('siswa.show', $s->id),
                ]);
            }
        } catch (\Throwable $e) {}

        // 2. Jadwal kelas dibuat 30 hari terakhir
        try {
            $jadwals = \App\Models\JadwalKelas::with(['kelas', 'mataPelajaran'])
                ->where('created_at', '>=', now()->subDays(30))
                ->latest()->take(30)->get();
            foreach ($jadwals as $j) {
                $logs->push([
                    'menu'  => 'Jadwal Kelas',
                    'icon'  => 'calendar',
                    'color' => '#f59e0b',
                    'bg'    => '#fffbeb',
                    'title' => 'Jadwal ditambahkan: ' . ($j->mataPelajaran->nama ?? '-'),
                    'desc'  => 'Kelas ' . ($j->kelas->nama_kelas ?? '-') . ' — ' . $j->hari,
                    'time'  => $j->created_at->diffForHumans(),
                    'ts'    => $j->created_at,
                    'route' => route('jadwal-kelas.index'),
                ]);
            }
        } catch (\Throwable $e) {}

        // 3. Absensi siswa hari ini
        try {
            $absensiHariIni = \App\Models\AbsensiSiswa::whereDate('created_at', today())->count();
            if ($absensiHariIni > 0) {
                $logs->push([
                    'menu'  => 'Absensi Siswa',
                    'icon'  => 'clipboard',
                    'color' => '#10b981',
                    'bg'    => '#ecfdf5',
                    'title' => "{$absensiHariIni} absensi siswa diinput hari ini",
                    'desc'  => 'Total record masuk hari ini',
                    'time'  => 'Hari ini',
                    'ts'    => now(),
                    'route' => route('absensi.siswa.index'),
                ]);
            } else {
                $logs->push([
                    'menu'  => 'Absensi Siswa',
                    'icon'  => 'clipboard',
                    'color' => '#f59e0b',
                    'bg'    => '#fffbeb',
                    'title' => 'Absensi siswa belum diinput hari ini',
                    'desc'  => $now->translatedFormat('l, d F Y'),
                    'time'  => 'Hari ini',
                    'ts'    => now(),
                    'route' => route('absensi.siswa.index'),
                ]);
            }
        } catch (\Throwable $e) {}

        // 4. Absensi guru hari ini
        try {
            $absensiGuru = \App\Models\AbsensiGuru::whereDate('created_at', today())->count();
            if ($absensiGuru > 0) {
                $logs->push([
                    'menu'  => 'Absensi Guru',
                    'icon'  => 'clipboard',
                    'color' => '#10b981',
                    'bg'    => '#ecfdf5',
                    'title' => "{$absensiGuru} absensi guru diinput hari ini",
                    'desc'  => 'Total record masuk hari ini',
                    'time'  => 'Hari ini',
                    'ts'    => now()->subSeconds(1),
                    'route' => route('absensi.guru.index'),
                ]);
            } else {
                $logs->push([
                    'menu'  => 'Absensi Guru',
                    'icon'  => 'clipboard',
                    'color' => '#f59e0b',
                    'bg'    => '#fffbeb',
                    'title' => 'Absensi guru belum diinput hari ini',
                    'desc'  => $now->translatedFormat('l, d F Y'),
                    'time'  => 'Hari ini',
                    'ts'    => now()->subSeconds(1),
                    'route' => route('absensi.guru.index'),
                ]);
            }
        } catch (\Throwable $e) {}

        // 5. Kelas tanpa jadwal semester ini
        try {
            $kelasKosong = \App\Models\Kelas::whereDoesntHave('jadwalKelas', function ($q) use ($semester, $tahun) {
                $q->where('semester', $semester)->where('tahun_ajaran', $tahun);
            })->get();
            foreach ($kelasKosong as $k) {
                $logs->push([
                    'menu'  => 'Jadwal Kelas',
                    'icon'  => 'grid',
                    'color' => '#0ea5e9',
                    'bg'    => '#e0f2fe',
                    'title' => 'Kelas belum punya jadwal: ' . $k->nama_kelas,
                    'desc'  => 'Semester ' . ucfirst($semester) . ' ' . $tahun,
                    'time'  => 'Perlu tindakan',
                    'ts'    => now()->subMinute(),
                    'route' => route('jadwal-kelas.index'),
                ]);
            }
        } catch (\Throwable $e) {}

        // 6. Raport belum diisi
        try {
            $kelasRaportKosong = \App\Models\Kelas::whereDoesntHave('raport', function ($q) use ($semester, $tahun) {
                $q->where('semester', $semester)->where('tahun_ajaran', $tahun);
            })->get();
            foreach ($kelasRaportKosong as $k) {
                $logs->push([
                    'menu'  => 'Raport',
                    'icon'  => 'book',
                    'color' => '#ec4899',
                    'bg'    => '#fdf2f8',
                    'title' => 'Raport belum diisi: ' . $k->nama_kelas,
                    'desc'  => 'Semester ' . ucfirst($semester) . ' ' . $tahun,
                    'time'  => 'Perlu tindakan',
                    'ts'    => now()->subMinutes(2),
                    'route' => route('raport-wali-kelas.index'),
                ]);
            }
        } catch (\Throwable $e) {}

        // 7. Siswa belum masuk kelas
        try {
            $siswaTanpaKelas = \App\Models\Siswa::whereDoesntHave('kelas')->get();
            foreach ($siswaTanpaKelas as $s) {
                $logs->push([
                    'menu'  => 'Siswa',
                    'icon'  => 'users',
                    'color' => '#ef4444',
                    'bg'    => '#fef2f2',
                    'title' => 'Siswa belum masuk kelas: ' . $s->nama_lengkap,
                    'desc'  => 'Segera tempatkan ke kelas yang sesuai',
                    'time'  => 'Perlu tindakan',
                    'ts'    => now()->subMinutes(3),
                    'route' => route('siswa.index'),
                ]);
            }
        } catch (\Throwable $e) {}

        $logs = $logs->sortByDesc('ts')->values();

        // Notifikasi dari trait (untuk summary panel)
        $notifikasi = $this->getNotifikasi();

        // Hitung per menu untuk summary cards
        $summary = [
            'siswa'   => $logs->where('menu', 'Siswa')->count(),
            'jadwal'  => $logs->where('menu', 'Jadwal Kelas')->count(),
            'absensi' => $logs->whereIn('menu', ['Absensi Siswa', 'Absensi Guru'])->count(),
            'raport'  => $logs->where('menu', 'Raport')->count(),
            'total'   => $logs->count(),
        ];

        // Daftar menu unik untuk filter
        $menuList = $logs->pluck('menu')->unique()->sort()->values();

        return view('aktivitas', compact(
            'logs', 'tahun', 'semester', 'notifikasi', 'summary', 'menuList'
        ));
    }
}