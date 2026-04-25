<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Kelas;
use App\Models\Siswa;
use App\Models\Pembelajaran;

class RaporWaliKelasController extends Controller
{
    private function getKelasSaya()
    {
        $user = auth()->user();
        if ($user->role !== 'wali_kelas') return null;
        return Kelas::where('wali_kelas_id', $user->guru_id)->first();
    }

    public function index(Request $request)
{
    $user      = auth()->user();
    $kelasSaya = $this->getKelasSaya();

    // ── Inisialisasi default untuk semua role ──
    $kelasList      = collect();
    $kelasDipilih   = null;
    $siswaRingkasan = collect();
    $pembelajaran   = collect();
    $statKelas      = [];

    // ── Wali Murid: langsung redirect ke show anaknya ──
    if ($user->role === 'wali_murid') {
    if (!$user->siswa_id) {
        abort(403, 'Akun Anda belum terhubung dengan data siswa.');
    }

    if ($request->filled('semester') && $request->filled('tahun_ajaran')) {
        return redirect(
            route('raport-wali-kelas.show', $user->siswa_id)
            . '?semester=' . $request->semester
            . '&tahun_ajaran=' . $request->tahun_ajaran
        )->with('info', 'Menampilkan raport anak Anda.');
    }

    $siswaAnak   = Siswa::find($user->siswa_id);
    $kelasAnak   = $siswaAnak ? Kelas::find($siswaAnak->kelas_id) : null;
    $isWaliMurid = true;

    return view('raportwalikelas', compact(
        'kelasList', 'kelasDipilih', 'siswaRingkasan', 'pembelajaran', 
        'statKelas', 'kelasSaya', 'kelasAnak', 'isWaliMurid'
    ));
}

    // ── Wali Kelas: otomatis pakai kelasnya sendiri ──
    // ── Admin/Kepala Sekolah: bisa pilih kelas ──
    if ($user->role === 'admin' || $user->role === 'kepala_sekolah') {
        $kelasList = Kelas::all();
    }

    $kelasIdRequest = $kelasSaya ? $kelasSaya->id : $request->kelas_id;

    if ($kelasIdRequest && $request->filled('semester') && $request->filled('tahun_ajaran')) {

        if ($kelasSaya && $kelasIdRequest != $kelasSaya->id) {
            abort(403, 'Anda tidak memiliki akses ke kelas ini.');
        }

        $kelasDipilih = Kelas::find($kelasIdRequest);

        $pembelajaran = Pembelajaran::with(['mataPelajaran', 'guru'])
            ->where('kelas_id',     $kelasIdRequest)
            ->where('semester',     $request->semester)
            ->where('tahun_ajaran', $request->tahun_ajaran)
            ->get();

        $siswaList = Siswa::where('kelas_id', $kelasDipilih->id)
            ->orderBy('nama_lengkap')
            ->get();

        $siswaRingkasan = $siswaList->map(fn($s) =>
            $this->buildRingkasan($s, $pembelajaran, $kelasIdRequest, $request->semester, $request->tahun_ajaran)
        );

        $nilaiList = $siswaRingkasan->pluck('rata_rata')->filter();
        $statKelas = [
            'total_siswa'   => $siswaList->count(),
            'total_mapel'   => $pembelajaran->count(),
            'rata_kelas'    => $nilaiList->count() ? round($nilaiList->avg(), 1) : null,
            'nilai_max'     => $nilaiList->count() ? $nilaiList->max() : null,
            'nilai_min'     => $nilaiList->count() ? $nilaiList->min() : null,
            'sudah_lengkap' => $siswaRingkasan->filter(fn($r) => $r['lengkap'])->count(),
            'naik_kelas'    => $siswaRingkasan->filter(fn($r) => ($r['status'] ?? '') === 'naik')->count(),
            'tinggal_kelas' => $siswaRingkasan->filter(fn($r) => ($r['status'] ?? '') === 'tinggal')->count(),
        ];
    }
        $kelasAnak = null;

        return view('raportwalikelas', compact(
            'kelasList', 'kelasDipilih', 'siswaRingkasan', 'pembelajaran', 'statKelas', 'kelasSaya', 'kelasAnak'
        ));
        
}

