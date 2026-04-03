<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Siswa;
use App\Models\Kelas;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\SiswaImport;
use App\Exports\SiswaExport;
use App\Exports\SiswaPdfExport;
class datasiswaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
        public function index()
{
    $siswa = Siswa::all();
    $kelas = Kelas::with('siswas')->get();
    return view('datasiswa', compact('siswa', 'kelas'));
}
    

    /**
     * Show the form for creating a new resource.
     */
    public function create()
{
    $kelas = \App\Models\Kelas::all();
    return view('tambahdatasiswa', compact('kelas'));
}

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
        'niss'                        => 'required|unique:siswa',
        'nisn'                        => 'required|unique:siswa',
        'nama_lengkap'                => 'required',
        'nama_panggilan'              => 'required',
        'jenis_kelamin'               => 'required',
        'tempat_tanggal_lahir'        => 'required',
        'agama'                       => 'required',
        'kewarganegaraan'             => 'required',
        'anak_ke'                     => 'required',
        'jumlah_saudara_kandung'      => 'required',
        'jumlah_saudara_tiri'         => 'required',
        'jumlah_saudara_angkat'       => 'required',
        'yatim_piatu'                 => 'required',
        'bahasa_sehari_hari'          => 'required',
        'alamat_lengkap'              => 'required',
        'no_telp'                     => 'required|unique:siswa',
        'tinggal_dengan'              => 'required',
        'jarak_ke_sekolah'            => 'required',
        'golongan_darah'              => 'required',
        'penyakit_yang_pernah_diderita' => 'required',
        'kelainan_jasmani'            => 'required',
        'tinggi_badan'                => 'required',
        'berat_badan'                 => 'required',
        'tamatan_dari'                => 'required',
        'tanggal_ijazah'              => 'nullable',
        'nomor_ijazah'                => 'required|unique:siswa',
        'lama_belajar'                => 'required',
        'dari_sekolah'                => 'nullable',
        'alasan_pindah'               => 'nullable',
        'di_kelas'                    => 'required',
        'bidang_keahlian'             => 'required',
        'program_keahlian'            => 'required',
        'jurusan'                     => 'required',
        'tanggal_masuk'               => 'required',
        'bulan_masuk'                 => 'required',
        'tahun_masuk'                 => 'required',
        // Ayah Kandung
        'ayah_nama'                 => 'nullable',
        'ayah_agama'                => 'nullable',
        'ayah_kewarganegaraan'      => 'nullable',
        'ayah_pendidikan_terakhir'  => 'nullable',
        'ayah_pekerjaan'            => 'nullable',
        'ayah_pengeluaran_perbulan' => 'nullable',
        'ayah_alamat'               => 'nullable',
        'ayah_no_hp'                => 'nullable',
        'ayah_status'               => 'required|in:Masih Hidup,Meninggal',

        ]);

        // Simpan data siswa ke database
        Siswa::create([
            'niss' => $request->niss,
            'nisn' => $request->nisn,
            'nama_lengkap' => $request->nama_lengkap,
            'nama_panggilan' => $request->nama_panggilan,
            'jenis_kelamin' => $request->jenis_kelamin, 
            'tempat_tanggal_lahir' => $request->tempat_tanggal_lahir,
            'agama' => $request->agama,
            'kewarganegaraan' => $request->kewarganegaraan,
            'anak_ke' => $request->anak_ke,
            'jumlah_saudara_kandung' => $request->jumlah_saudara_kandung,
            'jumlah_saudara_tiri' => $request->jumlah_saudara_tiri,
            'jumlah_saudara_angkat' => $request->jumlah_saudara_angkat,
            'yatim_piatu' => $request->yatim_piatu,
            'bahasa_sehari_hari' => $request->bahasa_sehari_hari,
            'alamat_lengkap' => $request->alamat_lengkap,
            'no_telp' => $request->no_telp,
            'tinggal_dengan' => $request->tinggal_dengan,
            'jarak_ke_sekolah' => $request->jarak_ke_sekolah,
            'golongan_darah' => $request->golongan_darah,
            'penyakit_yang_pernah_diderita' => $request->penyakit_yang_pernah_diderita,
            'kelainan_jasmani' => $request->kelainan_jasmani,
            'tinggi_badan' => $request->tinggi_badan,
            'berat_badan' => $request->berat_badan,
            'tamatan_dari' => $request->tamatan_dari,
            'tanggal_ijazah' => $request->tanggal_ijazah,
            'nomor_ijazah' => $request->nomor_ijazah,
            'lama_belajar' => $request->lama_belajar,
            'dari_sekolah' => $request->dari_sekolah,
            'alasan_pindah' => $request->alasan_pindah,
            'di_kelas' => $request->di_kelas,
            'bidang_keahlian' => $request->bidang_keahlian,
            'program_keahlian' => $request->program_keahlian,
            'jurusan' => $request->jurusan,
            'tanggal_masuk' => $request->tanggal_masuk,
            'bulan_masuk' => $request->bulan_masuk,
            'tahun_masuk' => $request->tahun_masuk,
            // Ayah Kandung
            'ayah_nama'                 => $request->ayah_nama,
            'ayah_agama'                => $request->ayah_agama,
            'ayah_kewarganegaraan'      => $request->ayah_kewarganegaraan,
            'ayah_pendidikan_terakhir'  => $request->ayah_pendidikan_terakhir,
            'ayah_pekerjaan'            => $request->ayah_pekerjaan,
            'ayah_pengeluaran_perbulan' => $request->ayah_pengeluaran_perbulan,
            'ayah_alamat'               => $request->ayah_alamat,
            'ayah_no_hp'                => $request->ayah_no_hp,
            'ayah_status'               => $request->ayah_status,
 ]);
        return redirect()->route('siswa.index')->with('success', 'Data siswa berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
{
    $siswa = Siswa::findOrFail($id);
    $kelas = \App\Models\Kelas::all();
    return view('detailsiswa', compact('siswa', 'kelas'));
}

public function edit(string $id)
{
    $siswa = Siswa::findOrFail($id);
    $kelas = \App\Models\Kelas::all();
    return view('detailsiswa', compact('siswa', 'kelas'));
}

public function update(Request $request, string $id)
{
    $siswa = Siswa::findOrFail($id);

    $request->validate([
        'niss'                          => 'required|unique:siswa,niss,' . $id,
        'nisn'                          => 'required|unique:siswa,nisn,' . $id,
        'nama_lengkap'                  => 'required',
        'nama_panggilan'                => 'required',
        'jenis_kelamin'                 => 'required',
        'tempat_tanggal_lahir'          => 'required',
        'agama'                         => 'required',
        'kewarganegaraan'               => 'required',
        'anak_ke'                       => 'required',
        'jumlah_saudara_kandung'        => 'required',
        'jumlah_saudara_tiri'           => 'required',
        'jumlah_saudara_angkat'         => 'required',
        'yatim_piatu'                   => 'required',
        'bahasa_sehari_hari'            => 'required',
        'alamat_lengkap'                => 'required',
        'no_telp'                       => 'required|unique:siswa,no_telp,' . $id,
        'tinggal_dengan'                => 'required',
        'jarak_ke_sekolah'              => 'required',
        'golongan_darah'                => 'required',
        'penyakit_yang_pernah_diderita' => 'required',
        'kelainan_jasmani'              => 'required',
        'tinggi_badan'                  => 'required',
        'berat_badan'                   => 'required',
        'tamatan_dari'                  => 'required',
        'tanggal_ijazah'                => 'nullable',
        'nomor_ijazah'                  => 'required|unique:siswa,nomor_ijazah,' . $id,
        'lama_belajar'                  => 'required',
        'dari_sekolah'                  => 'nullable',
        'alasan_pindah'                 => 'nullable',
        'di_kelas'                      => 'required',
        'bidang_keahlian'               => 'required',
        'program_keahlian'              => 'required',
        'jurusan'                       => 'required',
        'tanggal_masuk'                 => 'required',
        'bulan_masuk'                   => 'required',
        'tahun_masuk'                   => 'required',
        'ayah_nama'                     => 'nullable',
        'ayah_agama'                    => 'nullable',
        'ayah_kewarganegaraan'          => 'nullable',
        'ayah_pendidikan_terakhir'      => 'nullable',
        'ayah_pekerjaan'                => 'nullable',
        'ayah_pengeluaran_perbulan'     => 'nullable',
        'ayah_alamat'                   => 'nullable',
        'ayah_no_hp'                    => 'nullable',
        'ayah_status'                   => 'required|in:Masih Hidup,Meninggal',
    ]);

    $siswa->update($request->all());

    return redirect()->route('siswa.show', $id)->with('success', 'Data siswa berhasil diupdate!');
}

public function destroy(string $id)
{
    Siswa::findOrFail($id)->delete();
    return redirect()->route('siswa.index')->with('success', 'Data siswa berhasil dihapus!');
}

    public function kelasSiswa($kelasId)
{
    $kelas        = Kelas::findOrFail($kelasId);
    $siswaDiKelas = Siswa::where('di_kelas', $kelas->nama_kelas)
                         ->orderBy('nama_lengkap')->get();

    // Siswa yang belum masuk kelas manapun
    $semuaSiswa   = Siswa::whereNull('di_kelas')
                         ->orderBy('nama_lengkap')->get();

    return view('datasiswa-kelas', compact('kelas', 'siswaDiKelas', 'semuaSiswa'));
}

    public function tambahSiswaKelas(Request $request, $kelasId)
{
    $request->validate([
        'siswa_ids'   => 'required|array',
        'siswa_ids.*' => 'exists:siswa,id',
    ]);

    $kelas = Kelas::findOrFail($kelasId);

    Siswa::whereIn('id', $request->siswa_ids)
         ->update(['di_kelas' => $kelas->nama_kelas]);

    return redirect()
        ->route('siswa.kelas.show', $kelasId)
        ->with('success', count($request->siswa_ids) . ' siswa berhasil ditambahkan ke kelas ' . $kelas->nama_kelas);
}

    public function hapusSiswaKelas($kelasId, $siswaId)
{
    Siswa::where('id', $siswaId)->update(['di_kelas' => null]);

    return redirect()
        ->route('siswa.kelas.show', $kelasId)
        ->with('success', 'Siswa berhasil dikeluarkan dari kelas.');
}
public function dashboard()
{
    $totalSiswa     = Siswa::count();
    $totalKelas     = Kelas::count();
    $totalLaki      = Siswa::where('jenis_kelamin', 'laki-laki')->count();
    $totalPerempuan = Siswa::where('jenis_kelamin', 'perempuan')->count();
 
    // 8 siswa terbaru berdasarkan created_at
    $siswasTerbaru  = Siswa::latest()->take(8)->get();
 
    // Jumlah siswa per kelas untuk grafik
    $siswaPerKelas  = Siswa::selectRaw('di_kelas, COUNT(*) as total')
                           ->whereNotNull('di_kelas')
                           ->groupBy('di_kelas')
                           ->orderBy('di_kelas')
                           ->get();
 
    // Daftar kelas beserta jumlah siswa-nya
    $kelas = Kelas::withCount('siswas')->get();
 
    return view('dashboard', compact(
        'totalSiswa',
        'totalKelas',
        'totalLaki',
        'totalPerempuan',
        'siswasTerbaru',
        'siswaPerKelas',
        'kelas'
    ));
}
// ── Export ke Excel ──────────────────────────────────────────────────
    public function export()
    {
        $filename = 'data-siswa-' . date('Y-m-d') . '.xlsx';
        return Excel::download(new SiswaExport, $filename);
    }
 
    // ── Download Template Import ─────────────────────────────────────────
    public function downloadTemplate()
    {
        $path = public_path('templates/template_import_siswa.xlsx');
        if (!file_exists($path)) {
            return back()->with('error', 'File template tidak ditemukan.');
        }
        return response()->download($path, 'template_import_siswa.xlsx');
    }
 
    // ── Import dari Excel ────────────────────────────────────────────────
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
            Excel::import(new SiswaImport, $request->file('file_import'));
            return redirect()->route('siswa.index')
                             ->with('success', 'Data siswa berhasil diimport!');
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
    // Export semua siswa
    public function exportPdf()
    {
        return (new SiswaPdfExport())->download();
    }

    // Export 1 siswa
    public function exportPdfSingle(Siswa $siswa)
    {
        return (new SiswaPdfExport())->downloadSingle($siswa);
    }
}
