<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pembelajaran;
use App\Models\Kelas;
use App\Models\MataPelajaran;
use App\Models\Guru;

class PembelajaranController extends Controller
{
public function index(Request $request)
{
    $query = Pembelajaran::with(['kelas', 'mataPelajaran', 'guru'])
                         ->orderBy('created_at', 'desc');

    if ($request->filled('kelas')) {
        $query->where('kelas_id', $request->kelas);
    }

    if ($request->filled('semester')) {
        $query->where('semester', $request->semester);
    }

    $pembelajaran = $query->get();

    $kelasList = Kelas::orderByRaw("FIELD(tingkat,'X','XI','XII')")
                      ->orderBy('nama_kelas')->get();

    $kelasByTingkat = Kelas::orderBy('nama_kelas')->get()
                      ->groupBy('tingkat')
                      ->map(fn($items) => $items->values())
                      ->toArray();

    $mapelList = MataPelajaran::orderBy('nama')->get();
    $guruList  = Guru::orderBy('nama')->get();

    $totalPembelajaran = Pembelajaran::count();
    $totalKelas        = Kelas::count();
    $totalMapel        = MataPelajaran::count();
    $totalGuru         = Guru::count();

    return view('pembelajaran', compact(
        'pembelajaran', 'kelasList', 'mapelList', 'guruList', 'kelasByTingkat',
        'totalPembelajaran', 'totalKelas', 'totalMapel', 'totalGuru'
    ));
}
    public function create()
    {
        $kelasList = Kelas::orderByRaw("FIELD(tingkat,'X','XI','XII')")
                          ->orderBy('nama_kelas')->get();
        $mapelList = MataPelajaran::orderBy('nama')->get();
        $guruList  = Guru::orderBy('nama')->get();

        return view('pembelajaranform', compact('kelasList', 'mapelList', 'guruList'));
    }

    public function edit(string $id)
    {
        $pembelajaran = Pembelajaran::findOrFail($id);
        $kelasList    = Kelas::orderByRaw("FIELD(tingkat,'X','XI','XII')")
                             ->orderBy('nama_kelas')->get();
        $mapelList    = MataPelajaran::orderBy('nama')->get();
        $guruList     = Guru::orderBy('nama')->get();

        return view('pembelajaranform', compact(
            'pembelajaran', 'kelasList', 'mapelList', 'guruList'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'kelas_id'          => 'required|exists:kelas,id',
            'mata_pelajaran_id' => 'required|exists:mata_pelajarans,id',
            'guru_id'           => 'required|exists:guru,id',
            'semester'          => 'required|in:ganjil,genap',
            'tahun_ajaran'      => 'nullable|digits:4',
        ], [
            'kelas_id.required'          => 'Pilih kelas terlebih dahulu.',
            'mata_pelajaran_id.required' => 'Pilih mata pelajaran terlebih dahulu.',
            'guru_id.required'           => 'Pilih guru terlebih dahulu.',
        ]);

        // Cek duplikasi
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

        $request->validate([
            'kelas_id'          => 'required|exists:kelas,id',
            'mata_pelajaran_id' => 'required|exists:mata_pelajarans,id',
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
        $rows    = $request->input('rows', []);
        $saved   = 0;
        $skipped = 0;

        foreach ($rows as $row) {
            // Skip jika data tidak lengkap
            if (empty($row['kelas_id']) || empty($row['mata_pelajaran_id']) || empty($row['guru_id'])) {
                continue;
            }

            // Skip jika sudah ada (tidak overwrite)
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
                'semester'          => $row['semester']    ?? 'ganjil',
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
        Pembelajaran::findOrFail($id)->delete();

        return redirect()->route('pembelajaran.index')
                         ->with('success', 'Pembelajaran berhasil dihapus.');
    }
}