    public function show(Request $request, int $siswaId)
    {
        $user        = auth()->user();
        $siswa       = Siswa::findOrFail($siswaId);
        $bulan       = (int) now()->format('m');
        $semester    = $request->semester     ?? ($bulan >= 7 ? 'ganjil' : 'genap');
        $tahunAjaran = $request->tahun_ajaran ?? (string) now()->format('Y');
        $kelasId     = $siswa->kelas_id;

        // Wali murid hanya boleh lihat anaknya sendiri
        if ($user->role === 'wali_murid' && $user->siswa_id !== $siswa->id) {
            abort(403, 'Anda hanya bisa melihat raport anak Anda sendiri.');
        }

        // Wali kelas hanya boleh lihat siswa kelasnya sendiri
        $kelasSaya = $this->getKelasSaya();
        if ($kelasSaya && $kelasId !== $kelasSaya->id) {
            abort(403, 'Anda tidak memiliki akses ke siswa ini.');
        }

        $pembelajaran = Pembelajaran::with(['mataPelajaran', 'guru'])
    ->where('kelas_id',     $kelasId)
    ->where('semester',     $semester)
    ->where('tahun_ajaran', $tahunAjaran)
    ->join('mata_pelajaran', 'pembelajaran.mata_pelajaran_id', '=', 'mata_pelajaran.id')
    ->orderBy('mata_pelajaran.urutan')
    ->orderBy('mata_pelajaran.nama_mapel')
    ->select('pembelajaran.*')
    ->get();

        $nilaiMap = DB::table('rapor_guru')
            ->where('siswa_id', $siswaId)
            ->whereIn('pembelajaran_id', $pembelajaran->pluck('id'))
            ->get()->keyBy('mata_pelajaran_id');

        $catatan = DB::table('catatan_wali_kelas')
            ->where('siswa_id',     $siswaId)
            ->where('kelas_id',     $kelasId)
            ->where('semester',     $semester)
            ->where('tahun_ajaran', $tahunAjaran)
            ->first();

        $nilaiList = $nilaiMap->flatMap(fn($n) => array_filter([
            $n->nilai_pengetahuan  ?? null,
            $n->nilai_keterampilan ?? null,
        ]))->filter();
        $rataRata = $nilaiList->count() ? round($nilaiList->avg(), 2) : null;

        $totalSakit  = $catatan->sakit_hari ?? 0;
        $totalIzin   = $catatan->izin_hari  ?? 0;
        $totalAlpha  = $catatan->alpha_hari  ?? 0;
        $isWaliMurid = $user->role === 'wali_murid';

        return view('showraportwalikelas', compact(
            'siswa', 'pembelajaran', 'nilaiMap', 'catatan',
            'semester', 'tahunAjaran', 'kelasId',
            'rataRata', 'totalSakit', 'totalIzin', 'totalAlpha',
            'isWaliMurid'
        ));
    }

