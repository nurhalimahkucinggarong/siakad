<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pembelajaran;
use App\Models\Kelas;
use App\Models\MataPelajaran;
use App\Models\Guru;

class PembelajaranController extends Controller
{
    /**
     * Ambil kelas milik wali kelas yang login.
     * Return null jika bukan wali_kelas (admin/kepala_sekolah bebas akses).
     */
    private function getKelasSaya()
    {
        $user = auth()->user();
        if ($user->role !== 'wali_kelas') return null;

        return Kelas::where('wali_kelas_id', $user->guru_id)->first();
    }

    public function index(Request $request)
    {
        $kelasSaya = $this->getKelasSaya();

        $query = Pembelajaran::with(['kelas', 'mataPelajaran', 'guru'])
                             ->orderBy('created_at', 'desc');

        // Wali kelas hanya lihat kelasnya sendiri
        if ($kelasSaya) {
            $query->where('kelas_id', $kelasSaya->id);
        } else {
            if ($request->filled('kelas')) {
                $query->where('kelas_id', $request->kelas);
            }
        }

        if ($request->filled('semester')) {
            $query->where('semester', $request->semester);
        }

        $pembelajaran = $query->get();

        $kelasList = $kelasSaya
            ? Kelas::where('id', $kelasSaya->id)->get()
            : Kelas::orderByRaw("FIELD(tingkat,'X','XI','XII')")->orderBy('nama_kelas')->get();

        $kelasByTingkat = $kelasList->groupBy('tingkat')
                          ->map(fn($items) => $items->values())
                          ->toArray();

        $mapelList = MataPelajaran::orderBy('urutan')->orderBy('nama_mapel')->get();
        $guruList  = Guru::orderBy('nama')->get();

        $totalPembelajaran = $kelasSaya
            ? Pembelajaran::where('kelas_id', $kelasSaya->id)->count()
            : Pembelajaran::count();

        $totalKelas = $kelasSaya ? 1 : Kelas::count();
        $totalMapel = MataPelajaran::count();
        $totalGuru  = Guru::count();

        return view('pembelajaran', compact(
            'pembelajaran', 'kelasList', 'mapelList', 'guruList', 'kelasByTingkat',
            'totalPembelajaran', 'totalKelas', 'totalMapel', 'totalGuru'
        ));
    }

    public function create()
    {
        $kelasSaya = $this->getKelasSaya();

        $kelasList = $kelasSaya
            ? Kelas::where('id', $kelasSaya->id)->get()
            : Kelas::orderByRaw("FIELD(tingkat,'X','XI','XII')")->orderBy('nama_kelas')->get();

        $mapelList = MataPelajaran::orderBy('nama_mapel')->get();
        $guruList  = Guru::orderBy('nama')->get();

        return view('pembelajaranform', compact('kelasList', 'mapelList', 'guruList'));
    }

    public function edit(string $id)
    {
        $pembelajaran = Pembelajaran::findOrFail($id);

        // Wali kelas hanya boleh edit kelasnya sendiri
        $kelasSaya = $this->getKelasSaya();
        if ($kelasSaya && $pembelajaran->kelas_id !== $kelasSaya->id) {
            abort(403, 'Anda tidak memiliki akses ke kelas ini.');
        }

        $kelasList = $kelasSaya
            ? Kelas::where('id', $kelasSaya->id)->get()
            : Kelas::orderByRaw("FIELD(tingkat,'X','XI','XII')")->orderBy('nama_kelas')->get();

        $mapelList = MataPelajaran::orderBy('nama_mapel')->get();
        $guruList  = Guru::orderBy('nama')->get();

        return view('pembelajaranform', compact(
            'pembelajaran', 'kelasList', 'mapelList', 'guruList'
        ));
    }

