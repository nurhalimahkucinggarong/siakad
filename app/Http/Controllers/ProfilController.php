<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class ProfilController extends Controller
{
    public function index()
    {
        return view('profil');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'username' => 'nullable|string|max:255|unique:users,username,' . $id,
            'email'    => 'required|email|unique:users,email,' . $id,
            'password' => 'nullable|string|min:6|confirmed',
            'foto'     => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
        ]);

        $user = Auth::user();

        $data = [
            'name'     => $request->name,
            'username' => $request->username,
            'email'    => $request->email,
        ];

        // Ganti password jika diisi
        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        // Upload foto ke storage/app/public/foto_profil/
        if ($request->hasFile('foto')) {
    $foto     = $request->file('foto');
    $namaFoto = time() . '_' . uniqid() . '.' . $foto->getClientOriginalExtension();
    
    // Buat folder jika belum ada
    if (!Storage::disk('public')->exists('foto_profil')) {
        Storage::disk('public')->makeDirectory('foto_profil');
    }

    // Hapus foto lama
    if ($user->foto) {
        Storage::disk('public')->delete('foto_profil/' . $user->foto);
    }

    // Simpan foto baru
    $foto->storeAs('foto_profil', $namaFoto, 'public');
    $data['foto'] = $namaFoto;
}



        $user->update($data);
        
        return redirect()->route('profil.index')->with('success', 'Profil berhasil diperbarui.');
    }
}