    public function store(Request $request, int $siswaId)
    {
        // Wali murid tidak boleh menyimpan catatan
        if (auth()->user()->role === 'wali_murid') {
            abort(403, 'Anda tidak memiliki akses untuk menyimpan catatan.');
        }

        $request->validate([
            'semester'          => 'required|in:ganjil,genap',
            'tahun_ajaran'      => 'required|digits:4',
            'catatan_akademik'  => 'nullable|string|max:2000',
            'catatan_perilaku'  => 'nullable|string|max:2000',
            'ekstrakulikuler'   => 'nullable|string|max:255',
            'prestasi'          => 'nullable|string|max:255',
            'sakit_hari'        => 'nullable|integer|min:0',
            'izin_hari'         => 'nullable|integer|min:0',
            'alpha_hari'        => 'nullable|integer|min:0',
            'catatan_ortu'      => 'nullable|string|max:2000',
            'status_naik_kelas' => 'required|in:naik,tinggal,pending',
        ]);

        $siswa   = Siswa::findOrFail($siswaId);
        $kelasId = $siswa->kelas_id;

        $kelasSaya = $this->getKelasSaya();
        if ($kelasSaya && $kelasId !== $kelasSaya->id) {
            abort(403, 'Anda tidak memiliki akses ke siswa ini.');
        }

        DB::table('catatan_wali_kelas')->updateOrInsert(
            [
                'siswa_id'     => $siswaId,
                'kelas_id'     => $kelasId,
                'semester'     => $request->semester,
                'tahun_ajaran' => $request->tahun_ajaran,
            ],
            [
                'catatan_akademik'  => $request->catatan_akademik,
                'catatan_perilaku'  => $request->catatan_perilaku,
                'ekstrakulikuler'   => $request->ekstrakulikuler,
                'prestasi'          => $request->prestasi,
                'sakit_hari'        => $request->sakit_hari  ?? 0,
                'izin_hari'         => $request->izin_hari   ?? 0,
                'alpha_hari'        => $request->alpha_hari  ?? 0,
                'catatan_ortu'      => $request->catatan_ortu,
                'status_naik_kelas' => $request->status_naik_kelas,
                'updated_at'        => now(),
                'created_at'        => now(),
            ]
        );

        if ($request->has('nilai')) {
            foreach ($request->nilai as $item) {
                $pId  = $item['pembelajaran_id']  ?? null;
                $mpId = $item['mata_pelajaran_id'] ?? null;
                if (!$pId || !$mpId) continue;

                DB::table('rapor_guru')->updateOrInsert(
                    [
                        'siswa_id'          => $siswaId,
                        'pembelajaran_id'   => $pId,
                        'mata_pelajaran_id' => $mpId,
                    ],
                    [
                        'kkm'                   => $item['kkm'] ?? 70,
                        'nilai_pengetahuan'      => $item['nilai_pengetahuan'] !== '' ? $item['nilai_pengetahuan'] : null,
                        'predikat_pengetahuan'   => $item['predikat_pengetahuan'] ?? null,
                        'deskripsi_pengetahuan'  => $item['deskripsi_pengetahuan'] ?? null,
                        'nilai_keterampilan'     => $item['nilai_keterampilan'] !== '' ? $item['nilai_keterampilan'] : null,
                        'predikat_keterampilan'  => $item['predikat_keterampilan'] ?? null,
                        'deskripsi_keterampilan' => $item['deskripsi_keterampilan'] ?? null,
                        'updated_at'             => now(),
                        'created_at'             => now(),
                    ]
                );
            }
        }

        return redirect()
            ->route('raport-wali-kelas.show', $siswaId)
            ->with('success', "Catatan wali kelas {$siswa->nama_lengkap} berhasil disimpan.")
            ->withQuery(['semester' => $request->semester, 'tahun_ajaran' => $request->tahun_ajaran]);
    }

    public function cetak(Request $request, int $siswaId)
    {
        $user        = auth()->user();
        $siswa       = Siswa::findOrFail($siswaId);
        $semester    = $request->semester     ?? 'ganjil';
        $tahunAjaran = $request->tahun_ajaran ?? date('Y');
        $kelasId     = $siswa->kelas_id;

        // Wali murid hanya boleh cetak anaknya sendiri
        if ($user->role === 'wali_murid' && $user->siswa_id !== $siswa->id) {
            abort(403, 'Anda hanya bisa mencetak raport anak Anda sendiri.');
        }

        $kelasSaya = $this->getKelasSaya();
        if ($kelasSaya && $kelasId !== $kelasSaya->id) {
            abort(403, 'Anda tidak memiliki akses ke siswa ini.');
        }

        $kelas = Kelas::find($kelasId);

        $pembelajaran = Pembelajaran::with(['mataPelajaran', 'guru'])
            ->where('kelas_id',     $kelasId)
            ->where('semester',     $semester)
            ->where('tahun_ajaran', $tahunAjaran)
            ->get();

        $nilaiMap = DB::table('rapor_guru')
            ->where('siswa_id', $siswaId)
            ->whereIn('pembelajaran_id', $pembelajaran->pluck('id'))
            ->get()->keyBy('mata_pelajaran_id');

        $catatan = DB::table('catatan_wali_kelas')
            ->where('siswa_id',     $siswaId)
            ->where('kelas_id',     $kelasId)
            ->where('semester',     $semester)
            ->where('tahun_ajaran', $tahunAjaran)
            ->first();

        $peringkat   = $this->hitungPeringkat($siswaId, $kelasId, $semester, $tahunAjaran);
        $mapelGroups = $this->groupMapel($pembelajaran);

        return view('cetakraportwalikelas', compact(
            'siswa', 'kelas', 'pembelajaran', 'nilaiMap', 'catatan',
            'semester', 'tahunAjaran', 'peringkat', 'mapelGroups'
        ));
    }

