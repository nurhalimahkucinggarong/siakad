<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kelas;
use App\Models\Guru;
use App\Models\Siswa;

class KelasController extends Controller
{
    public function index()
{
    $user = auth()->user();

    $query = Kelas::with('siswa') // ✅ ganti withCount ke with agar blade bisa pakai ->count()
                  ->orderByRaw("FIELD(tingkat,'X','XI','XII')")
                  ->orderBy('nama_kelas');

    if ($user->role === 'wali_kelas') {
        $query->where('wali_kelas_id', $user->guru_id);
    }

    $kelas = $query->get();

    if ($user->role === 'wali_kelas') {
        $kelasIds = $kelas->pluck('id'); // ✅ gunakan $kelas yang sudah difilter, bukan query baru
        $siswa = Siswa::whereIn('kelas_id', $kelasIds)->get();
    } else {
        $siswa = Siswa::all();
    }

    $guru = Guru::orderBy('nama')->get();

    return view('datasiswa', compact('kelas', 'guru', 'siswa'));
}

    public function create()
    {
        $guruList = Guru::orderBy('nama')->get();
        return view('kelas.create', compact('guruList'));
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
        ]);

        $kelas = Kelas::create($request->only([
            'nama_kelas', 'tingkat', 'jurusan',
            'wali_kelas_id', 'tahun_ajaran', 'semester',
        ]));

        return redirect()->route('siswa.index')
                         ->with('success', 'Kelas ' . $kelas->nama_kelas . ' berhasil ditambahkan.');
    }

    public function show(string $id)
    {
        $kelas = Kelas::with(['waliKelas', 'siswa'])->findOrFail($id);

        // 🔐 Proteksi
        if (auth()->user()->role === 'wali_kelas') {
            if ($kelas->wali_kelas_id != auth()->user()->guru_id) {
                abort(403, 'Akses ditolak');
            }
        }

        return view('kelas.show', compact('kelas'));
    }

    public function edit(string $id)
    {
        $kelas = Kelas::findOrFail($id);

        if (auth()->user()->role === 'wali_kelas') {
            if ($kelas->wali_kelas_id != auth()->user()->guru_id) {
                abort(403);
            }
        }

        $guruList = Guru::orderBy('nama')->get();
        return view('kelas.edit', compact('kelas', 'guruList'));
    }

    public function update(Request $request, string $id)
    {
        $kelas = Kelas::findOrFail($id);

        if (auth()->user()->role === 'wali_kelas') {
            if ($kelas->wali_kelas_id != auth()->user()->guru_id) {
                abort(403);
            }
        }

        $request->validate([
            'nama_kelas'    => 'required|unique:kelas,nama_kelas,' . $id,
            'tingkat'       => 'nullable|in:X,XI,XII',
            'jurusan'       => 'nullable|string|max:50',
            'wali_kelas_id' => 'nullable|exists:guru,id',
            'tahun_ajaran'  => 'nullable|digits:4',
            'semester'      => 'required|in:ganjil,genap',
        ]);

        $kelas->update($request->only([
            'nama_kelas', 'tingkat', 'jurusan',
            'wali_kelas_id', 'tahun_ajaran', 'semester',
        ]));

        return redirect()->route('siswa.index')
                         ->with('success', 'Kelas ' . $kelas->nama_kelas . ' berhasil diupdate.');
    }

    public function destroy(string $id)
    {
        $kelas = Kelas::findOrFail($id);

        if (auth()->user()->role === 'wali_kelas') {
            if ($kelas->wali_kelas_id != auth()->user()->guru_id) {
                abort(403);
            }
        }

        $namaKelas = $kelas->nama_kelas;
        $kelas->delete();

        return redirect()->route('siswa.index')
                         ->with('success', 'Kelas ' . $namaKelas . ' berhasil dihapus.');
    }
}