    public function store(Request $request)
    {
        // Wali kelas hanya boleh tambah untuk kelasnya sendiri
        $kelasSaya = $this->getKelasSaya();
        if ($kelasSaya && $request->kelas_id != $kelasSaya->id) {
            abort(403, 'Anda tidak memiliki akses ke kelas ini.');
        }

        $request->validate([
            'kelas_id'          => 'required|exists:kelas,id',
            'mata_pelajaran_id' => 'required|exists:mata_pelajaran,id',
            'guru_id'           => 'required|exists:guru,id',
            'semester'          => 'required|in:ganjil,genap',
            'tahun_ajaran'      => 'nullable|digits:4',
        ], [
            'kelas_id.required'          => 'Pilih kelas terlebih dahulu.',
            'mata_pelajaran_id.required' => 'Pilih mata pelajaran terlebih dahulu.',
            'guru_id.required'           => 'Pilih guru terlebih dahulu.',
        ]);

        $exists = Pembelajaran::where('kelas_id',          $request->kelas_id)
                               ->where('mata_pelajaran_id', $request->mata_pelajaran_id)
                               ->where('guru_id',           $request->guru_id)
                               ->where('semester',          $request->semester)
                               ->exists();

        if ($exists) {
            return back()->withInput()
                         ->with('error', 'Pembelajaran ini sudah terdaftar!');
        }

        Pembelajaran::create($request->only([
            'kelas_id', 'mata_pelajaran_id', 'guru_id',
            'semester', 'tahun_ajaran',
        ]));

        return redirect()->route('pembelajaran.index')
                         ->with('success', 'Pembelajaran berhasil ditambahkan.');
    }

    public function update(Request $request, string $id)
    {
        $pembelajaran = Pembelajaran::findOrFail($id);

        // Wali kelas hanya boleh update kelasnya sendiri
        $kelasSaya = $this->getKelasSaya();
        if ($kelasSaya && $pembelajaran->kelas_id !== $kelasSaya->id) {
            abort(403, 'Anda tidak memiliki akses ke kelas ini.');
        }

        $request->validate([
            'kelas_id'          => 'required|exists:kelas,id',
            'mata_pelajaran_id' => 'required|exists:mata_pelajaran,id',
            'guru_id'           => 'required|exists:guru,id',
            'semester'          => 'required|in:ganjil,genap',
            'tahun_ajaran'      => 'nullable|digits:4',
        ]);

        $pembelajaran->update($request->only([
            'kelas_id', 'mata_pelajaran_id', 'guru_id',
            'semester', 'tahun_ajaran',
        ]));

        return redirect()->route('pembelajaran.index')
                         ->with('success', 'Pembelajaran berhasil diupdate.');
    }

    public function bulk(Request $request)
    {
        $kelasSaya = $this->getKelasSaya();

        $rows    = $request->input('rows', []);
        $saved   = 0;
        $skipped = 0;

        foreach ($rows as $row) {
            if (empty($row['kelas_id']) || empty($row['mata_pelajaran_id']) || empty($row['guru_id'])) {
                continue;
            }

            // Wali kelas hanya boleh bulk untuk kelasnya sendiri
            if ($kelasSaya && $row['kelas_id'] != $kelasSaya->id) {
                $skipped++;
                continue;
            }

            $exists = Pembelajaran::where('kelas_id',          $row['kelas_id'])
                                   ->where('mata_pelajaran_id', $row['mata_pelajaran_id'])
                                   ->where('guru_id',           $row['guru_id'])
                                   ->where('semester',          $row['semester'] ?? 'ganjil')
                                   ->exists();
            if ($exists) {
                $skipped++;
                continue;
            }

            Pembelajaran::create([
                'kelas_id'          => $row['kelas_id'],
                'mata_pelajaran_id' => $row['mata_pelajaran_id'],
                'guru_id'           => $row['guru_id'],
                'semester'          => $row['semester']     ?? 'ganjil',
                'tahun_ajaran'      => $row['tahun_ajaran'] ?? date('Y'),
            ]);

            $saved++;
        }

        return response()->json([
            'success' => true,
            'message' => "$saved pembelajaran berhasil disimpan, $skipped dilewati (sudah ada).",
        ]);
    }

    public function destroy(string $id)
    {
        $pembelajaran = Pembelajaran::findOrFail($id);

        // Wali kelas hanya boleh hapus kelasnya sendiri
        $kelasSaya = $this->getKelasSaya();
        if ($kelasSaya && $pembelajaran->kelas_id !== $kelasSaya->id) {
            abort(403, 'Anda tidak memiliki akses ke kelas ini.');
        }

        $pembelajaran->delete();

        return redirect()->route('pembelajaran.index')
                         ->with('success', 'Pembelajaran berhasil dihapus.');
    }
}