    public function cetakSemua(Request $request)
{
    // Wali murid tidak boleh cetak semua raport
    if (auth()->user()->role === 'wali_murid') {
        abort(403, 'Anda tidak memiliki akses untuk mencetak semua raport.');
    }

    $request->validate([
        'kelas_id'     => 'required|exists:kelas,id',
        'semester'     => 'required|in:ganjil,genap',
        'tahun_ajaran' => 'required|digits:4',
    ]);

    $kelasSaya = $this->getKelasSaya();
    if ($kelasSaya && $request->kelas_id != $kelasSaya->id) {
        abort(403, 'Anda tidak memiliki akses ke kelas ini.');
    }

    $kelas       = Kelas::with('waliKelas')->findOrFail($request->kelas_id);
    $semester    = $request->semester;
    $tahunAjaran = $request->tahun_ajaran;

    $pembelajaran = Pembelajaran::with(['mataPelajaran', 'guru'])
        ->where('kelas_id',     $request->kelas_id)
        ->where('semester',     $semester)
        ->where('tahun_ajaran', $tahunAjaran)
        ->join('mata_pelajaran', 'pembelajaran.mata_pelajaran_id', '=', 'mata_pelajaran.id')
        ->orderBy('mata_pelajaran.urutan')
        ->orderBy('mata_pelajaran.nama_mapel')
        ->select('pembelajaran.*')
        ->get();

    $mapelGroups = $this->groupMapel($pembelajaran);

    $siswaDenganData = Siswa::where('kelas_id', $kelas->id)
        ->orderBy('nama_lengkap')
        ->get()
        ->map(function ($siswa) use ($pembelajaran, $kelas, $semester, $tahunAjaran, $mapelGroups) {
            $nilaiMap = DB::table('rapor_guru')
                ->where('siswa_id', $siswa->id)
                ->whereIn('pembelajaran_id', $pembelajaran->pluck('id'))
                ->get()->keyBy('mata_pelajaran_id');

            $catatan = DB::table('catatan_wali_kelas')
                ->where('siswa_id',     $siswa->id)
                ->where('kelas_id',     $kelas->id)
                ->where('semester',     $semester)
                ->where('tahun_ajaran', $tahunAjaran)
                ->first();

            return [
                'siswa'        => $siswa,
                'nilaiMap'     => $nilaiMap,
                'catatan'      => $catatan,
                'pembelajaran' => $pembelajaran,
                'mapelGroups'  => $mapelGroups,
            ];
        });

    return view('cetaksemuaraportwalikelas', compact(
        'siswaDenganData', 'kelas',
        'semester', 'tahunAjaran'
    ));
}

    /* ── Private Helpers ── */

