<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\MataPelajaran; // ← pastikan ada

class MataPelajaranController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'nama'           => 'required|string|max:255',
            'kode'           => 'nullable|string|max:20',
            'kelompok'       => 'nullable|string',
            'kkm'            => 'nullable|integer',
            'jam_per_minggu' => 'nullable|integer',
            
        ]);

        $mapel = MataPelajaran::create([
            'nama'           => $request->nama,
            'kode'           => $request->kode ?? 'MP-' . time(),
            'kelompok'       => $request->kelompok,
            'kkm'            => $request->kkm ?? 70,
            'jam_per_minggu' => $request->jam_per_minggu ?? 2,
            'guru_id'        => $request->guru_id ?: null,
        ]);

        // Jika dipanggil dari AJAX (modal pembelajaran)
        if ($request->header('Accept') === 'application/json' || $request->ajax()) {
            return response()->json([
                'success' => true,
                'mapel'   => [
                    'id'   => $mapel->id,
                    'nama' => $mapel->nama,
                ],
            ]);
        }

        
        $redirect = $request->input('_redirect', route('mapel.index'));
        return redirect($redirect)->with('success', 'Mata pelajaran berhasil ditambahkan.');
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