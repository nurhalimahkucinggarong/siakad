<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kelas;
use App\Models\Guru;
use App\Models\MataPelajaran;

class KelasController extends Controller
{
    public function index()
    {
        $kelas = Kelas::with(['waliKelas', 'mataPelajarans'])
                      ->withCount('siswas')
                      ->orderByRaw("FIELD(tingkat,'X','XI','XII')")
                      ->orderBy('nama_kelas')
                      ->get();

        return view('kelas.index', compact('kelas'));
    }

    public function create()
    {
        $guruList  = Guru::orderBy('nama')->get();
        $mapelList = MataPelajaran::orderBy('nama')->get();

        return view('kelas.create', compact('guruList', 'mapelList'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_kelas'    => 'required|unique:kelas,nama_kelas',
            'tingkat'       => 'nullable|in:X,XI,XII',
            'jurusan'       => 'nullable|string|max:50',
            'wali_kelas_id' => 'nullable|exists:guru,id',
            'tahun_ajaran'  => 'nullable|digits:4',
            'semester'      => 'required|in:ganjil,genap',
            'mapel_ids'     => 'nullable|array',
            'mapel_ids.*'   => 'exists:mata_pelajarans,id',
        ], [
            'nama_kelas.required' => 'Nama kelas wajib diisi.',
            'nama_kelas.unique'   => 'Nama kelas sudah ada.',
        ]);

        $kelas = Kelas::create($request->only([
            'nama_kelas', 'tingkat', 'jurusan',
            'wali_kelas_id', 'tahun_ajaran', 'semester',
        ]));

        // Simpan relasi mata pelajaran ke pivot
        if ($request->filled('mapel_ids')) {
            $kelas->mataPelajarans()->sync($request->mapel_ids);
        }

        return redirect()->route('kelas.index')
                         ->with('success', 'Kelas ' . $kelas->nama_kelas . ' berhasil ditambahkan.');
    }

    public function show(string $id)
    {
        $kelas = Kelas::with(['waliKelas', 'mataPelajarans', 'siswas'])
                      ->findOrFail($id);

        return view('kelas.show', compact('kelas'));
    }

    public function edit(string $id)
    {
        $kelas     = Kelas::with('mataPelajarans')->findOrFail($id);
        $guruList  = Guru::orderBy('nama')->get();
        $mapelList = MataPelajaran::orderBy('nama')->get();

        return view('kelas.edit', compact('kelas', 'guruList', 'mapelList'));
    }

    public function update(Request $request, string $id)
    {
        $kelas = Kelas::findOrFail($id);

        $request->validate([
            'nama_kelas'    => 'required|unique:kelas,nama_kelas,' . $id,
            'tingkat'       => 'nullable|in:X,XI,XII',
            'jurusan'       => 'nullable|string|max:50',
            'wali_kelas_id' => 'nullable|exists:guru,id',
            'tahun_ajaran'  => 'nullable|digits:4',
            'semester'      => 'required|in:ganjil,genap',
            'mapel_ids'     => 'nullable|array',
            'mapel_ids.*'   => 'exists:mata_pelajarans,id',
        ]);

        $kelas->update($request->only([
            'nama_kelas', 'tingkat', 'jurusan',
            'wali_kelas_id', 'tahun_ajaran', 'semester',
        ]));

        // Sync mata pelajaran (hapus lama, tambah baru)
        $kelas->mataPelajarans()->sync($request->mapel_ids ?? []);

        return redirect()->route('kelas.index')
                         ->with('success', 'Kelas ' . $kelas->nama_kelas . ' berhasil diupdate.');
    }

    public function destroy(string $id)
    {
        $kelas = Kelas::findOrFail($id);
        $kelas->mataPelajarans()->detach();
        $kelas->delete();

        return redirect()->route('kelas.index')
                         ->with('success', 'Kelas berhasil dihapus.');
    }
}