    private function buildRingkasan($siswa, $pembelajaran, $kelasId, $semester, $tahunAjaran): array
    {
        $pIds = $pembelajaran->pluck('id');

        $nilaiMap = DB::table('rapor_guru')
            ->where('siswa_id', $siswa->id)
            ->whereIn('pembelajaran_id', $pIds)
            ->get();

        $nilaiList = $nilaiMap->flatMap(fn($n) => array_filter([
            $n->nilai_pengetahuan  ?? null,
            $n->nilai_keterampilan ?? null,
        ]))->filter();

        $rataRata = $nilaiList->count() ? round($nilaiList->avg(), 2) : null;
        $mapelIsi = $nilaiMap->where('nilai_pengetahuan', '!=', null)->count();

        $catatan = DB::table('catatan_wali_kelas')
            ->where('siswa_id',     $siswa->id)
            ->where('kelas_id',     $kelasId)
            ->where('semester',     $semester)
            ->where('tahun_ajaran', $tahunAjaran)
            ->first();

        return [
            'siswa'       => $siswa,
            'rata_rata'   => $rataRata,
            'predikat'    => $rataRata ? $this->hitungPredikat($rataRata) : '-',
            'mapel_isi'   => $mapelIsi,
            'mapel_total' => $pIds->count(),
            'lengkap'     => $mapelIsi === $pIds->count() && $pIds->count() > 0,
            'total_alpha' => $catatan->alpha_hari ?? 0,
            'total_hadir' => 0,
            'status'      => $catatan->status_naik_kelas ?? null,
            'ada_catatan' => !is_null($catatan),
        ];
    }

    public static function hitungPredikat(float $nilai): string
    {
        return match (true) {
            $nilai >= 93 => 'A',
            $nilai >= 85 => 'A-',
            $nilai >= 80 => 'B+',
            $nilai >= 73 => 'B',
            $nilai >= 65 => 'B-',
            $nilai >= 60 => 'C+',
            $nilai >= 55 => 'C',
            $nilai >= 50 => 'C-',
            $nilai >= 40 => 'D',
            default      => 'E',
        };
    }

    private function groupMapel($pembelajaran): array
{
    $urutanKelompok = [
        'A. Muatan Nasional'         => 1,
        'B. Muatan Kewilayahan'      => 2,
        'C1. Dasar Bidang Keahlian'  => 3,
        'C2. Dasar Program Keahlian' => 4,
        'C3. Kompetensi Keahlian'    => 5,
    ];

    $groups = [];
    foreach ($pembelajaran as $p) {
        $kelompok = $p->mataPelajaran->kelompok ?? 'A. Muatan Nasional';
        $groups[$kelompok][] = $p;
    }

    // Sort groups sesuai urutan resmi
    uksort($groups, function($a, $b) use ($urutanKelompok) {
        $ua = $urutanKelompok[$a] ?? 99;
        $ub = $urutanKelompok[$b] ?? 99;
        return $ua <=> $ub;
    });

    return $groups;
}

    private function hitungPeringkat(int $siswaId, int $kelasId, string $semester, string $tahunAjaran): ?int
    {
        $map = $this->hitungSemuaPeringkat($kelasId, $semester, $tahunAjaran);
        return $map[$siswaId] ?? null;
    }

    private function hitungSemuaPeringkat(int $kelasId, string $semester, string $tahunAjaran): array
    {
        $pIds = Pembelajaran::where('kelas_id', $kelasId)
            ->where('semester', $semester)
            ->where('tahun_ajaran', $tahunAjaran)
            ->pluck('id');

        $siswaIds = Siswa::where('kelas_id', $kelasId)->pluck('id');

        $rataList = $siswaIds->mapWithKeys(function ($id) use ($pIds) {
            $rows = DB::table('rapor_guru')
                ->where('siswa_id', $id)
                ->whereIn('pembelajaran_id', $pIds)
                ->get();

            $vals = $rows->flatMap(fn($n) => array_filter([
                $n->nilai_pengetahuan  ?? null,
                $n->nilai_keterampilan ?? null,
            ]))->filter();

            return [$id => $vals->count() ? $vals->avg() : 0];
        })->sortDesc();

        $peringkat = [];
        $rank = 1;
        foreach ($rataList as $id => $v) {
            $peringkat[$id] = $rank++;
        }
        return $peringkat;
    }
}