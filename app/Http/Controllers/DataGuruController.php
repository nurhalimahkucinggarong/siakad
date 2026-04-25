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
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class DataGuruController extends Controller
{
    public function index()
    {
        $guru      = Guru::with('mataPelajaran')->get();
        $kelasList = Kelas::orderBy('nama_kelas')->get();
        return view('dataguru', compact('guru', 'kelasList'));
    }

    public function create()
    {
        $mapelList = MataPelajaran::orderBy('nama_mapel')->get();
        return view('tambahdataguru', compact('mapelList'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode'                => 'required|unique:guru',
            'nama'                => 'required',
            'npyp'                => 'required|unique:guru',
            'email'               => 'required|email|unique:guru',
            'jabatan'             => 'required',
            'alamat'              => 'required',
            'no_telp'             => 'required|unique:guru',
            'jenis_kelamin'       => 'required',
            'tanggal_mulai_kerja' => 'nullable|date',
            'pendidikan'          => 'nullable|string|max:50',
            'tempat_lahir'        => 'nullable|string|max:100',
            'tanggal_lahir'       => 'nullable|date',
            'keterangan'          => 'nullable|string|max:100',
        ]);

        Guru::create([
            'kode'                => $request->kode,
            'nama'                => $request->nama,
            'npyp'                => $request->npyp,
            'email'               => $request->email,
            'jabatan'             => $request->jabatan,
            'alamat'              => $request->alamat,
            'no_telp'             => $request->no_telp,
            'jenis_kelamin'       => $request->jenis_kelamin,
            'tanggal_mulai_kerja' => $request->tanggal_mulai_kerja,
            'pendidikan'          => $request->pendidikan,
            'tempat_lahir'        => $request->tempat_lahir,
            'tanggal_lahir'       => $request->tanggal_lahir,
            'keterangan'          => $request->keterangan,
        ]);

        return redirect()->route('guru.index')
                         ->with('success', 'Data guru berhasil ditambahkan.');
    }

    public function show(string $id)
    {
        $guru      = Guru::with('mataPelajaran')->findOrFail($id);
        $mapelList = MataPelajaran::orderBy('nama_mapel')->get();
        return view('detaildataguru', compact('guru', 'mapelList'));
    }

    public function edit(string $id)
    {
        $guru      = Guru::with('mataPelajaran')->findOrFail($id);
        $mapelList = MataPelajaran::orderBy('nama_mapel')->get();
        return view('editdataguru', compact('guru', 'mapelList'));
    }

    public function update(Request $request, string $id)
    {
        $guru = Guru::findOrFail($id);

        $request->validate([
            'kode'                => 'required|unique:guru,kode,' . $id,
            'nama'                => 'required',
            'npyp'                => 'required|unique:guru,npyp,' . $id,
            'email'               => 'required|email|unique:guru,email,' . $id,
            'mapel_ids'           => 'required|array|min:1',
            'mapel_ids.*'         => 'exists:mata_pelajaran,id',
            'jabatan'             => 'required',
            'alamat'              => 'required',
            'no_telp'             => 'required|unique:guru,no_telp,' . $id,
            'jenis_kelamin'       => 'required',
            'tanggal_mulai_kerja' => 'nullable|date',
            'pendidikan'          => 'nullable|string|max:50',
            'tempat_lahir'        => 'nullable|string|max:100',
            'tanggal_lahir'       => 'nullable|date',
            'keterangan'          => 'nullable|string|max:100',
        ], [
            'mapel_ids.required' => 'Pilih minimal satu mata pelajaran.',
        ]);

        $data = $request->only([
            'kode', 'nama', 'npyp', 'email',
            'jabatan', 'alamat', 'no_telp', 'jenis_kelamin',
            'tanggal_mulai_kerja', 'pendidikan',
            'tempat_lahir', 'tanggal_lahir', 'keterangan',
        ]);

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $guru->update($data);
        $guru->mataPelajaran()->sync($request->mapel_ids);

        return redirect()->route('guru.index')
                         ->with('success', 'Data guru berhasil diupdate!');
    }

    public function destroy(string $id)
    {
        $guru = Guru::findOrFail($id);
        $guru->mataPelajaran()->detach();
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
    $spreadsheet = new Spreadsheet();
    $sheet = $spreadsheet->getActiveSheet();

    $headers = [
        'kode', 'nama', 'password', 'npyp', 'email', 'jabatan',
        'jenis_kelamin', 'pendidikan', 'tempat_lahir', 'tanggal_lahir',
        'tanggal_mulai_kerja', 'alamat', 'no_telp', 'keterangan',
    ];

    foreach ($headers as $col => $header) {
        $sheet->setCellValueByColumnAndRow($col + 1, 1, $header);
    }

    $writer = new Xlsx($spreadsheet);
    $temp = tempnam(sys_get_temp_dir(), 'template_guru_import');
    $writer->save($temp);

    return response()->download($temp, 'template_guru_import.xlsx')->deleteFileAfterSend(true);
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
        $guru = \App\Models\Guru::with('mataPelajaran')->orderBy('nama')->get();
        $pdf  = \Barryvdh\DomPDF\Facade\Pdf::loadView('dataguru-exportpdf', compact('guru'))
                    ->setPaper('a4', 'landscape');

        $pdf->getDomPDF()->set_option('margin_top',    3);
        $pdf->getDomPDF()->set_option('margin_right',  3);
        $pdf->getDomPDF()->set_option('margin_bottom', 3);
        $pdf->getDomPDF()->set_option('margin_left',   3);

        return $pdf->download('data-guru.pdf');
    }
}