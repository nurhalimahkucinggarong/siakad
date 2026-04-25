<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pembelajaran;
use App\Models\NilaiGuru;
use App\Models\Kelas;
use App\Models\MataPelajaran;
use App\Models\Siswa;
use Barryvdh\DomPDF\Facade\Pdf;

class RaportGuruController extends Controller
{
    private function getKelasSaya()
    {
        $user = auth()->user();
        if ($user->role !== 'wali_kelas') return null;
        return Kelas::where('wali_kelas_id', $user->guru_id)->first();
    }

    public function index(Request $request)
    {
        $user        = auth()->user();
        $isGuru      = $user->hasRole('guru');
        $isWaliMurid = $user->hasRole('wali_murid');
        $kelasSaya   = $this->getKelasSaya();

        $query = Pembelajaran::with(['kelas', 'mataPelajaran', 'guru'])
            ->when($request->semester, fn($q) => $q->where('semester', $request->semester))
            ->orderBy('kelas_id');

        if ($isGuru) {
            $guruLogin = \App\Models\Guru::where('email', $user->email)->first();
            $query->where('guru_id', $guruLogin?->id);

        } elseif ($isWaliMurid) {
            $anakSaya = Siswa::where('id', $user->siswa_id)->first();
            if ($anakSaya) {
                $query->where('kelas_id', $anakSaya->kelas_id);
            } else {
                $query->whereRaw('1=0');
            }

        } elseif ($kelasSaya) {
            $query->where('kelas_id', $kelasSaya->id);

        } else {
            $query->when($request->kelas_id, fn($q) => $q->where('kelas_id', $request->kelas_id));
        }

        $pembelajaranList = $query->get();

        $kelasList = $kelasSaya
            ? Kelas::where('id', $kelasSaya->id)->get()
            : Kelas::orderBy('nama_kelas')->get();

        return view('raportguru', compact('pembelajaranList', 'kelasList'));
    }

    public function inputNilai(Request $request, $pembelajaranId)
    {
        $pembelajaran = Pembelajaran::with(['kelas', 'mataPelajaran', 'guru'])
            ->findOrFail($pembelajaranId);

        $user        = auth()->user();
        $isGuru      = $user->hasRole('guru');
        $isWaliMurid = $user->hasRole('wali_murid');

        if ($isGuru) {
            $guruLogin = \App\Models\Guru::where('email', $user->email)->first();
            if ($pembelajaran->guru_id !== $guruLogin?->id) {
                abort(403, 'Anda tidak memiliki akses ke pembelajaran ini.');
            }
        }

        $semester    = $pembelajaran->semester;
        $tahunAjaran = $pembelajaran->tahun_ajaran;
        $kelasId     = $pembelajaran->kelas_id;
        $mapelId     = $pembelajaran->mata_pelajaran_id;
        $guruId      = $pembelajaran->guru_id;

        if ($isWaliMurid) {
            $siswas = Siswa::where('id', $user->siswa_id)
                ->whereHas('kelas', fn($q) => $q->where('kelas.id', $kelasId))
                ->orderBy('nama_lengkap')
                ->get();

            if ($siswas->isEmpty()) {
                abort(403, 'Anda tidak memiliki anak di kelas ini.');
            }
        } else {
            $siswas = Siswa::whereHas('kelas', fn($q) => $q->where('kelas.id', $kelasId))
                ->orderBy('nama_lengkap')
                ->get();
        }

        $jmlPertemuan = (int) $request->get('pertemuan', 5);

        $nilaiMap = NilaiGuru::where('kelas_id', $kelasId)
            ->where('mapel_id', $mapelId)
            ->where('semester', $semester)
            ->get()
            ->keyBy('siswa_id');

        return view('inputnilai', compact(
            'pembelajaran', 'siswas', 'nilaiMap', 'jmlPertemuan',
            'semester', 'tahunAjaran', 'kelasId', 'mapelId', 'guruId'
        ));
    }

