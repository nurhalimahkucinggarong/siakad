<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use App\Models\Siswa;
use App\Models\Kelas;
use App\Models\Guru;
use App\Models\Pembelajaran;
use App\Models\JadwalKelas;
use App\Models\AbsensiSiswa;
use App\Models\AbsensiGuru;
use App\Models\Raport;
use App\Models\NilaiGuru;

class DashboardController extends Controller
{
    public function index()
    {
        $user     = Auth::user();
        $role     = $user->getRoleNames()->first();
        $tahun    = (int) now()->format('Y');
        $bulan    = (int) now()->format('m');
        $semester = $bulan >= 7 ? 'ganjil' : 'genap';
        $today    = Carbon::now()->isoFormat('dddd');
        $hariEn   = strtolower(Carbon::now()->englishDayOfWeek);

        $notifikasi = collect();

        // ══════════════════════════════════════════════════════════════
        // ── ADMIN ─────────────────────────────────────────────────────
        // ══════════════════════════════════════════════════════════════
        if ($role === 'admin') {

            // 1. Siswa tanpa kelas
            $siswaTanpaKelas = Siswa::whereNull('kelas_id')->orWhere('kelas_id', '')->count();
            if ($siswaTanpaKelas > 0) {
                $notifikasi->push([
                    'title' => 'Siswa Tanpa Kelas',
                    'desc'  => "{$siswaTanpaKelas} siswa belum memiliki kelas.",
                    'route' => route('siswa.index'),
                    'icon'  => 'users',
                    'bg'    => 'rgba(239,68,68,.10)',
                    'color' => '#ef4444',
                    'time'  => 'Segera',
                    'menu'  => 'Data Siswa',
                ]);
            }

            // 2. Siswa tanpa NISN
            $siswaTanpaNisn = Siswa::whereNull('nisn')->count();
            if ($siswaTanpaNisn > 0) {
                $notifikasi->push([
                    'title' => 'Siswa Tanpa NISN',
                    'desc'  => "{$siswaTanpaNisn} siswa belum memiliki NISN.",
                    'route' => route('siswa.index'),
                    'icon'  => 'users',
                    'bg'    => 'rgba(239,68,68,.10)',
                    'color' => '#ef4444',
                    'time'  => 'Perlu dilengkapi',
                    'menu'  => 'Data Siswa',
                ]);
            }

            // 3. Absensi guru belum lengkap hari ini
            $totalGuru         = Guru::count();
            $sudahAbsenHariIni = AbsensiGuru::whereDate('tanggal', today())->count();
            $belumAbsen        = $totalGuru - $sudahAbsenHariIni;
            if ($belumAbsen > 0) {
                $notifikasi->push([
                    'title' => 'Absensi Guru Belum Lengkap',
                    'desc'  => "{$belumAbsen} dari {$totalGuru} guru belum diabsen hari ini.",
                    'route' => route('absensi.guru.index'),
                    'icon'  => 'check',
                    'bg'    => 'rgba(245,158,11,.10)',
                    'color' => '#f59e0b',
                    'time'  => 'Hari ini',
                    'menu'  => 'Absensi Guru',
                ]);
            }

            // 4. Guru tidak pernah absen minggu ini
            $startOfWeek = Carbon::now()->startOfWeek();
            $guruTidakAbsenMingguIni = Guru::whereDoesntHave('absensi', function ($q) use ($startOfWeek) {
                $q->where('tanggal', '>=', $startOfWeek->toDateString());
            })->count();
            if ($guruTidakAbsenMingguIni > 0) {
                $notifikasi->push([
                    'title' => 'Guru Tidak Hadir Minggu Ini',
                    'desc'  => "{$guruTidakAbsenMingguIni} guru belum tercatat hadir sama sekali minggu ini.",
                    'route' => route('absensi.guru.rekap'),
                    'icon'  => 'bell',
                    'bg'    => 'rgba(239,68,68,.10)',
                    'color' => '#ef4444',
                    'time'  => 'Minggu ini',
                    'menu'  => 'Rekap Absensi Guru',
                ]);
            }

            // 5. Jadwal belum lengkap
            $totalKelasCheck = Kelas::count();
            $totalSlotAda    = JadwalKelas::count();
            $targetSlot      = $totalKelasCheck * 40;
            $kurangSlot      = $targetSlot - $totalSlotAda;
            if ($kurangSlot > 0) {
                $notifikasi->push([
                    'title' => 'Jadwal Belum Lengkap',
                    'desc'  => "Masih kurang {$kurangSlot} slot jadwal dari target {$targetSlot} slot.",
                    'route' => route('jadwal-kelas.index'),
                    'icon'  => 'calendar',
                    'bg'    => 'rgba(14,165,233,.10)',
                    'color' => '#0ea5e9',
                    'time'  => 'Perlu diisi',
                    'menu'  => 'Jadwal Kelas',
                ]);
            }

            // 6. Kelas tanpa wali kelas
            $kelasTanpaWali = Kelas::whereNull('wali_kelas_id')->count();
            if ($kelasTanpaWali > 0) {
                $notifikasi->push([
                    'title' => 'Kelas Tanpa Wali Kelas',
                    'desc'  => "{$kelasTanpaWali} kelas belum memiliki wali kelas.",
                    'route' => route('kelas.index'),
                    'icon'  => 'users',
                    'bg'    => 'rgba(245,158,11,.10)',
                    'color' => '#f59e0b',
                    'time'  => 'Perlu diisi',
                    'menu'  => 'Data Kelas',
                ]);
            }

            // 7. Kelas tanpa jadwal sama sekali
            $kelasTanpaJadwal = Kelas::whereDoesntHave('jadwalKelas')->count();
            if ($kelasTanpaJadwal > 0) {
                $notifikasi->push([
                    'title' => 'Kelas Tanpa Jadwal',
                    'desc'  => "{$kelasTanpaJadwal} kelas belum memiliki jadwal pelajaran.",
                    'route' => route('jadwal-kelas.index'),
                    'icon'  => 'calendar',
                    'bg'    => 'rgba(239,68,68,.10)',
                    'color' => '#ef4444',
                    'time'  => 'Segera',
                    'menu'  => 'Jadwal Kelas',
                ]);
            }

            // 8. Nilai belum diinput guru
            $pembelajaran_ids = Pembelajaran::where('tahun_ajaran', $tahun)
                ->where('semester', $semester)
                ->pluck('id');

            $pembelajaran_sudah_ada_nilai = DB::table('rapor_guru')
                ->whereIn('pembelajaran_id', $pembelajaran_ids)
                ->whereNotNull('nilai_pengetahuan')
                ->distinct()
                ->pluck('pembelajaran_id');

            $guruBelumInputNilai = $pembelajaran_ids->diff($pembelajaran_sudah_ada_nilai)->count();
            if ($guruBelumInputNilai > 0) {
                $notifikasi->push([
                    'title' => 'Nilai Belum Diinput',
                    'desc'  => "{$guruBelumInputNilai} pembelajaran belum ada nilai dari guru.",
                    'route' => route('raport.guru.index'),
                    'icon'  => 'book',
                    'bg'    => 'rgba(139,92,246,.10)',
                    'color' => '#8b5cf6',
                    'time'  => 'Semester ini',
                    'menu'  => 'Raport Guru',
                ]);
            }

            // 9. Absensi siswa hari ini belum ada
            $jadwalHariIniCount  = JadwalKelas::where('hari', $hariEn)->count();
            $absensiSiswaHariIni = AbsensiSiswa::whereDate('tanggal', today())->count();
            if ($jadwalHariIniCount > 0 && $absensiSiswaHariIni === 0) {
                $notifikasi->push([
                    'title' => 'Absensi Siswa Belum Diisi',
                    'desc'  => 'Belum ada absensi siswa yang diinput hari ini.',
                    'route' => route('absensi.siswa.index'),
                    'icon'  => 'check',
                    'bg'    => 'rgba(16,185,129,.10)',
                    'color' => '#10b981',
                    'time'  => 'Hari ini',
                    'menu'  => 'Absensi Siswa',
                ]);
            }

            // 10. Siswa alpha ≥ 5x semester ini
            $batasAlpha   = 5;
            $tanggalRange = $semester === 'ganjil'
                ? ["{$tahun}-07-01", "{$tahun}-12-31"]
                : ["{$tahun}-01-01", "{$tahun}-06-30"];

            $siswaAlphaBerlebih = AbsensiSiswa::selectRaw('siswa_id, COUNT(*) as total_alpha')
                ->where('status', 'alpha')
                ->whereBetween('tanggal', $tanggalRange)
                ->groupBy('siswa_id')
                ->having('total_alpha', '>=', $batasAlpha)
                ->count();

            if ($siswaAlphaBerlebih > 0) {
                $notifikasi->push([
                    'title' => 'Siswa Alpha Berlebih',
                    'desc'  => "{$siswaAlphaBerlebih} siswa sudah alpha ≥{$batasAlpha}x semester ini.",
                    'route' => route('absensi.siswa.rekap'),
                    'icon'  => 'bell',
                    'bg'    => 'rgba(239,68,68,.10)',
                    'color' => '#ef4444',
                    'time'  => 'Semester ini',
                    'menu'  => 'Rekap Absensi Siswa',
                ]);
            }

            // 11. Pembelajaran tanpa guru (guru_id null)
            $pembelajaranTanpaGuru = Pembelajaran::whereNull('guru_id')
                ->where('tahun_ajaran', $tahun)
                ->where('semester', $semester)
                ->count();
            if ($pembelajaranTanpaGuru > 0) {
                $notifikasi->push([
                    'title' => 'Pembelajaran Tanpa Guru',
                    'desc'  => "{$pembelajaranTanpaGuru} pembelajaran belum memiliki guru pengampu.",
                    'route' => route('pembelajaran.index'),
                    'icon'  => 'book',
                    'bg'    => 'rgba(245,158,11,.10)',
                    'color' => '#f59e0b',
                    'time'  => 'Semester ini',
                    'menu'  => 'Pembelajaran',
                ]);
            }

            // 12. Guru baru (terdaftar dalam 7 hari terakhir) belum punya pembelajaran
            $guruBaruTanpaPembelajaran = Guru::where('created_at', '>=', now()->subDays(7))
                ->whereDoesntHave('pembelajaran', function ($q) use ($tahun, $semester) {
                $q->where('tahun_ajaran', $tahun)->where('semester', $semester);
                })->count(); 
            if ($guruBaruTanpaPembelajaran > 0) {
                $notifikasi->push([
                    'title' => 'Guru Baru Belum Dapat Mapel',
                    'desc'  => "{$guruBaruTanpaPembelajaran} guru baru belum memiliki pembelajaran semester ini.",
                    'route' => route('pembelajaran.index'),
                    'icon'  => 'users',
                    'bg'    => 'rgba(14,165,233,.10)',
                    'color' => '#0ea5e9',
                    'time'  => '7 hari terakhir',
                    'menu'  => 'Pembelajaran',
                ]);
            }

            // 13. Kelas tanpa siswa
            $kelasTanpaSiswa = Kelas::whereDoesntHave('siswa')->count();
            if ($kelasTanpaSiswa > 0) {
                $notifikasi->push([
                    'title' => 'Kelas Kosong (Tanpa Siswa)',
                    'desc'  => "{$kelasTanpaSiswa} kelas tidak memiliki siswa sama sekali.",
                    'route' => route('kelas.index'),
                    'icon'  => 'users',
                    'bg'    => 'rgba(99,102,241,.10)',
                    'color' => '#6366f1',
                    'time'  => 'Perlu dicek',
                    'menu'  => 'Data Kelas',
                ]);
            }

            // 14. Raport belum digenerate (tidak ada data di rapor_wali_kelas)
            $totalSiswaAktif = Siswa::whereNotNull('kelas_id')->count();
            $totalRaportDibuat = DB::table('raport_wali')
                ->where('tahun_ajaran', $tahun)
                ->where('semester', $semester)
                ->distinct('siswa_id')
                ->count('siswa_id');
            $belumRaport = $totalSiswaAktif - $totalRaportDibuat;
            if ($belumRaport > 0) {
                $notifikasi->push([
                    'title' => 'Raport Belum Dibuat',
                    'desc'  => "{$belumRaport} siswa belum memiliki raport semester ini.",
                    'route' => route('raport-wali-kelas.index'),
                    'icon'  => 'book',
                    'bg'    => 'rgba(236,72,153,.10)',
                    'color' => '#ec4899',
                    'time'  => 'Semester ini',
                    'menu'  => 'Raport Wali Kelas',
                ]);
            }

            // 15. Absensi guru alpha kemarin
            $guruAlphaKemarin = AbsensiGuru::where('status', 'alpha')
                ->whereDate('tanggal', today()->subDay())
                ->count();
            if ($guruAlphaKemarin > 0) {
                $notifikasi->push([
                    'title' => 'Guru Alpha Kemarin',
                    'desc'  => "{$guruAlphaKemarin} guru tercatat tidak hadir (alpha) kemarin.",
                    'route' => route('absensi.guru.rekap'),
                    'icon'  => 'bell',
                    'bg'    => 'rgba(239,68,68,.10)',
                    'color' => '#ef4444',
                    'time'  => 'Kemarin',
                    'menu'  => 'Rekap Absensi Guru',
                ]);
            }
        }

        // ══════════════════════════════════════════════════════════════
        // ── GURU ──────────────────────────────────────────────────────
        // ══════════════════════════════════════════════════════════════
        elseif ($role === 'guru') {
            $guruData = Guru::where('email', $user->email)->first();

            if ($guruData) {

                // 1. Absensi diri sendiri hari ini belum diisi
                $sudahAbsenSendiri = AbsensiGuru::where('guru_id', $guruData->id)
                    ->whereDate('tanggal', today())
                    ->exists();
                if (!$sudahAbsenSendiri) {
                    $notifikasi->push([
                        'title' => 'Absensi Anda Belum Diisi',
                        'desc'  => 'Silakan isi absensi kehadiran Anda hari ini.',
                        'route' => route('absensi.guru.index'),
                        'icon'  => 'check',
                        'bg'    => 'rgba(245,158,11,.10)',
                        'color' => '#f59e0b',
                        'time'  => 'Hari ini',
                        'menu'  => 'Absensi Guru',
                    ]);
                }

                // 2. Alpha minggu ini
                $alphaGuruMingguIni = AbsensiGuru::where('guru_id', $guruData->id)
                    ->where('status', 'alpha')
                    ->where('tanggal', '>=', Carbon::now()->startOfWeek()->toDateString())
                    ->count();
                if ($alphaGuruMingguIni > 0) {
                    $notifikasi->push([
                        'title' => 'Anda Pernah Alpha Minggu Ini',
                        'desc'  => "Tercatat {$alphaGuruMingguIni}x alpha minggu ini. Hubungi admin jika keliru.",
                        'route' => route('absensi.guru.index'),
                        'icon'  => 'bell',
                        'bg'    => 'rgba(239,68,68,.10)',
                        'color' => '#ef4444',
                        'time'  => 'Minggu ini',
                        'menu'  => 'Absensi Guru',
                    ]);
                }

                $pembelajaranMilikGuru = Pembelajaran::with(['mataPelajaran', 'kelas'])
                    ->where('guru_id', $guruData->id)
                    ->where('tahun_ajaran', $tahun)
                    ->where('semester', $semester)
                    ->get();

                // 3. Nilai belum diinput per pembelajaran
                foreach ($pembelajaranMilikGuru as $p) {
                    $jumlahSiswaKelas = Siswa::where('kelas_id', $p->kelas_id)->count();
                    $jumlahSudahDiisi = DB::table('rapor_guru')
                        ->where('pembelajaran_id', $p->id)
                        ->whereNotNull('nilai_pengetahuan')
                        ->count();

                    if ($jumlahSiswaKelas > 0 && $jumlahSudahDiisi === 0) {
                        $namaMapel = $p->mataPelajaran->nama_mapel ?? 'Mapel';
                        $namaKelas = $p->kelas->nama_kelas ?? 'Kelas';
                        $notifikasi->push([
                            'title' => 'Nilai Belum Diinput',
                            'desc'  => "Nilai {$namaMapel} — {$namaKelas} belum diinput.",
                            'route' => route('raport.guru.input', $p->id),
                            'icon'  => 'book',
                            'bg'    => 'rgba(139,92,246,.10)',
                            'color' => '#8b5cf6',
                            'time'  => 'Semester ini',
                            'menu'  => 'Input Nilai',
                        ]);
                    }

                    // 4. Nilai sebagian (sudah input tapi belum semua siswa)
                    if ($jumlahSiswaKelas > 0 && $jumlahSudahDiisi > 0 && $jumlahSudahDiisi < $jumlahSiswaKelas) {
                        $kurangNilai   = $jumlahSiswaKelas - $jumlahSudahDiisi;
                        $namaMapel     = $p->mataPelajaran->nama_mapel ?? 'Mapel';
                        $namaKelas     = $p->kelas->nama_kelas ?? 'Kelas';
                        $notifikasi->push([
                            'title' => 'Nilai Belum Lengkap',
                            'desc'  => "{$namaMapel} — {$namaKelas}: masih {$kurangNilai} siswa belum dinilai.",
                            'route' => route('raport.guru.input', $p->id),
                            'icon'  => 'book',
                            'bg'    => 'rgba(245,158,11,.10)',
                            'color' => '#f59e0b',
                            'time'  => 'Semester ini',
                            'menu'  => 'Input Nilai',
                        ]);
                    }
                }

                // 5. Absensi siswa hari ini belum diisi (per jadwal)
                $jadwalGuruHariIniNotif = JadwalKelas::with(['kelas', 'mataPelajaran'])
                    ->where('guru_id', $guruData->id)
                    ->where('hari', $hariEn)
                    ->get();

                foreach ($jadwalGuruHariIniNotif as $j) {
                    $pId = Pembelajaran::where('guru_id', $guruData->id)
                        ->where('kelas_id', $j->kelas_id)
                        ->where('mata_pelajaran_id', $j->mata_pelajaran_id)
                        ->value('id');

                    if ($pId) {
                        $sudahAbsenSiswa = AbsensiSiswa::where('pembelajaran_id', $pId)
                            ->whereDate('tanggal', today())
                            ->exists();
                        if (!$sudahAbsenSiswa) {
                            $namaKelas = $j->kelas->nama_kelas ?? '-';
                            $namaMapel = $j->mataPelajaran->nama_mapel ?? '-';
                            $notifikasi->push([
                                'title' => 'Absensi Siswa Belum Diisi',
                                'desc'  => "Absensi {$namaMapel} — {$namaKelas} belum diisi hari ini.",
                                'route' => route('absensi.siswa.index'),
                                'icon'  => 'check',
                                'bg'    => 'rgba(16,185,129,.10)',
                                'color' => '#10b981',
                                'time'  => 'Hari ini',
                                'menu'  => 'Absensi Siswa',
                            ]);
                        }
                    }
                }

                // 6. Ada siswa alpha ≥ 3x di kelas yang diampu
                $kelasIds = $pembelajaranMilikGuru->pluck('kelas_id')->unique();
                $tanggalRange = $semester === 'ganjil'
                    ? ["{$tahun}-07-01", "{$tahun}-12-31"]
                    : ["{$tahun}-01-01", "{$tahun}-06-30"];

                $siswaAlphaKelas = AbsensiSiswa::selectRaw('siswa_id, COUNT(*) as total_alpha')
                    ->whereHas('siswa', fn($q) => $q->whereIn('kelas_id', $kelasIds))
                    ->where('status', 'alpha')
                    ->whereBetween('tanggal', $tanggalRange)
                    ->groupBy('siswa_id')
                    ->having('total_alpha', '>=', 3)
                    ->count();

                if ($siswaAlphaKelas > 0) {
                    $notifikasi->push([
                        'title' => 'Siswa Sering Alpha di Kelas Anda',
                        'desc'  => "{$siswaAlphaKelas} siswa sudah alpha ≥3x di kelas yang Anda ampu.",
                        'route' => route('absensi.siswa.rekap'),
                        'icon'  => 'bell',
                        'bg'    => 'rgba(239,68,68,.10)',
                        'color' => '#ef4444',
                        'time'  => 'Semester ini',
                        'menu'  => 'Rekap Absensi',
                    ]);
                }

                // 7. Absensi siswa kemarin belum diisi
                $hariEnKemarin = strtolower(Carbon::now()->subDay()->englishDayOfWeek);
                foreach ($jadwalGuruHariIniNotif as $j) {
                    $pId = Pembelajaran::where('guru_id', $guruData->id)
                        ->where('kelas_id', $j->kelas_id)
                        ->where('mata_pelajaran_id', $j->mata_pelajaran_id)
                        ->value('id');

                    if ($pId) {
                        $absensiKemarin = AbsensiSiswa::where('pembelajaran_id', $pId)
                            ->whereDate('tanggal', today()->subDay())
                            ->exists();

                        $jadwalKemarin = JadwalKelas::where('guru_id', $guruData->id)
                            ->where('kelas_id', $j->kelas_id)
                            ->where('mata_pelajaran_id', $j->mata_pelajaran_id)
                            ->where('hari', $hariEnKemarin)
                            ->exists();

                        if ($jadwalKemarin && !$absensiKemarin) {
                            $namaMapel = $j->mataPelajaran->nama_mapel ?? '-';
                            $namaKelas = $j->kelas->nama_kelas ?? '-';
                            $notifikasi->push([
                                'title' => 'Absensi Kemarin Terlewat',
                                'desc'  => "Absensi {$namaMapel} — {$namaKelas} kemarin belum diisi.",
                                'route' => route('absensi.siswa.index'),
                                'icon'  => 'bell',
                                'bg'    => 'rgba(239,68,68,.10)',
                                'color' => '#ef4444',
                                'time'  => 'Kemarin',
                                'menu'  => 'Absensi Siswa',
                            ]);
                            break; // cukup 1 notif
                        }
                    }
                }

                // 8. Tidak ada jadwal mengajar hari ini tapi ada jadwal di hari lain
                $adaJadwalHariIni = JadwalKelas::where('guru_id', $guruData->id)
                    ->where('hari', $hariEn)
                    ->exists();
                $adaJadwalMingguIni = JadwalKelas::where('guru_id', $guruData->id)->exists();
                if (!$adaJadwalHariIni && $adaJadwalMingguIni) {
                    $notifikasi->push([
                        'title' => 'Tidak Ada Jadwal Hari Ini',
                        'desc'  => 'Anda tidak memiliki jadwal mengajar hari ini.',
                        'route' => route('jadwal-kelas.index'),
                        'icon'  => 'calendar',
                        'bg'    => 'rgba(14,165,233,.10)',
                        'color' => '#0ea5e9',
                        'time'  => 'Hari ini',
                        'menu'  => 'Jadwal Kelas',
                    ]);
                }

                // 9. Profil guru belum lengkap (no HP kosong)
                if (empty($guruData->no_hp)) {
                    $notifikasi->push([
                        'title' => 'Profil Belum Lengkap',
                        'desc'  => 'Nomor HP Anda belum diisi. Lengkapi profil Anda.',
                        'route' => route('profil.index'),
                        'icon'  => 'users',
                        'bg'    => 'rgba(99,102,241,.10)',
                        'color' => '#6366f1',
                        'time'  => 'Segera',
                        'menu'  => 'Profil',
                    ]);
                }

                // 10. Jumlah siswa hadir di kelas sangat rendah hari ini (< 50%)
                foreach ($jadwalGuruHariIniNotif as $j) {
                    $totalSiswaKelas = Siswa::where('kelas_id', $j->kelas_id)->count();
                    $pId = Pembelajaran::where('guru_id', $guruData->id)
                        ->where('kelas_id', $j->kelas_id)
                        ->where('mata_pelajaran_id', $j->mata_pelajaran_id)
                        ->value('id');

                    if ($pId && $totalSiswaKelas > 0) {
                        $jumlahHadir = AbsensiSiswa::where('pembelajaran_id', $pId)
                            ->whereDate('tanggal', today())
                            ->where('status', 'hadir')
                            ->count();

                        if ($jumlahHadir > 0 && ($jumlahHadir / $totalSiswaKelas) < 0.5) {
                            $namaKelas = $j->kelas->nama_kelas ?? '-';
                            $notifikasi->push([
                                'title' => 'Kehadiran Siswa Rendah',
                                'desc'  => "Hanya {$jumlahHadir}/{$totalSiswaKelas} siswa hadir di {$namaKelas} hari ini.",
                                'route' => route('absensi.siswa.index'),
                                'icon'  => 'bell',
                                'bg'    => 'rgba(239,68,68,.10)',
                                'color' => '#ef4444',
                                'time'  => 'Hari ini',
                                'menu'  => 'Absensi Siswa',
                            ]);
                            break;
                        }
                    }
                }
            }
        }

        // ══════════════════════════════════════════════════════════════
        // ── WALI KELAS ────────────────────────────────────────────────
        // ══════════════════════════════════════════════════════════════
        elseif ($role === 'wali_kelas') {
            $guruLoginNotif = \App\Models\Guru::where('email', $user->email)->first();
            $kelasWaliNotif = $guruLoginNotif
                ? Kelas::where('wali_kelas_id', $guruLoginNotif->id)->first()
                : null;

            if ($kelasWaliNotif) {

                // 1. Absensi siswa belum ada hari ini
                $jadwalKelasHariIni = JadwalKelas::where('kelas_id', $kelasWaliNotif->id)
                    ->where('hari', $hariEn)
                    ->count();
                $absensiHariIniKelas = AbsensiSiswa::whereHas('pembelajaran', function ($q) use ($kelasWaliNotif) {
                    $q->where('kelas_id', $kelasWaliNotif->id);
                })->whereDate('tanggal', today())->count();

                if ($jadwalKelasHariIni > 0 && $absensiHariIniKelas === 0) {
                    $notifikasi->push([
                        'title' => 'Absensi Belum Ada',
                        'desc'  => "Belum ada absensi untuk kelas {$kelasWaliNotif->nama_kelas} hari ini.",
                        'route' => route('absensi.siswa.index'),
                        'icon'  => 'check',
                        'bg'    => 'rgba(16,185,129,.10)',
                        'color' => '#10b981',
                        'time'  => 'Hari ini',
                        'menu'  => 'Absensi Siswa',
                    ]);
                }

                // 2. Siswa tanpa NISN
                $siswaTanpaNisn = Siswa::where('kelas_id', $kelasWaliNotif->id)
                    ->whereNull('nisn')
                    ->count();
                if ($siswaTanpaNisn > 0) {
                    $notifikasi->push([
                        'title' => 'Data Siswa Tidak Lengkap',
                        'desc'  => "{$siswaTanpaNisn} siswa belum memiliki NISN.",
                        'route' => route('siswa.index'),
                        'icon'  => 'users',
                        'bg'    => 'rgba(245,158,11,.10)',
                        'color' => '#f59e0b',
                        'time'  => 'Perlu dilengkapi',
                        'menu'  => 'Data Siswa',
                    ]);
                }

                // 3. Jadwal kelas kosong
                $totalSlotKelas = JadwalKelas::where('kelas_id', $kelasWaliNotif->id)->count();
                if ($totalSlotKelas === 0) {
                    $notifikasi->push([
                        'title' => 'Jadwal Kelas Kosong',
                        'desc'  => "Kelas {$kelasWaliNotif->nama_kelas} belum memiliki jadwal.",
                        'route' => route('jadwal-kelas.index'),
                        'icon'  => 'calendar',
                        'bg'    => 'rgba(14,165,233,.10)',
                        'color' => '#0ea5e9',
                        'time'  => 'Perlu diisi',
                        'menu'  => 'Jadwal Kelas',
                    ]);
                }

                // 4. Nilai belum lengkap
                $pembelajaran_ids_kelas = Pembelajaran::where('kelas_id', $kelasWaliNotif->id)
                    ->where('tahun_ajaran', $tahun)
                    ->where('semester', $semester)
                    ->pluck('id');

                $totalPembelKelas = $pembelajaran_ids_kelas->count();
                $sudahAdaNilaiKelas = DB::table('rapor_guru')
                    ->whereIn('pembelajaran_id', $pembelajaran_ids_kelas)
                    ->whereNotNull('nilai_pengetahuan')
                    ->distinct('pembelajaran_id')
                    ->count('pembelajaran_id');

                if ($totalPembelKelas > 0 && ($totalPembelKelas - $sudahAdaNilaiKelas) > 0) {
                    $kurang = $totalPembelKelas - $sudahAdaNilaiKelas;
                    $notifikasi->push([
                        'title' => 'Nilai Belum Lengkap',
                        'desc'  => "{$kurang} mata pelajaran di kelas Anda belum ada nilai.",
                        'route' => route('raport.guru.index'),
                        'icon'  => 'book',
                        'bg'    => 'rgba(139,92,246,.10)',
                        'color' => '#8b5cf6',
                        'time'  => 'Semester ini',
                        'menu'  => 'Raport Guru',
                    ]);
                }

                // 5. Siswa alpha ≥ 3x semester ini di kelas ini
                $tanggalRange = $semester === 'ganjil'
                    ? ["{$tahun}-07-01", "{$tahun}-12-31"]
                    : ["{$tahun}-01-01", "{$tahun}-06-30"];

                $siswaAlpha = AbsensiSiswa::selectRaw('siswa_id, COUNT(*) as total_alpha')
                    ->whereHas('siswa', fn($q) => $q->where('kelas_id', $kelasWaliNotif->id))
                    ->where('status', 'alpha')
                    ->whereBetween('tanggal', $tanggalRange)
                    ->groupBy('siswa_id')
                    ->having('total_alpha', '>=', 3)
                    ->count();

                if ($siswaAlpha > 0) {
                    $notifikasi->push([
                        'title' => 'Siswa Sering Alpha',
                        'desc'  => "{$siswaAlpha} siswa di kelas Anda sudah alpha ≥3x semester ini.",
                        'route' => route('absensi.siswa.rekap'),
                        'icon'  => 'bell',
                        'bg'    => 'rgba(239,68,68,.10)',
                        'color' => '#ef4444',
                        'time'  => 'Semester ini',
                        'menu'  => 'Rekap Absensi',
                    ]);
                }

                // 6. Raport kelas belum digenerate
                $totalSiswaKelas = Siswa::where('kelas_id', $kelasWaliNotif->id)->count();
                $totalRaportKelas = DB::table('raport_wali')
                    ->where('kelas_id', $kelasWaliNotif->id)
                    ->where('tahun_ajaran', $tahun)
                    ->where('semester', $semester)
                    ->distinct('siswa_id')
                    ->count('siswa_id');

                if ($totalSiswaKelas > 0 && $totalRaportKelas === 0) {
                    $notifikasi->push([
                        'title' => 'Raport Belum Dibuat',
                        'desc'  => "Raport kelas {$kelasWaliNotif->nama_kelas} belum digenerate semester ini.",
                        'route' => route('raport-wali-kelas.index'),
                        'icon'  => 'book',
                        'bg'    => 'rgba(236,72,153,.10)',
                        'color' => '#ec4899',
                        'time'  => 'Semester ini',
                        'menu'  => 'Raport Wali Kelas',
                    ]);
                }

                // 7. Absensi siswa kemarin belum diisi
                $absensiKelasKemarin = AbsensiSiswa::whereHas('pembelajaran', function ($q) use ($kelasWaliNotif) {
                    $q->where('kelas_id', $kelasWaliNotif->id);
                })->whereDate('tanggal', today()->subDay())->count();

                $hariEnKemarin = strtolower(Carbon::now()->subDay()->englishDayOfWeek);
                $adaJadwalKemarin = JadwalKelas::where('kelas_id', $kelasWaliNotif->id)
                    ->where('hari', $hariEnKemarin)
                    ->exists();

                if ($adaJadwalKemarin && $absensiKelasKemarin === 0) {
                    $notifikasi->push([
                        'title' => 'Absensi Kemarin Belum Ada',
                        'desc'  => "Absensi kelas {$kelasWaliNotif->nama_kelas} kemarin tidak ditemukan.",
                        'route' => route('absensi.siswa.index'),
                        'icon'  => 'bell',
                        'bg'    => 'rgba(239,68,68,.10)',
                        'color' => '#ef4444',
                        'time'  => 'Kemarin',
                        'menu'  => 'Absensi Siswa',
                    ]);
                }

                // 8. Siswa sakit ≥ 3x semester ini
                $siswaSakit = AbsensiSiswa::selectRaw('siswa_id, COUNT(*) as total_sakit')
                    ->whereHas('siswa', fn($q) => $q->where('kelas_id', $kelasWaliNotif->id))
                    ->where('status', 'sakit')
                    ->whereBetween('tanggal', $tanggalRange)
                    ->groupBy('siswa_id')
                    ->having('total_sakit', '>=', 3)
                    ->count();

                if ($siswaSakit > 0) {
                    $notifikasi->push([
                        'title' => 'Siswa Sering Sakit',
                        'desc'  => "{$siswaSakit} siswa di kelas Anda sudah sakit ≥3x semester ini.",
                        'route' => route('absensi.siswa.rekap'),
                        'icon'  => 'bell',
                        'bg'    => 'rgba(245,158,11,.10)',
                        'color' => '#f59e0b',
                        'time'  => 'Semester ini',
                        'menu'  => 'Rekap Absensi',
                    ]);
                }

                // 9. Nilai sudah semua lengkap — raport siap dicetak
                if ($totalPembelKelas > 0 && $sudahAdaNilaiKelas === $totalPembelKelas) {
                    $notifikasi->push([
                        'title' => 'Nilai Lengkap — Raport Siap Cetak!',
                        'desc'  => "Semua nilai di kelas {$kelasWaliNotif->nama_kelas} sudah lengkap.",
                        'route' => route('raport-wali-kelas.index'),
                        'icon'  => 'star',
                        'bg'    => 'rgba(16,185,129,.10)',
                        'color' => '#10b981',
                        'time'  => 'Semester ini',
                        'menu'  => 'Raport Wali Kelas',
                    ]);
                }

                // 10. Absensi saya (wali kelas) sebagai guru hari ini
                if ($guruLoginNotif) {
                    $sudahAbsenWK = AbsensiGuru::where('guru_id', $guruLoginNotif->id)
                        ->whereDate('tanggal', today())
                        ->exists();
                    if (!$sudahAbsenWK) {
                        $notifikasi->push([
                            'title' => 'Absensi Guru Anda Belum Diisi',
                            'desc'  => 'Kehadiran Anda sebagai guru belum dicatat hari ini.',
                            'route' => route('absensi.guru.index'),
                            'icon'  => 'check',
                            'bg'    => 'rgba(245,158,11,.10)',
                            'color' => '#f59e0b',
                            'time'  => 'Hari ini',
                            'menu'  => 'Absensi Guru',
                        ]);
                    }
                }
            }
        }

        // ══════════════════════════════════════════════════════════════
        // ── KEPALA SEKOLAH ────────────────────────────────────────────
        // ══════════════════════════════════════════════════════════════
        elseif ($role === 'kepala_sekolah') {

            // 1. Absensi guru belum lengkap hari ini
            $totalGuruKS  = Guru::count();
            $sudahAbsenKS = AbsensiGuru::whereDate('tanggal', today())->count();
            $belumAbsenKS = $totalGuruKS - $sudahAbsenKS;
            if ($belumAbsenKS > 0) {
                $notifikasi->push([
                    'title' => 'Absensi Guru Belum Lengkap',
                    'desc'  => "{$belumAbsenKS} dari {$totalGuruKS} guru belum diabsen hari ini.",
                    'route' => route('absensi.guru.index'),
                    'icon'  => 'check',
                    'bg'    => 'rgba(245,158,11,.10)',
                    'color' => '#f59e0b',
                    'time'  => 'Hari ini',
                    'menu'  => 'Absensi Guru',
                ]);
            }

            // 2. Jadwal belum lengkap
            $totalKelasKS = Kelas::count();
            $totalSlotKS  = JadwalKelas::count();
            $targetKS     = $totalKelasKS * 40;
            $kurangKS     = $targetKS - $totalSlotKS;
            if ($kurangKS > 0) {
                $notifikasi->push([
                    'title' => 'Jadwal Belum Lengkap',
                    'desc'  => "Masih kurang {$kurangKS} slot jadwal dari target {$targetKS}.",
                    'route' => route('jadwal-kelas.index'),
                    'icon'  => 'calendar',
                    'bg'    => 'rgba(14,165,233,.10)',
                    'color' => '#0ea5e9',
                    'time'  => 'Perlu diisi',
                    'menu'  => 'Jadwal Kelas',
                ]);
            }

            // 3. Nilai belum diinput
            $pembelajaran_ids_ks = Pembelajaran::where('tahun_ajaran', $tahun)
                ->where('semester', $semester)
                ->pluck('id');

            $sudah_ada_nilai_ks = DB::table('rapor_guru')
                ->whereIn('pembelajaran_id', $pembelajaran_ids_ks)
                ->whereNotNull('nilai_pengetahuan')
                ->distinct()
                ->pluck('pembelajaran_id');

            $guruBelumInputKS = $pembelajaran_ids_ks->diff($sudah_ada_nilai_ks)->count();
            if ($guruBelumInputKS > 0) {
                $notifikasi->push([
                    'title' => 'Nilai Belum Diinput',
                    'desc'  => "{$guruBelumInputKS} pembelajaran belum ada nilai dari guru.",
                    'route' => route('raport.guru.index'),
                    'icon'  => 'book',
                    'bg'    => 'rgba(139,92,246,.10)',
                    'color' => '#8b5cf6',
                    'time'  => 'Semester ini',
                    'menu'  => 'Raport Guru',
                ]);
            }

            // 4. Absensi siswa belum diisi hari ini
            $jadwalKSHariIni       = JadwalKelas::where('hari', $hariEn)->count();
            $absensiSiswaKSHariIni = AbsensiSiswa::whereDate('tanggal', today())->count();
            if ($jadwalKSHariIni > 0 && $absensiSiswaKSHariIni === 0) {
                $notifikasi->push([
                    'title' => 'Absensi Siswa Belum Diisi',
                    'desc'  => 'Belum ada absensi siswa yang diinput hari ini.',
                    'route' => route('absensi.siswa.index'),
                    'icon'  => 'check',
                    'bg'    => 'rgba(16,185,129,.10)',
                    'color' => '#10b981',
                    'time'  => 'Hari ini',
                    'menu'  => 'Absensi Siswa',
                ]);
            }

            // 5. Siswa tanpa kelas
            $siswaTanpaKelasKS = Siswa::whereNull('kelas_id')->orWhere('kelas_id', '')->count();
            if ($siswaTanpaKelasKS > 0) {
                $notifikasi->push([
                    'title' => 'Siswa Tanpa Kelas',
                    'desc'  => "{$siswaTanpaKelasKS} siswa belum memiliki kelas.",
                    'route' => route('siswa.index'),
                    'icon'  => 'users',
                    'bg'    => 'rgba(239,68,68,.10)',
                    'color' => '#ef4444',
                    'time'  => 'Segera',
                    'menu'  => 'Data Siswa',
                ]);
            }

            // 6. Guru alpha hari ini
            $guruAlphaHariIni = AbsensiGuru::where('status', 'alpha')
                ->whereDate('tanggal', today())
                ->count();
            if ($guruAlphaHariIni > 0) {
                $notifikasi->push([
                    'title' => 'Guru Alpha Hari Ini',
                    'desc'  => "{$guruAlphaHariIni} guru tercatat alpha (tidak hadir) hari ini.",
                    'route' => route('absensi.guru.rekap'),
                    'icon'  => 'bell',
                    'bg'    => 'rgba(239,68,68,.10)',
                    'color' => '#ef4444',
                    'time'  => 'Hari ini',
                    'menu'  => 'Rekap Absensi Guru',
                ]);
            }

            // 7. Siswa alpha ≥ 5x semester ini
            $tanggalRange = $semester === 'ganjil'
                ? ["{$tahun}-07-01", "{$tahun}-12-31"]
                : ["{$tahun}-01-01", "{$tahun}-06-30"];

            $siswaAlphaKS = AbsensiSiswa::selectRaw('siswa_id, COUNT(*) as total_alpha')
                ->where('status', 'alpha')
                ->whereBetween('tanggal', $tanggalRange)
                ->groupBy('siswa_id')
                ->having('total_alpha', '>=', 5)
                ->count();

            if ($siswaAlphaKS > 0) {
                $notifikasi->push([
                    'title' => 'Siswa Alpha Berlebih',
                    'desc'  => "{$siswaAlphaKS} siswa sudah alpha ≥5x semester ini.",
                    'route' => route('absensi.siswa.rekap'),
                    'icon'  => 'bell',
                    'bg'    => 'rgba(239,68,68,.10)',
                    'color' => '#ef4444',
                    'time'  => 'Semester ini',
                    'menu'  => 'Rekap Absensi Siswa',
                ]);
            }

            // 8. Kelas tanpa wali kelas
            $kelasTanpaWaliKS = Kelas::whereNull('wali_kelas_id')->count();
            if ($kelasTanpaWaliKS > 0) {
                $notifikasi->push([
                    'title' => 'Kelas Tanpa Wali Kelas',
                    'desc'  => "{$kelasTanpaWaliKS} kelas belum memiliki wali kelas.",
                    'route' => route('kelas.index'),
                    'icon'  => 'users',
                    'bg'    => 'rgba(245,158,11,.10)',
                    'color' => '#f59e0b',
                    'time'  => 'Perlu diisi',
                    'menu'  => 'Data Kelas',
                ]);
            }

            // 9. Pembelajaran tanpa guru
            $pembelajaran_tanpa_guru_ks = Pembelajaran::whereNull('guru_id')
                ->where('tahun_ajaran', $tahun)
                ->where('semester', $semester)
                ->count();
            if ($pembelajaran_tanpa_guru_ks > 0) {
                $notifikasi->push([
                    'title' => 'Pembelajaran Tanpa Guru',
                    'desc'  => "{$pembelajaran_tanpa_guru_ks} pembelajaran tidak memiliki guru pengampu.",
                    'route' => route('pembelajaran.index'),
                    'icon'  => 'book',
                    'bg'    => 'rgba(245,158,11,.10)',
                    'color' => '#f59e0b',
                    'time'  => 'Semester ini',
                    'menu'  => 'Pembelajaran',
                ]);
            }

            // 10. Tingkat kehadiran guru minggu ini < 80%
            $hariKerjaCount  = 5; // Senin-Jumat
            $expectedAbsensi = $totalGuruKS * $hariKerjaCount;
            $actualAbsensi   = AbsensiGuru::where('status', 'hadir')
                ->where('tanggal', '>=', Carbon::now()->startOfWeek()->toDateString())
                ->count();
            $pctHadirGuru = $expectedAbsensi > 0 ? round(($actualAbsensi / $expectedAbsensi) * 100) : 100;
            if ($pctHadirGuru < 80 && $actualAbsensi > 0) {
                $notifikasi->push([
                    'title' => 'Tingkat Kehadiran Guru Rendah',
                    'desc'  => "Kehadiran guru minggu ini hanya {$pctHadirGuru}% dari target.",
                    'route' => route('absensi.guru.rekap'),
                    'icon'  => 'bell',
                    'bg'    => 'rgba(239,68,68,.10)',
                    'color' => '#ef4444',
                    'time'  => 'Minggu ini',
                    'menu'  => 'Rekap Absensi Guru',
                ]);
            }

            // 11. Raport belum selesai semua
            $totalSiswaAktifKS = Siswa::whereNotNull('kelas_id')->count();
            $totalRaportKS = DB::table('raport_wali')
                ->where('tahun_ajaran', $tahun)
                ->where('semester', $semester)
                ->distinct('siswa_id')
                ->count('siswa_id');
            if ($totalSiswaAktifKS > 0 && $totalRaportKS < $totalSiswaAktifKS) {
                $belumKS = $totalSiswaAktifKS - $totalRaportKS;
                $notifikasi->push([
                    'title' => 'Raport Belum Selesai',
                    'desc'  => "{$belumKS} siswa belum memiliki raport semester ini.",
                    'route' => route('raport-wali-kelas.index'),
                    'icon'  => 'book',
                    'bg'    => 'rgba(236,72,153,.10)',
                    'color' => '#ec4899',
                    'time'  => 'Semester ini',
                    'menu'  => 'Raport Wali Kelas',
                ]);
            }
        }

        // ══════════════════════════════════════════════════════════════
        // ── WALI MURID ────────────────────────────────────────────────
        // ══════════════════════════════════════════════════════════════
        elseif ($role === 'wali_murid') {
            $anakNotif = Siswa::find($user->siswa_id);

            if ($anakNotif) {
                $kelasAnakNotif = Kelas::find($anakNotif->kelas_id);
                $tanggalRange   = $semester === 'ganjil'
                    ? ["{$tahun}-07-01", "{$tahun}-12-31"]
                    : ["{$tahun}-01-01", "{$tahun}-06-30"];

                // 1. Anak alpha hari ini
                $absensiAnakHariIni = AbsensiSiswa::where('siswa_id', $anakNotif->id)
                    ->whereDate('tanggal', today())
                    ->first();
                if ($absensiAnakHariIni && strtolower($absensiAnakHariIni->status) === 'alpha') {
                    $notifikasi->push([
                        'title' => 'Anak Tidak Hadir',
                        'desc'  => "{$anakNotif->nama_lengkap} tercatat Alpha hari ini.",
                        'route' => route('absensi.siswa.rekap'),
                        'icon'  => 'check',
                        'bg'    => 'rgba(239,68,68,.10)',
                        'color' => '#ef4444',
                        'time'  => 'Hari ini',
                        'menu'  => 'Rekap Absensi',
                    ]);
                }

                // 2. Alpha melebihi batas semester ini
                $totalAlpha = AbsensiSiswa::where('siswa_id', $anakNotif->id)
                    ->where('status', 'alpha')
                    ->whereBetween('tanggal', $tanggalRange)
                    ->count();
                if ($totalAlpha >= 3) {
                    $notifikasi->push([
                        'title' => 'Alpha Melebihi Batas',
                        'desc'  => "{$anakNotif->nama_lengkap} sudah alpha {$totalAlpha}x semester ini.",
                        'route' => route('absensi.siswa.rekap'),
                        'icon'  => 'bell',
                        'bg'    => 'rgba(239,68,68,.10)',
                        'color' => '#ef4444',
                        'time'  => 'Semester ini',
                        'menu'  => 'Rekap Absensi',
                    ]);
                }

                // 3. Anak sakit ≥ 3x semester ini
                $totalSakit = AbsensiSiswa::where('siswa_id', $anakNotif->id)
                    ->where('status', 'sakit')
                    ->whereBetween('tanggal', $tanggalRange)
                    ->count();
                if ($totalSakit >= 3) {
                    $notifikasi->push([
                        'title' => 'Anak Sering Sakit',
                        'desc'  => "{$anakNotif->nama_lengkap} sudah sakit {$totalSakit}x semester ini.",
                        'route' => route('absensi.siswa.rekap'),
                        'icon'  => 'bell',
                        'bg'    => 'rgba(245,158,11,.10)',
                        'color' => '#f59e0b',
                        'time'  => 'Semester ini',
                        'menu'  => 'Rekap Absensi',
                    ]);
                }

                // 4. Anak izin hari ini
                if ($absensiAnakHariIni && strtolower($absensiAnakHariIni->status) === 'izin') {
                    $notifikasi->push([
                        'title' => 'Anak Izin Hari Ini',
                        'desc'  => "{$anakNotif->nama_lengkap} tercatat izin tidak hadir hari ini.",
                        'route' => route('absensi.siswa.rekap'),
                        'icon'  => 'calendar',
                        'bg'    => 'rgba(14,165,233,.10)',
                        'color' => '#0ea5e9',
                        'time'  => 'Hari ini',
                        'menu'  => 'Rekap Absensi',
                    ]);
                }

                // 5. Nilai lengkap / sebagian
                $pembelajaran_ids_anak = Pembelajaran::where('kelas_id', $anakNotif->kelas_id)
                    ->where('semester', $semester)
                    ->where('tahun_ajaran', $tahun)
                    ->pluck('id');

                $totalPembelajaranAnak = $pembelajaran_ids_anak->count();

                $jumlahSudahAdaNilaiAnak = DB::table('rapor_guru')
                    ->where('siswa_id', $anakNotif->id)
                    ->whereIn('pembelajaran_id', $pembelajaran_ids_anak)
                    ->whereNotNull('nilai_pengetahuan')
                    ->distinct('pembelajaran_id')
                    ->count('pembelajaran_id');

                if ($totalPembelajaranAnak > 0 && $jumlahSudahAdaNilaiAnak === $totalPembelajaranAnak) {
                    $notifikasi->push([
                        'title' => 'Nilai Sudah Lengkap',
                        'desc'  => "Semua nilai semester {$semester} {$anakNotif->nama_lengkap} sudah tersedia.",
                        'route' => route('raport-wali-kelas.show', $anakNotif->id)
                                    . '?semester=' . $semester . '&tahun_ajaran=' . $tahun,
                        'icon'  => 'star',
                        'bg'    => 'rgba(16,185,129,.10)',
                        'color' => '#10b981',
                        'time'  => 'Semester ini',
                        'menu'  => 'Lihat Raport',
                    ]);
                } elseif ($jumlahSudahAdaNilaiAnak > 0) {
                    $belumNilai = $totalPembelajaranAnak - $jumlahSudahAdaNilaiAnak;
                    $notifikasi->push([
                        'title' => 'Nilai Sebagian Tersedia',
                        'desc'  => "{$jumlahSudahAdaNilaiAnak}/{$totalPembelajaranAnak} mapel sudah dinilai, {$belumNilai} masih menunggu.",
                        'route' => route('raport-wali-kelas.show', $anakNotif->id)
                                    . '?semester=' . $semester . '&tahun_ajaran=' . $tahun,
                        'icon'  => 'star',
                        'bg'    => 'rgba(245,158,11,.10)',
                        'color' => '#f59e0b',
                        'time'  => 'Semester ini',
                        'menu'  => 'Lihat Raport',
                    ]);
                }

                // 6. Ada jadwal anak hari ini
                if ($kelasAnakNotif) {
                    $adaJadwalAnak = JadwalKelas::where('kelas_id', $kelasAnakNotif->id)
                        ->where('hari', $hariEn)
                        ->count();
                    if ($adaJadwalAnak > 0) {
                        $notifikasi->push([
                            'title' => 'Ada Jadwal Hari Ini',
                            'desc'  => "{$anakNotif->nama_lengkap} memiliki {$adaJadwalAnak} jam pelajaran hari ini.",
                            'route' => route('jadwal-kelas.index'),
                            'icon'  => 'calendar',
                            'bg'    => 'rgba(14,165,233,.10)',
                            'color' => '#0ea5e9',
                            'time'  => 'Hari ini',
                            'menu'  => 'Jadwal Kelas',
                        ]);
                    }
                }

                // 7. Absensi anak hari ini belum tercatat sama sekali
                $adaJadwalAnakHariIni = $kelasAnakNotif
                    ? JadwalKelas::where('kelas_id', $kelasAnakNotif->id)->where('hari', $hariEn)->exists()
                    : false;

                if ($adaJadwalAnakHariIni && !$absensiAnakHariIni) {
                    $notifikasi->push([
                        'title' => 'Absensi Anak Belum Tercatat',
                        'desc'  => "Absensi {$anakNotif->nama_lengkap} hari ini belum muncul di sistem.",
                        'route' => route('absensi.siswa.rekap'),
                        'icon'  => 'check',
                        'bg'    => 'rgba(99,102,241,.10)',
                        'color' => '#6366f1',
                        'time'  => 'Hari ini',
                        'menu'  => 'Rekap Absensi',
                    ]);
                }

                // 8. Tingkat kehadiran anak semester ini di bawah 75%
                $totalAbsensiAnak = AbsensiSiswa::where('siswa_id', $anakNotif->id)
                    ->whereBetween('tanggal', $tanggalRange)
                    ->count();
                $totalHadirAnak = AbsensiSiswa::where('siswa_id', $anakNotif->id)
                    ->whereBetween('tanggal', $tanggalRange)
                    ->where('status', 'hadir')
                    ->count();
                $pctHadirAnakNotif = $totalAbsensiAnak > 0 ? round(($totalHadirAnak / $totalAbsensiAnak) * 100) : 0;

                if ($totalAbsensiAnak > 0 && $pctHadirAnakNotif < 75) {
                    $notifikasi->push([
                        'title' => 'Kehadiran Anak Di Bawah 75%',
                        'desc'  => "Kehadiran {$anakNotif->nama_lengkap} semester ini hanya {$pctHadirAnakNotif}%.",
                        'route' => route('absensi.siswa.rekap'),
                        'icon'  => 'bell',
                        'bg'    => 'rgba(239,68,68,.10)',
                        'color' => '#ef4444',
                        'time'  => 'Semester ini',
                        'menu'  => 'Rekap Absensi',
                    ]);
                }
            }
        }

        // ════════════════════════════════════════════════════════════════
        // DATA BERSAMA
        // ════════════════════════════════════════════════════════════════
        $totalSiswa        = 0;
        $totalLaki         = 0;
        $totalPerempuan    = 0;
        $totalKelas        = 0;
        $totalPembelajaran = 0;
        $totalSlotTerisi   = 0;
        $totalSlotMax      = 0;
        $pctJadwal         = 0;
        $siswasTerbaru     = collect();
        $siswaPerKelas     = collect();
        $jadwalHariIni     = collect();
        $kelas             = collect();

        $kelasWali          = null;
        $totalSiswaKelas    = 0;
        $totalMapelDiapu    = 0;
        $jadwalGuruHariIni  = collect();
        $absensiTerbaruGuru = collect();
        $pembelajaranGuru   = collect();
        $absensiGuruHariIni = null;
        $anakSiswa          = null;
        $kelasAnak          = null;
        $pctHadirAnak       = 0;
        $totalHadirAnak     = 0;
        $rataRataNilaiAnak  = null;
        $rekapAbsensiAnak   = ['hadir' => 0, 'izin' => 0, 'sakit' => 0, 'alpha' => 0];
        $nilaiAnak          = collect();
        $jadwalAnakHariIni  = collect();

        // ── ADMIN ──────────────────────────────────────────────────────
        if ($role === 'admin') {
            $totalSiswa        = Siswa::count();
            $totalLaki         = Siswa::where('jenis_kelamin', 'laki-laki')->count();
            $totalPerempuan    = Siswa::where('jenis_kelamin', 'perempuan')->count();
            $totalKelas        = Kelas::count();
            $totalPembelajaran = Pembelajaran::where('tahun_ajaran', $tahun)->where('semester', $semester)->count();
            $kelas             = Kelas::withCount('siswa')->get();
            $siswasTerbaru     = Siswa::latest()->take(8)->get();
            $siswaPerKelas     = Siswa::selectRaw('kelas_id, count(*) as total')->groupBy('kelas_id')->get();

            [$totalSlotTerisi, $totalSlotMax, $pctJadwal] = $this->hitungProgressJadwal($kelas);

            $jadwalHariIni = JadwalKelas::with(['kelas', 'mataPelajaran', 'guru', 'jamPelajaran'])
                ->where('hari', $hariEn)
                ->get()
                ->groupBy('kelas_id');
        }

        // ── GURU ───────────────────────────────────────────────────────
        elseif ($role === 'guru') {
            $guru = Guru::where('email', $user->email)->first();

            if ($guru) {
                $pembelajaranGuru = Pembelajaran::with(['mataPelajaran', 'kelas'])
                    ->where('guru_id', $guru->id)
                    ->where('tahun_ajaran', $tahun)
                    ->where('semester', $semester)
                    ->get();

                $totalMapelDiapu = $pembelajaranGuru->count();

                $jadwalGuruHariIni = JadwalKelas::with(['kelas', 'mataPelajaran', 'jamPelajaran'])
                    ->where('guru_id', $guru->id)
                    ->where('hari', $hariEn)
                    ->get()
                    ->groupBy('kelas_id');

                $absensiTerbaruGuru = AbsensiSiswa::with('siswa')
                    ->whereIn('pembelajaran_id', $pembelajaranGuru->pluck('id'))
                    ->latest('tanggal')
                    ->take(10)
                    ->get();

                $absensiGuruHariIni = AbsensiGuru::where('guru_id', $guru->id)
                    ->whereDate('tanggal', today())
                    ->first();
            }

            $totalSiswa = Siswa::count();
            $kelas      = Kelas::withCount('siswa')->get();
            $totalKelas = $kelas->count();
            [$totalSlotTerisi, $totalSlotMax, $pctJadwal] = $this->hitungProgressJadwal($kelas);
        }

        // ── WALI KELAS ─────────────────────────────────────────────────
        elseif ($role === 'wali_kelas') {
            $guruLogin = \App\Models\Guru::where('email', $user->email)->first();
            $kelasWali = $guruLogin
                ? Kelas::withCount('siswa')->where('wali_kelas_id', $guruLogin->id)->first()
                : null;

            if ($kelasWali) {
                $totalSiswaKelas = $kelasWali->siswa_count ?? 0;
                $totalLaki       = Siswa::where('kelas_id', $kelasWali->id)->where('jenis_kelamin', 'laki-laki')->count();
                $totalPerempuan  = Siswa::where('kelas_id', $kelasWali->id)->where('jenis_kelamin', 'perempuan')->count();
                $siswasTerbaru   = Siswa::where('kelas_id', $kelasWali->id)->latest()->take(8)->get();

                $jadwalHariIni = JadwalKelas::with(['kelas', 'mataPelajaran', 'guru', 'jamPelajaran'])
                    ->where('kelas_id', $kelasWali->id)
                    ->where('hari', $hariEn)
                    ->get()
                    ->groupBy('kelas_id');
            }

            $totalSiswa        = Siswa::count();
            $totalKelas        = Kelas::count();
            $totalPembelajaran = Pembelajaran::where('tahun_ajaran', $tahun)->where('semester', $semester)->count();
            $kelas             = Kelas::withCount('siswa')->get();
            $siswaPerKelas     = Siswa::selectRaw('kelas_id, count(*) as total')->groupBy('kelas_id')->get();

            [$totalSlotTerisi, $totalSlotMax, $pctJadwal] = $this->hitungProgressJadwal($kelas);
        }

        // ── KEPALA SEKOLAH ─────────────────────────────────────────────
        elseif ($role === 'kepala_sekolah') {
            $totalSiswa        = Siswa::count();
            $totalLaki         = Siswa::where('jenis_kelamin', 'laki-laki')->count();
            $totalPerempuan    = Siswa::where('jenis_kelamin', 'perempuan')->count();
            $totalKelas        = Kelas::count();
            $totalPembelajaran = Pembelajaran::where('tahun_ajaran', $tahun)->where('semester', $semester)->count();
            $kelas             = Kelas::withCount('siswa')->get();
            $siswasTerbaru     = Siswa::latest()->take(8)->get();
            $siswaPerKelas     = Siswa::selectRaw('kelas_id, count(*) as total')->groupBy('kelas_id')->get();

            [$totalSlotTerisi, $totalSlotMax, $pctJadwal] = $this->hitungProgressJadwal($kelas);

            $jadwalHariIni = JadwalKelas::with(['kelas', 'mataPelajaran', 'guru', 'jamPelajaran'])
                ->where('hari', $hariEn)
                ->get()
                ->groupBy('kelas_id');
        }

        // ── WALI MURID ─────────────────────────────────────────────────
        elseif ($role === 'wali_murid') {
            $anakSiswa = Siswa::with('kelas')->find($user->siswa_id);

            if ($anakSiswa) {
                $kelasAnak = Kelas::withCount('siswa')
                    ->with('waliKelas')
                    ->find($anakSiswa->kelas_id);

                if ($kelasAnak) {
                    $jadwalAnakHariIni = JadwalKelas::with(['kelas', 'mataPelajaran', 'guru', 'jamPelajaran'])
                        ->where('kelas_id', $kelasAnak->id)
                        ->where('hari', $hariEn)
                        ->get()
                        ->groupBy('kelas_id');
                }

                $absensiQuery = AbsensiSiswa::where('siswa_id', $anakSiswa->id);
                if ($semester === 'ganjil') {
                    $absensiQuery->whereBetween('tanggal', ["{$tahun}-07-01", "{$tahun}-12-31"]);
                } else {
                    $absensiQuery->whereBetween('tanggal', ["{$tahun}-01-01", "{$tahun}-06-30"]);
                }

                $rekapAbsensiAnak = [
                    'hadir' => (clone $absensiQuery)->where('status', 'hadir')->count(),
                    'izin'  => (clone $absensiQuery)->where('status', 'izin')->count(),
                    'sakit' => (clone $absensiQuery)->where('status', 'sakit')->count(),
                    'alpha' => (clone $absensiQuery)->where('status', 'alpha')->count(),
                ];

                $totalHadirAnak = $rekapAbsensiAnak['hadir'];
                $totalAbsensi   = array_sum($rekapAbsensiAnak);
                $pctHadirAnak   = $totalAbsensi > 0 ? round(($totalHadirAnak / $totalAbsensi) * 100) : 0;

                $pIds = \App\Models\Pembelajaran::where('kelas_id', $anakSiswa->kelas_id)
                    ->where('semester', $semester)
                    ->where('tahun_ajaran', $tahun)
                    ->pluck('id');

                $nilaiRaporRows = DB::table('rapor_guru')
                    ->where('siswa_id', $anakSiswa->id)
                    ->whereIn('pembelajaran_id', $pIds)
                    ->get();

                $nilaiList = $nilaiRaporRows->flatMap(fn($n) => array_filter([
                    isset($n->nilai_pengetahuan)  && $n->nilai_pengetahuan  !== null ? (float) $n->nilai_pengetahuan  : null,
                    isset($n->nilai_keterampilan) && $n->nilai_keterampilan !== null ? (float) $n->nilai_keterampilan : null,
                ]))->filter();

                $rataRataNilaiAnak = $nilaiList->isNotEmpty()
                    ? round($nilaiList->avg(), 1)
                    : null;

                $nilaiAnak = collect();
            }
        }

        return view('dashboard', compact(
            'user', 'role', 'tahun', 'semester', 'today', 'notifikasi',
            'totalSiswa', 'totalLaki', 'totalPerempuan',
            'totalKelas', 'totalPembelajaran',
            'totalSlotTerisi', 'totalSlotMax', 'pctJadwal',
            'siswasTerbaru', 'siswaPerKelas', 'jadwalHariIni', 'kelas',
            'kelasWali', 'totalSiswaKelas',
            'totalMapelDiapu', 'jadwalGuruHariIni', 'absensiTerbaruGuru',
            'pembelajaranGuru', 'absensiGuruHariIni',
            'anakSiswa', 'kelasAnak', 'pctHadirAnak', 'totalHadirAnak',
            'rataRataNilaiAnak', 'rekapAbsensiAnak', 'nilaiAnak', 'jadwalAnakHariIni',
        ));
    }

    private function hitungProgressJadwal($kelas): array
    {
        $totalSlotMax    = $kelas->count() * 40;
        $totalSlotTerisi = JadwalKelas::count();
        $pctJadwal       = $totalSlotMax > 0
            ? min(100, round(($totalSlotTerisi / $totalSlotMax) * 100))
            : 0;

        return [$totalSlotTerisi, $totalSlotMax, $pctJadwal];
    }
}