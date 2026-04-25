<?php

namespace App\Http\Controllers;

use App\Models\AbsensiSiswa;
use App\Models\Pembelajaran;
use App\Models\Siswa;
use App\Models\Kelas;
use App\Models\Guru;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class AbsensiSiswaController extends Controller
{
    
    private function getKelasSaya()
    {
        $user = auth()->user();
        if (!$user->hasRole('wali_kelas')) return null;
        return Kelas::where('wali_kelas_id', $user->guru_id)->first();
    }

    private function isWaliMurid(): bool
    {
        return auth()->user()->hasRole('wali_murid');
    }

    private function isKepalaSekolah(): bool
    {
        return auth()->user()->hasRole('kepala_sekolah');
    }

    private function isReadOnly(): bool
    {
        return $this->isWaliMurid() || $this->isKepalaSekolah();
    }

    private function getGuruLogin()
    {
        return Guru::where('email', auth()->user()->email)->first();
    }

    

    // =========================================================================
    // INDEX — daftar pembelajaran (kartu pilih absensi)
    // =========================================================================

    public function index(Request $request)
    {
        $user      = auth()->user();
        $kelasSaya = $this->getKelasSaya();

        $query = Pembelajaran::with(['kelas', 'mataPelajaran', 'guru'])
            ->orderBy('kelas_id');

        if ($user->hasRole('guru')) {
            // Guru hanya lihat pembelajaran yang dia ampu
            $guru = $this->getGuruLogin();
            $query->where('guru_id', $guru?->id);

        } elseif ($kelasSaya) {
            $query->where('kelas_id', $kelasSaya->id);

        } elseif ($this->isWaliMurid()) {
            $anakSiswa = Siswa::find($user->siswa_id);
            if ($anakSiswa) {
                $query->where('kelas_id', $anakSiswa->kelas_id);
            }
        }

        $pembelajaranList = $query->get();

        return view('absensisiswa', compact('pembelajaranList'));
    }

    // =========================================================================
    // FORM — form input absensi per pertemuan
    // =========================================================================

    public function form(Request $request, $pembelajaran_id)
    {
        $pembelajaran = Pembelajaran::with(['kelas', 'mataPelajaran', 'guru'])
            ->findOrFail($pembelajaran_id);

        $user      = auth()->user();
        $kelasSaya = $this->getKelasSaya();

        // Proteksi: guru hanya bisa akses pembelajaran miliknya
        if ($user->hasRole('guru')) {
            $guru = $this->getGuruLogin();
            if ($pembelajaran->guru_id !== $guru?->id) {
                abort(403, 'Anda tidak memiliki akses ke pembelajaran ini.');
            }
        }

        // Proteksi: wali kelas hanya bisa akses kelas yang diampu
        if ($kelasSaya && $pembelajaran->kelas_id !== $kelasSaya->id) {
            abort(403, 'Anda tidak memiliki akses ke kelas ini.');
        }

        // Wali murid: pastikan pembelajaran sesuai kelas anaknya, hanya tampilkan anak sendiri
        if ($this->isWaliMurid()) {
            $anakSiswa = Siswa::find($user->siswa_id);
            if (!$anakSiswa || $pembelajaran->kelas_id !== $anakSiswa->kelas_id) {
                abort(403, 'Anda tidak memiliki akses ke kelas ini.');
            }
            $siswas = Siswa::where('id', $anakSiswa->id)->get();
        } else {
            $siswas = Siswa::where('kelas_id', $pembelajaran->kelas_id)
                ->orderBy('nama_lengkap')
                ->get();
        }

        $pertemuanTerakhir = AbsensiSiswa::where('pembelajaran_id', $pembelajaran_id)
            ->max('pertemuan_ke') ?? 0;

        $pertemuanList = AbsensiSiswa::where('pembelajaran_id', $pembelajaran_id)
            ->select('pertemuan_ke', 'tanggal')
            ->distinct()
            ->orderBy('pertemuan_ke')
            ->get()
            ->unique('pertemuan_ke');

        $pertemuanBaru = $pertemuanTerakhir + 1;
        $tanggal       = $request->get('tanggal', today()->toDateString());
        $pertemuan     = $request->get('pertemuan', $pertemuanBaru);

        $absensiExisting = AbsensiSiswa::where('pembelajaran_id', $pembelajaran_id)
            ->where('pertemuan_ke', $pertemuan)
            ->get()
            ->keyBy('siswa_id');

        return view('absensisiswaform', compact(
            'pembelajaran', 'siswas', 'pertemuanList',
            'pertemuanBaru', 'pertemuan', 'tanggal', 'absensiExisting'
        ));
    }

    // =========================================================================
    // STORE — simpan absensi
    // =========================================================================

    public function store(Request $request)
    {
   
    if (!auth()->user()->hasRole('guru')) {
        abort(403, 'Hanya guru yang dapat menyimpan absensi.');
    }
        $request->validate([
            'pembelajaran_id'    => 'required|exists:pembelajaran,id',
            'pertemuan_ke'       => 'required|integer|min:1',
            'tanggal'            => 'required|date',
            'absensi'            => 'required|array',
            'absensi.*.siswa_id' => 'required|exists:siswa,id',
            'absensi.*.status'   => 'required|in:Hadir,Sakit,Izin,Alpha,Dispensasi',
        ]);

        $pembelajaran = Pembelajaran::findOrFail($request->pembelajaran_id);
        $user         = auth()->user();
        $kelasSaya    = $this->getKelasSaya();

        // Proteksi: guru hanya bisa simpan pembelajaran miliknya
        if ($user->hasRole('guru')) {
            $guru = $this->getGuruLogin();
            if ($pembelajaran->guru_id !== $guru?->id) {
                abort(403, 'Anda tidak memiliki akses ke pembelajaran ini.');
            }
        }

        // Proteksi: wali kelas hanya bisa akses kelas yang diampu
        if ($kelasSaya && $pembelajaran->kelas_id !== $kelasSaya->id) {
            abort(403, 'Anda tidak memiliki akses ke kelas ini.');
        }

        foreach ($request->absensi as $item) {
            AbsensiSiswa::updateOrCreate(
                [
                    'siswa_id'        => $item['siswa_id'],
                    'pembelajaran_id' => $request->pembelajaran_id,
                    'pertemuan_ke'    => $request->pertemuan_ke,
                ],
                [
                    'tanggal'    => $request->tanggal,
                    'status'     => $item['status'],
                    'keterangan' => $item['keterangan'] ?? null,
                ]
            );
        }

        return redirect()
            ->route('absensi.siswa.form', $request->pembelajaran_id)
            ->with('success', "Absensi pertemuan ke-{$request->pertemuan_ke} berhasil disimpan.");
    }

    // =========================================================================
    // REKAP — rekap absensi per pembelajaran
    // =========================================================================

    public function rekap(Request $request)
    {
        $pembelajaran_id = $request->get('pembelajaran_id');
        $user            = auth()->user();
        $kelasSaya       = $this->getKelasSaya();

        $query = Pembelajaran::with(['kelas', 'mataPelajaran', 'guru'])
            ->orderBy('kelas_id');

        if ($user->hasRole('guru')) {
            // Guru hanya lihat pembelajaran yang dia ampu
            $guru = $this->getGuruLogin();
            $query->where('guru_id', $guru?->id);

        } elseif ($kelasSaya) {
            $query->where('kelas_id', $kelasSaya->id);

        } elseif ($this->isWaliMurid()) {
            $anakSiswa = Siswa::find($user->siswa_id);
            if ($anakSiswa) {
                $query->where('kelas_id', $anakSiswa->kelas_id);
            }
        }

        $pembelajaranList = $query->get();

        $pembelajaran = null;
        $siswas       = collect();
        $pertemuans   = collect();

        if ($pembelajaran_id) {
            $pembelajaran = Pembelajaran::with(['kelas', 'mataPelajaran', 'guru'])
                ->findOrFail($pembelajaran_id);

            // Proteksi: guru hanya bisa akses rekap pembelajaran miliknya
            if ($user->hasRole('guru')) {
                $guru = $this->getGuruLogin();
                if ($pembelajaran->guru_id !== $guru?->id) {
                    abort(403, 'Anda tidak memiliki akses ke pembelajaran ini.');
                }
            }

            if ($kelasSaya && $pembelajaran->kelas_id !== $kelasSaya->id) {
                abort(403, 'Anda tidak memiliki akses ke kelas ini.');
            }

            // Wali murid hanya lihat anaknya saja
            if ($this->isWaliMurid()) {
                $siswas = Siswa::where('id', $user->siswa_id)->get();
            } else {
                $siswas = Siswa::where('kelas_id', $pembelajaran->kelas_id)
                    ->orderBy('nama_lengkap')
                    ->get();
            }

            $pertemuans = AbsensiSiswa::where('pembelajaran_id', $pembelajaran_id)
                ->select('pertemuan_ke', 'tanggal')
                ->distinct()
                ->orderBy('pertemuan_ke')
                ->get()
                ->unique('pertemuan_ke');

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

    // =========================================================================
    // EXPORT CSV
    // =========================================================================

    public function exportCsv(Request $request)
    {
        $pembelajaran_id = $request->get('pembelajaran_id');
        $pembelajaran    = Pembelajaran::with(['kelas', 'mataPelajaran'])->findOrFail($pembelajaran_id);

        $user      = auth()->user();
        $kelasSaya = $this->getKelasSaya();

        if ($user->hasRole('guru')) {
            $guru = $this->getGuruLogin();
            if ($pembelajaran->guru_id !== $guru?->id) {
                abort(403, 'Anda tidak memiliki akses ke pembelajaran ini.');
            }
        }

        if ($kelasSaya && $pembelajaran->kelas_id !== $kelasSaya->id) {
            abort(403, 'Anda tidak memiliki akses ke kelas ini.');
        }

        $siswas = Siswa::where('kelas_id', $pembelajaran->kelas_id)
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
                $row     = [$i + 1, $siswa->niss, $siswa->nisn, $siswa->nama_lengkap];
                foreach ($pertemuans as $p) {
                    $a     = $absensi->firstWhere('pertemuan_ke', $p->pertemuan_ke);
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

    // =========================================================================
    // CETAK PDF
    // =========================================================================

    public function cetakNilai(Request $request)
    {
        $pembelajaran_id = $request->pembelajaran_id;
        $pembelajaran    = Pembelajaran::with(['kelas', 'mataPelajaran', 'guru'])
            ->findOrFail($pembelajaran_id);

        $user      = auth()->user();
        $kelasSaya = $this->getKelasSaya();

        if ($user->hasRole('guru')) {
            $guru = $this->getGuruLogin();
            if ($pembelajaran->guru_id !== $guru?->id) {
                abort(403, 'Anda tidak memiliki akses ke pembelajaran ini.');
            }
        }

        if ($kelasSaya && $pembelajaran->kelas_id !== $kelasSaya->id) {
            abort(403, 'Anda tidak memiliki akses ke kelas ini.');
        }

        $pertemuans = AbsensiSiswa::where('pembelajaran_id', $pembelajaran_id)
            ->select('pertemuan_ke', 'tanggal')
            ->distinct()
            ->orderBy('pertemuan_ke')
            ->get();

        $siswas = $pembelajaran->kelas->siswa()
            ->with(['absensiSiswa' => fn($q) =>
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