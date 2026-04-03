<?php

namespace App\Traits;

use Carbon\Carbon;

trait NotifikasiTrait
{
    protected function getNotifikasi(): \Illuminate\Support\Collection
    {
        Carbon::setLocale('id');
        $now      = Carbon::now();
        $tahun    = $now->year;
        $semester = $now->month >= 7 ? 'ganjil' : 'genap';

        $notifikasi = collect();

        // 1. Siswa belum masuk kelas
        try {
            $siswaTanpaKelas = \App\Models\Siswa::whereDoesntHave('kelas')->count();
            if ($siswaTanpaKelas > 0) {
                $notifikasi->push([
                    'type'  => 'danger',
                    'menu'  => 'Siswa',
                    'icon'  => 'users',
                    'bg'    => '#fef2f2',
                    'color' => '#ef4444',
                    'title' => "{$siswaTanpaKelas} siswa belum masuk kelas",
                    'desc'  => 'Segera tempatkan ke kelas yang sesuai.',
                    'route' => route('siswa.index'),
                    'time'  => 'Perlu tindakan',
                    'ts'    => now()->subMinutes(1),
                ]);
            }
        } catch (\Throwable $e) {}

        // 2. Siswa baru 7 hari
        try {
            $siswaBaru = \App\Models\Siswa::where('created_at', '>=', now()->subDays(7))->count();
            if ($siswaBaru > 0) {
                $notifikasi->push([
                    'type'  => 'info',
                    'menu'  => 'Siswa',
                    'icon'  => 'users',
                    'bg'    => '#eff6ff',
                    'color' => '#3b82f6',
                    'title' => "{$siswaBaru} siswa baru terdaftar",
                    'desc'  => '7 hari terakhir.',
                    'route' => route('siswa.index'),
                    'time'  => '7 hari terakhir',
                    'ts'    => now()->subHours(2),
                ]);
            }
        } catch (\Throwable $e) {}

        // 3. Guru belum punya mapel
        try {
            $guruTanpaMapel = \App\Models\Guru::whereDoesntHave('mataPelajarans')->count();
            if ($guruTanpaMapel > 0) {
                $notifikasi->push([
                    'type'  => 'warning',
                    'menu'  => 'Guru',
                    'icon'  => 'calendar',
                    'bg'    => '#fffbeb',
                    'color' => '#f59e0b',
                    'title' => "{$guruTanpaMapel} guru belum punya mata pelajaran",
                    'desc'  => 'Assign mapel agar jadwal bisa dibuat.',
                    'route' => route('guru.index'),
                    'time'  => 'Perlu tindakan',
                    'ts'    => now()->subMinutes(10),
                ]);
            }
        } catch (\Throwable $e) {}

        // 4. Kelas tanpa jadwal semester ini
        try {
            $kelasTanpaJadwal = \App\Models\Kelas::whereDoesntHave('jadwalKelas', function ($q) use ($semester, $tahun) {
                $q->where('semester', $semester)->where('tahun_ajaran', $tahun);
            })->count();
            if ($kelasTanpaJadwal > 0) {
                $notifikasi->push([
                    'type'  => 'danger',
                    'menu'  => 'Jadwal Kelas',
                    'icon'  => 'grid',
                    'bg'    => '#fef2f2',
                    'color' => '#ef4444',
                    'title' => "{$kelasTanpaJadwal} kelas belum punya jadwal",
                    'desc'  => 'Semester ' . ucfirst($semester) . ' ' . $tahun,
                    'route' => route('jadwal-kelas.index'),
                    'time'  => 'Perlu tindakan',
                    'ts'    => now()->subMinutes(20),
                ]);
            }
        } catch (\Throwable $e) {}

        // 5. Absensi siswa belum diinput hari ini
        try {
            $absensiSiswa = \App\Models\AbsensiSiswa::whereDate('created_at', today())->count();
            if ($absensiSiswa === 0) {
                $notifikasi->push([
                    'type'  => 'danger',
                    'menu'  => 'Absensi Siswa',
                    'icon'  => 'clipboard',
                    'bg'    => '#fef2f2',
                    'color' => '#ef4444',
                    'title' => 'Absensi siswa belum diinput hari ini',
                    'desc'  => $now->translatedFormat('l, d F Y'),
                    'route' => route('absensi.siswa.index'),
                    'time'  => 'Hari ini',
                    'ts'    => now()->subMinutes(2),
                ]);
            }
        } catch (\Throwable $e) {}

        // 6. Absensi guru belum diinput hari ini
        try {
            $absensiGuru = \App\Models\AbsensiGuru::whereDate('created_at', today())->count();
            if ($absensiGuru === 0) {
                $notifikasi->push([
                    'type'  => 'danger',
                    'menu'  => 'Absensi Guru',
                    'icon'  => 'clipboard',
                    'bg'    => '#fef2f2',
                    'color' => '#ef4444',
                    'title' => 'Absensi guru belum diinput hari ini',
                    'desc'  => $now->translatedFormat('l, d F Y'),
                    'route' => route('absensi.guru.index'),
                    'time'  => 'Hari ini',
                    'ts'    => now()->subMinutes(3),
                ]);
            }
        } catch (\Throwable $e) {}

        // 7. Raport kelas belum diisi semester ini
        try {
            $kelasTanpaRaport = \App\Models\Kelas::whereDoesntHave('raport', function ($q) use ($semester, $tahun) {
                $q->where('semester', $semester)->where('tahun_ajaran', $tahun);
            })->count();
            if ($kelasTanpaRaport > 0) {
                $notifikasi->push([
                    'type'  => 'warning',
                    'menu'  => 'Raport',
                    'icon'  => 'book',
                    'bg'    => '#fffbeb',
                    'color' => '#f59e0b',
                    'title' => "{$kelasTanpaRaport} kelas belum punya raport",
                    'desc'  => 'Semester ' . ucfirst($semester) . ' ' . $tahun,
                    'route' => route('raport-wali-kelas.index'),
                    'time'  => 'Perlu tindakan',
                    'ts'    => now()->subMinutes(30),
                ]);
            }
        } catch (\Throwable $e) {}

        // 8. Mapel tanpa guru
        try {
            $mapelTanpaGuru = \App\Models\MataPelajaran::whereDoesntHave('gurus')->count();
            if ($mapelTanpaGuru > 0) {
                $notifikasi->push([
                    'type'  => 'info',
                    'menu'  => 'Mata Pelajaran',
                    'icon'  => 'book',
                    'bg'    => '#eff6ff',
                    'color' => '#3b82f6',
                    'title' => "{$mapelTanpaGuru} mata pelajaran belum punya guru",
                    'desc'  => 'Assign guru agar pembelajaran bisa berjalan.',
                    'route' => route('mapel.index'),
                    'time'  => 'Perlu tindakan',
                    'ts'    => now()->subHours(1),
                ]);
            }
        } catch (\Throwable $e) {}

        return $notifikasi->sortByDesc('ts')->values();
    }
}