    public function simpan(Request $request)
    {
        if (auth()->user()->hasRole('kepala_sekolah')) {
        abort(403, 'Anda tidak memiliki akses untuk menyimpan nilai.');
    }
        $request->validate([
            'pembelajaran_id' => 'required|exists:pembelajaran,id',
            'nilai'           => 'required|array',
        ]);

        $pembelajaran = Pembelajaran::findOrFail($request->pembelajaran_id);

        $user   = auth()->user();
        $isGuru = $user->hasRole('guru');

        if ($isGuru) {
            $guruLogin = \App\Models\Guru::where('email', $user->email)->first();
            if ($pembelajaran->guru_id !== $guruLogin?->id) {
                abort(403, 'Anda tidak memiliki akses ke pembelajaran ini.');
            }
        }

        // Wali murid tidak boleh simpan nilai
        if ($user->hasRole('wali_murid')) {
            abort(403, 'Anda tidak memiliki akses untuk menyimpan nilai.');
        }

        $kelasId     = $pembelajaran->kelas_id;
        $mapelId     = $pembelajaran->mata_pelajaran_id;
        $guruId      = $pembelajaran->guru_id;
        $semester    = $pembelajaran->semester;
        $tahunAjaran = $pembelajaran->tahun_ajaran;

        foreach ($request->nilai as $siswaId => $data) {
            $pertemuan = $data['pertemuan'] ?? [];
            $vals      = array_filter($pertemuan, fn($v) => $v !== null && $v !== '');
            $rata      = count($vals) > 0 ? round(array_sum($vals) / count($vals), 2) : null;

            $uts = isset($data['uts']) && $data['uts'] !== '' ? (float) $data['uts'] : null;
            $pas = isset($data['pas']) && $data['pas'] !== '' ? (float) $data['pas'] : null;

            $akhir = null;
            if ($rata !== null || $uts !== null || $pas !== null) {
                $akhir = round(
                    ($rata ?? 0) * 0.4 +
                    ($uts  ?? 0) * 0.3 +
                    ($pas  ?? 0) * 0.3,
                    2
                );
            }

            NilaiGuru::updateOrCreate(
                [
                    'siswa_id' => $siswaId,
                    'kelas_id' => $kelasId,
                    'mapel_id' => $mapelId,
                    'semester' => $semester,
                ],
                [
                    'guru_id'         => $guruId,
                    'tahun_ajaran'    => $tahunAjaran,
                    'nilai_pertemuan' => !empty($vals) ? $pertemuan : null,
                    'rata_pertemuan'  => $rata,
                    'nilai_uts'       => $uts,
                    'nilai_pas'       => $pas,
                    'nilai_akhir'     => $akhir,
                ]
            );
        }

        return redirect()
            ->route('raport.guru.input', ['pembelajaran' => $request->pembelajaran_id])
            ->with('success', 'Nilai berhasil disimpan!');
    }

    public function exportPdf(Request $request, $id)
    {
        $pembelajaran = Pembelajaran::with(['kelas', 'mataPelajaran', 'guru'])
            ->findOrFail($id);

        $user        = auth()->user();
        $isWaliMurid = $user->hasRole('wali_murid');
        $kelasSaya   = $this->getKelasSaya();

        if ($kelasSaya && $pembelajaran->kelas_id !== $kelasSaya->id) {
            abort(403, 'Anda tidak memiliki akses ke kelas ini.');
        }

        $semester     = $pembelajaran->semester;
        $tahunAjaran  = $pembelajaran->tahun_ajaran;
        $kelasId      = $pembelajaran->kelas_id;
        $mapelId      = $pembelajaran->mata_pelajaran_id;
        $jmlPertemuan = (int) $request->get('pertemuan', 5);

        if ($isWaliMurid) {
            $siswas = Siswa::where('id', $user->siswa_id)
                ->whereHas('kelas', fn($q) => $q->where('kelas.id', $kelasId))
                ->orderBy('nama_lengkap')
                ->get();

            if ($siswas->isEmpty()) {
                abort(403, 'Anda tidak memiliki anak di kelas ini.');
            }
        } else {
            $siswas = Siswa::whereHas('kelas', fn($q) => $q->where('kelas.id', $kelasId))
                ->orderBy('nama_lengkap')
                ->get();
        }

        $nilaiMap = NilaiGuru::where('kelas_id', $kelasId)
            ->where('mapel_id', $mapelId)
            ->where('semester', $semester)
            ->get()
            ->keyBy('siswa_id');

        $tahunPelajaran = $tahunAjaran ?? '2025 / 2026';

        $pdf = Pdf::loadView('cetaknilaisiswa_guru', compact(
            'pembelajaran', 'siswas', 'nilaiMap', 'jmlPertemuan', 'semester', 'tahunPelajaran'
        ))->setPaper([0, 0, 609.45, 935.43], 'portrait');

        $filename = 'Nilai_'
            . str_replace(' ', '_', $pembelajaran->kelas->nama_kelas ?? 'kelas')
            . '_'
            . str_replace(' ', '_', $pembelajaran->mataPelajaran->nama ?? 'mapel')
            . '_' . $semester . '.pdf';

        return $pdf->download($filename);
    }
}