<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\Guru;
use App\Models\MataPelajaran;
use App\Models\Kelas;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\GuruExport;
use App\Imports\GuruImport;

class DataGuruController extends Controller
{
    public function index()
    {
        $guru      = Guru::with('mataPelajarans')->get();
        $kelasList = Kelas::orderBy('nama_kelas')->get();
        return view('dataguru', compact('guru', 'kelasList'));
    }

    public function create()
    {
        $mapelList = MataPelajaran::orderBy('nama')->get();
        return view('tambahdataguru', compact('mapelList'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode'          => 'required|unique:guru',
            'nama'          => 'required',
            'password'      => 'required',
            'npyp'          => 'required|unique:guru',
            'email'         => 'required|email|unique:guru',
            'jabatan'       => 'required',
            'alamat'        => 'required',
            'no_telp'       => 'required|unique:guru',
            'jenis_kelamin' => 'required',
        ]);

        Guru::create([
        'kode'          => $request->kode,
        'nama'          => $request->nama,
        'password'      => Hash::make($request->password),
        'npyp'          => $request->npyp,
        'email'         => $request->email,
        'jabatan'       => $request->jabatan,
        'alamat'        => $request->alamat,
        'no_telp'       => $request->no_telp,
        'jenis_kelamin' => $request->jenis_kelamin,
    ]);
        return redirect()->route('guru.index')
                         ->with('success', 'Data guru berhasil ditambahkan.');
    }

    public function show(string $id)
    {
        $guru      = Guru::with('mataPelajarans')->findOrFail($id);
        $mapelList = MataPelajaran::orderBy('nama')->get();
        return view('detaildataguru', compact('guru', 'mapelList'));
    }

    public function edit(string $id)
    {
        $guru      = Guru::with('mataPelajarans')->findOrFail($id);
        $mapelList = MataPelajaran::orderBy('nama')->get();
        return view('editdataguru', compact('guru', 'mapelList'));
    }

    public function update(Request $request, string $id)
{
    $guru = Guru::findOrFail($id);

    $request->validate([
        'kode'          => 'required|unique:guru,kode,' . $id,
        'nama'          => 'required',
        'npyp'          => 'required|unique:guru,npyp,' . $id,
        'email'         => 'required|email|unique:guru,email,' . $id,
        'mapel_ids'     => 'required|array|min:1',
        'mapel_ids.*'   => 'exists:mata_pelajarans,id',
        'jabatan'       => 'required',
        'alamat'        => 'required',
        'no_telp'       => 'required|unique:guru,no_telp,' . $id,
        'jenis_kelamin' => 'required',
    ], [
        'mapel_ids.required' => 'Pilih minimal satu mata pelajaran.',
    ]);

    
    $data = $request->only([
        'kode', 'nama', 'npyp', 'email',
        'jabatan', 'alamat', 'no_telp', 'jenis_kelamin'
    ]);

    if ($request->filled('password')) {
        $data['password'] = Hash::make($request->password);
    }

    $guru->update($data);
    $guru->mataPelajarans()->sync($request->mapel_ids);

    return redirect()->route('guru.index')
                     ->with('success', 'Data guru berhasil diupdate!');
}

    public function destroy(string $id)
    {
        $guru = Guru::findOrFail($id);
        $guru->mataPelajarans()->detach();
        $guru->delete();

        return redirect()->route('guru.index')
                         ->with('success', 'Data guru berhasil dihapus!');
    }

    public function export()
    {
        return Excel::download(new GuruExport, 'data-guru-' . date('Y-m-d') . '.xlsx');
    }

    public function downloadTemplate()
    {
        $path = public_path('templates/template_import_guru.xlsx');
        if (!file_exists($path)) {
            return back()->with('error', 'File template tidak ditemukan.');
        }
        return response()->download($path, 'template_import_guru.xlsx');
    }

    public function import(Request $request)
    {
        $request->validate([
            'file_import' => 'required|mimes:xlsx,xls|max:5120',
        ], [
            'file_import.required' => 'Pilih file Excel terlebih dahulu.',
            'file_import.mimes'    => 'File harus berformat .xlsx atau .xls.',
            'file_import.max'      => 'Ukuran file maksimal 5MB.',
        ]);

        try {
            Excel::import(new GuruImport, $request->file('file_import'));
            return redirect()->route('guru.index')
                             ->with('success', 'Data guru berhasil diimport!');
        } catch (\Maatwebsite\Excel\Validators\ValidationException $e) {
            $errors = [];
            foreach ($e->failures() as $failure) {
                $errors[] = "Baris {$failure->row()}: " . implode(', ', $failure->errors());
            }
            return back()->with('import_errors', $errors);
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal import: ' . $e->getMessage());
        }
    }
    public function exportPdf()
{
    $guru = \App\Models\Guru::with('mataPelajarans')->orderBy('nama')->get();
    $pdf  = \Barryvdh\DomPDF\Facade\Pdf::loadView('dataguru-exportpdf', compact('guru'))
                ->setPaper('a4', 'landscape');

    $pdf->getDomPDF()->set_option('margin_top',    3);
    $pdf->getDomPDF()->set_option('margin_right',  3);
    $pdf->getDomPDF()->set_option('margin_bottom', 3);
    $pdf->getDomPDF()->set_option('margin_left',   3);

    return $pdf->download('data-guru.pdf');
}
}