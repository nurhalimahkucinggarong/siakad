<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Kelas;
use App\Models\Siswa;
use App\Models\Pembelajaran;

class RaporWaliKelasController extends Controller
{
    /* ══════════════════════════════════════════
     |  INDEX — Dashboard wali kelas
     ══════════════════════════════════════════ */
    public function index(Request $request)
    {
        $kelasList = Kelas::orderByRaw("FIELD(tingkat,'X','XI','XII')")
                          ->orderBy('nama_kelas')->get();

        $kelasDipilih   = null;
        $siswaRingkasan = collect();
        $pembelajaran   = collect();
        $statKelas      = [];

        if ($request->filled('kelas_id') && $request->filled('semester') && $request->filled('tahun_ajaran')) {

            $kelasDipilih = Kelas::find($request->kelas_id);

            $pembelajaran = Pembelajaran::with(['mataPelajaran', 'guru'])
                ->where('kelas_id',     $request->kelas_id)
                ->where('semester',     $request->semester)
                ->where('tahun_ajaran', $request->tahun_ajaran)
                ->get();

            // Ambil siswa dari tabel kelas_siswa
            $siswaList = Siswa::whereIn('id', function ($query) use ($request) {
                $query->select('siswa_id')
                      ->from('kelas_siswa')
                      ->where('kelas_id', $request->kelas_id);
            })->orderBy('nama_lengkap')->get();

            $siswaRingkasan = $siswaList->map(fn($s) =>
                $this->buildRingkasan($s, $pembelajaran, $request->kelas_id, $request->semester, $request->tahun_ajaran)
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

        return view('raportwalikelas', compact(
            'kelasList', 'kelasDipilih', 'siswaRingkasan', 'pembelajaran', 'statKelas'
        ));
    }

    /* ══════════════════════════════════════════
     |  SHOW — Detail rekap + form catatan wali
     ══════════════════════════════════════════ */
    public function show(Request $request, int $siswaId)
    {
        $siswa       = Siswa::findOrFail($siswaId);
        $semester    = $request->semester    ?? 'ganjil';
        $tahunAjaran = $request->tahun_ajaran ?? date('Y');

        // Ambil kelas aktif siswa dari tabel kelas_siswa
        $kelasId = DB::table('kelas_siswa')
                     ->where('siswa_id', $siswaId)
                     ->value('kelas_id');

        $pembelajaran = Pembelajaran::with(['mataPelajaran', 'guru'])
            ->where('kelas_id',     $kelasId)
            ->where('semester',     $semester)
            ->where('tahun_ajaran', $tahunAjaran)
            ->get();

        // Nilai dari guru (keyed by mata_pelajaran_id)
        $nilaiMap = DB::table('rapor_guru')
            ->where('siswa_id', $siswaId)
            ->whereIn('pembelajaran_id', $pembelajaran->pluck('id'))
            ->get()->keyBy('mata_pelajaran_id');

        // Catatan wali kelas
        $catatan = DB::table('catatan_wali_kelas')
            ->where('siswa_id',     $siswaId)
            ->where('kelas_id',     $kelasId)
            ->where('semester',     $semester)
            ->where('tahun_ajaran', $tahunAjaran)
            ->first();

        // Ringkasan nilai (rata-rata pengetahuan + keterampilan)
        $nilaiList = $nilaiMap->flatMap(fn($n) => array_filter([
            $n->nilai_pengetahuan ?? null,
            $n->nilai_keterampilan ?? null,
        ]))->filter();
        $rataRata = $nilaiList->count() ? round($nilaiList->avg(), 2) : null;

        // Absensi dari catatan_wali_kelas
        $totalSakit = $catatan->sakit_hari ?? 0;
        $totalIzin  = $catatan->izin_hari  ?? 0;
        $totalAlpha = $catatan->alpha_hari  ?? 0;

        return view('showraportwalikelas', compact(
            'siswa', 'pembelajaran', 'nilaiMap', 'catatan',
            'semester', 'tahunAjaran', 'kelasId',
            'rataRata', 'totalSakit', 'totalIzin', 'totalAlpha'
        ));
    }

    /* ══════════════════════════════════════════
     |  STORE — Simpan catatan wali kelas
     ══════════════════════════════════════════ */
    public function store(Request $request, int $siswaId)
    {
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

        // Ambil kelas aktif siswa dari tabel kelas_siswa
        $kelasId = DB::table('kelas_siswa')
                     ->where('siswa_id', $siswaId)
                     ->value('kelas_id');

        // Simpan catatan wali kelas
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

        // Simpan nilai per mapel ke rapor_guru
        if ($request->has('nilai')) {
            foreach ($request->nilai as $item) {
                $pId  = $item['pembelajaran_id']  ?? null;
                $mpId = $item['mata_pelajaran_id'] ?? null;
                if (!$pId || !$mpId) continue;

                DB::table('rapor_guru')->updateOrInsert(
                    [
                        'siswa_id'        => $siswaId,
                        'pembelajaran_id' => $pId,
                        'mata_pelajaran_id' => $mpId,
                    ],
                    [
                        'kkm'                    => $item['kkm'] ?? 70,
                        'nilai_pengetahuan'       => $item['nilai_pengetahuan'] !== '' ? $item['nilai_pengetahuan'] : null,
                        'predikat_pengetahuan'    => $item['predikat_pengetahuan'] ?? null,
                        'deskripsi_pengetahuan'   => $item['deskripsi_pengetahuan'] ?? null,
                        'nilai_keterampilan'      => $item['nilai_keterampilan'] !== '' ? $item['nilai_keterampilan'] : null,
                        'predikat_keterampilan'   => $item['predikat_keterampilan'] ?? null,
                        'deskripsi_keterampilan'  => $item['deskripsi_keterampilan'] ?? null,
                        'updated_at'              => now(),
                        'created_at'              => now(),
                    ]
                );
            }
        }

        return redirect()
            ->route('raport-wali-kelas.show', $siswaId)
            ->with('success', "Catatan wali kelas {$siswa->nama_lengkap} berhasil disimpan.")
            ->withQuery(['semester' => $request->semester, 'tahun_ajaran' => $request->tahun_ajaran]);
    }

    /* ══════════════════════════════════════════
     |  CETAK — Format mirip raport asli SMK
     ══════════════════════════════════════════ */
    public function cetak(Request $request, int $siswaId)
    {
        $siswa       = Siswa::findOrFail($siswaId);
        $semester    = $request->semester    ?? 'ganjil';
        $tahunAjaran = $request->tahun_ajaran ?? date('Y');

        // Ambil kelas aktif siswa dari tabel kelas_siswa
        $kelasId = DB::table('kelas_siswa')
                     ->where('siswa_id', $siswaId)
                     ->value('kelas_id');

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

    /* ══════════════════════════════════════════
     |  CETAK SEMUA — Bulk cetak satu kelas
     ══════════════════════════════════════════ */
    public function cetakSemua(Request $request)
    {
        $request->validate([
            'kelas_id'     => 'required|exists:kelas,id',
            'semester'     => 'required|in:ganjil,genap',
            'tahun_ajaran' => 'required|digits:4',
        ]);

        $kelas       = Kelas::findOrFail($request->kelas_id);
        $semester    = $request->semester;
        $tahunAjaran = $request->tahun_ajaran;

        $pembelajaran = Pembelajaran::with(['mataPelajaran', 'guru'])
            ->where('kelas_id',     $request->kelas_id)
            ->where('semester',     $semester)
            ->where('tahun_ajaran', $tahunAjaran)
            ->get();

        $mapelGroups  = $this->groupMapel($pembelajaran);
        $peringkatMap = $this->hitungSemuaPeringkat($request->kelas_id, $semester, $tahunAjaran);

        // Ambil siswa dari tabel kelas_siswa
        $dataSiswa = Siswa::whereIn('id', function ($query) use ($request) {
            $query->select('siswa_id')
                  ->from('kelas_siswa')
                  ->where('kelas_id', $request->kelas_id);
        })->orderBy('nama_lengkap')
          ->get()
          ->map(function ($siswa) use ($pembelajaran, $kelas, $semester, $tahunAjaran) {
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

              return compact('siswa', 'nilaiMap', 'catatan');
          });

        return view('cetaksemuaraportwalikelas', compact(
            'dataSiswa', 'pembelajaran', 'kelas', 'mapelGroups',
            'semester', 'tahunAjaran', 'peringkatMap'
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
            $n->nilai_pengetahuan ?? null,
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
        $groups = [];
        foreach ($pembelajaran as $p) {
            $kelompok = $p->mataPelajaran->kelompok ?? 'Muatan Nasional';
            $groups[$kelompok][] = $p;
        }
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

        // Ambil siswa dari tabel kelas_siswa
        $siswaIds = DB::table('kelas_siswa')
                      ->where('kelas_id', $kelasId)
                      ->pluck('siswa_id');

        $rataList = $siswaIds->mapWithKeys(function ($id) use ($pIds) {
            $rows = DB::table('rapor_guru')
                ->where('siswa_id', $id)
                ->whereIn('pembelajaran_id', $pIds)
                ->get();

            $vals = $rows->flatMap(fn($n) => array_filter([
                $n->nilai_pengetahuan ?? null,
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