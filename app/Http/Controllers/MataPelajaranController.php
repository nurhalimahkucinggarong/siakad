<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\MataPelajaran;

class MataPelajaranController extends Controller
{
    public function index()
    {
        $mapel = MataPelajaran::orderBy('nama_mapel')->get(); 
        return view('matapelajaran.index', compact('mapel'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama'           => 'required|string|max:255',
            'kode'           => 'nullable|string|max:20',
            'kelompok'       => 'nullable|string',
            'kkm'            => 'nullable|integer',
            'jam_per_minggu' => 'nullable|integer',
        ]);

        $urutan = match($request->kelompok) {
            'A. Muatan Nasional'         => 1,
            'B. Muatan Kewilayahan'      => 2,
            'C1. Dasar Bidang Keahlian'  => 3,
            'C2. Dasar Program Keahlian' => 4,
            'C3. Kompetensi Keahlian'    => 5,
            default                      => 0,
        };

        $mapel = MataPelajaran::create([
            'nama_mapel'     => $request->nama,
            'kode'           => $request->kode ?? 'MP-' . time(),
            'kelompok'       => $request->kelompok,
            'urutan'         => $urutan,
            'kkm'            => $request->kkm ?? 70,
            'jam_per_minggu' => $request->jam_per_minggu ?? 2,
            'guru_id'        => $request->guru_id ?: null,
        ]);

        if ($request->header('Accept') === 'application/json' || $request->ajax()) {
            return response()->json([
                'success' => true,
                'mapel'   => [
                    'id'   => $mapel->id,
                    'nama' => $mapel->nama_mapel, 
                ],
            ]);
        }

        $redirect = $request->input('_redirect', route('mapel.index'));
        return redirect($redirect)->with('success', 'Mata pelajaran berhasil ditambahkan.');
    }

    public function edit(MataPelajaran $mapel)
    {
        return view('matapelajaran.edit', compact('mapel'));
    }

    public function update(Request $request, MataPelajaran $mapel)
    {
        $request->validate([
            'nama'           => 'required|string|max:255',
            'kode'           => 'nullable|string|max:20',
            'kelompok'       => 'nullable|string',
            'kkm'            => 'nullable|integer',
            'jam_per_minggu' => 'nullable|integer',
        ]);

        $mapel->update([
            'nama_mapel'     => $request->nama, 
            'kode'           => $request->kode,
            'kelompok'       => $request->kelompok,
            'kkm'            => $request->kkm,
            'jam_per_minggu' => $request->jam_per_minggu,
            'guru_id'        => $request->guru_id ?: null,
        ]);

        if ($request->expectsJson()) {
            return response()->json(['success' => true, 'mapel' => $mapel]);
        }

        return redirect()->route('mapel.index')->with('success', 'Mata pelajaran berhasil diupdate.');
    }

    public function destroy(Request $request, MataPelajaran $mapel)
    {
        $mapel->delete();

        if ($request->expectsJson() || $request->header('Accept') === 'application/json') {
            return response()->json(['success' => true]);
        }

        return redirect()->back()->with('success', 'Mata pelajaran berhasil dihapus.');
    }
}