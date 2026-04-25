<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Siswa;
use App\Models\Kelas;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\SiswaImport;
use App\Exports\SiswaExport;
use App\Exports\SiswaPdfExport;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
class datasiswaController extends Controller
{

    private function cekAksesKeSiswa(Siswa $siswa): void
    {
        $user = auth()->user();
        if ($user->role === 'wali_kelas') {
            $kelasIds = Kelas::where('wali_kelas_id', $user->guru_id)->pluck('id');
            if (!$kelasIds->contains($siswa->kelas_id)) {
                abort(403, 'Anda tidak memiliki akses ke data siswa ini.');
            }
        }
        if ($user->role === 'wali_murid') {
            if ($user->siswa_id !== $siswa->id) {
                abort(403, 'Anda hanya bisa melihat data anak Anda sendiri.');
            }
        }
    }

    public function index(Request $request)
    {
        $user = auth()->user();
        $tab  = $request->tab ?? 'aktif'; // 'aktif' atau 'alumni'

        if ($user->role === 'wali_kelas') {
            $kelasIds = Kelas::where('wali_kelas_id', $user->guru_id)->pluck('id');
            $kelas    = Kelas::with('siswa')->whereIn('id', $kelasIds)->get();

            $siswaList = Siswa::whereIn('kelas_id', $kelasIds)
                ->where('status', $tab)
                ->orderBy('nama_lengkap')->get();

            $totalAktif  = Siswa::whereIn('kelas_id', $kelasIds)->where('status', 'aktif')->count();
            $totalAlumni = Siswa::whereIn('kelas_id', $kelasIds)->where('status', 'alumni')->count();

        } elseif ($user->role === 'wali_murid') {
            $siswaMurid = Siswa::where('id', $user->siswa_id)->get();
            $kelas      = Kelas::with('siswa')->whereIn('id', $siswaMurid->pluck('kelas_id'))->get();

            $siswaList   = $siswaMurid->where('status', $tab)->values();
            $totalAktif  = $siswaMurid->where('status', 'aktif')->count();
            $totalAlumni = $siswaMurid->where('status', 'alumni')->count();

        } else {
            $kelas = Kelas::with('siswa')->get();

            $siswaList = Siswa::where('status', $tab)
                ->orderBy('nama_lengkap')->get();

            $totalAktif  = Siswa::where('status', 'aktif')->count();
            $totalAlumni = Siswa::where('status', 'alumni')->count();
        }

        $guru      = \App\Models\Guru::orderBy('nama')->get();
        $mapelList = \App\Models\MataPelajaran::orderBy('nama_mapel')->get();

        return view('datasiswa', compact(
            'siswaList', 'kelas', 'guru', 'mapelList',
            'tab', 'totalAktif', 'totalAlumni'
        ));
    }

    public function create()
    {
        $kelas = \App\Models\Kelas::all();
        return view('tambahdatasiswa', compact('kelas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'niss'                          => 'required|unique:siswa',
            'nisn'                          => 'required|unique:siswa',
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
            'no_telp'                       => 'required|unique:siswa',
            'tinggal_dengan'                => 'required',
            'jarak_ke_sekolah'              => 'required',
            'golongan_darah'                => 'required',
            'penyakit_yang_pernah_diderita' => 'required',
            'kelainan_jasmani'              => 'required',
            'tinggi_badan'                  => 'required',
            'berat_badan'                   => 'required',
            'tamatan_dari'                  => 'required',
            'tanggal_ijazah'                => 'nullable',
            'nomor_ijazah'                  => 'required|unique:siswa',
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

        Siswa::create([
            'niss'                          => $request->niss,
            'nisn'                          => $request->nisn,
            'nama_lengkap'                  => $request->nama_lengkap,
            'nama_panggilan'                => $request->nama_panggilan,
            'jenis_kelamin'                 => $request->jenis_kelamin,
            'tempat_tanggal_lahir'          => $request->tempat_tanggal_lahir,
            'agama'                         => $request->agama,
            'kewarganegaraan'               => $request->kewarganegaraan,
            'anak_ke'                       => $request->anak_ke,
            'jumlah_saudara_kandung'        => $request->jumlah_saudara_kandung,
            'jumlah_saudara_tiri'           => $request->jumlah_saudara_tiri,
            'jumlah_saudara_angkat'         => $request->jumlah_saudara_angkat,
            'yatim_piatu'                   => $request->yatim_piatu,
            'bahasa_sehari_hari'            => $request->bahasa_sehari_hari,
            'alamat_lengkap'                => $request->alamat_lengkap,
            'no_telp'                       => $request->no_telp,
            'tinggal_dengan'                => $request->tinggal_dengan,
            'jarak_ke_sekolah'              => $request->jarak_ke_sekolah,
            'golongan_darah'                => $request->golongan_darah,
            'penyakit_yang_pernah_diderita' => $request->penyakit_yang_pernah_diderita,
            'kelainan_jasmani'              => $request->kelainan_jasmani,
            'tinggi_badan'                  => $request->tinggi_badan,
            'berat_badan'                   => $request->berat_badan,
            'tamatan_dari'                  => $request->tamatan_dari,
            'tanggal_ijazah'                => $request->tanggal_ijazah,
            'nomor_ijazah'                  => $request->nomor_ijazah,
            'lama_belajar'                  => $request->lama_belajar,
            'dari_sekolah'                  => $request->dari_sekolah,
            'alasan_pindah'                 => $request->alasan_pindah,
            'kelas_id'                      => $request->kelas_id,
            'bidang_keahlian'               => $request->bidang_keahlian,
            'program_keahlian'              => $request->program_keahlian,
            'jurusan'                       => $request->jurusan,
            'tanggal_masuk'                 => $request->tanggal_masuk,
            'bulan_masuk'                   => $request->bulan_masuk,
            'tahun_masuk'                   => $request->tahun_masuk,
            'ayah_nama'                     => $request->ayah_nama,
            'ayah_agama'                    => $request->ayah_agama,
            'ayah_kewarganegaraan'          => $request->ayah_kewarganegaraan,
            'ayah_pendidikan_terakhir'      => $request->ayah_pendidikan_terakhir,
            'ayah_pekerjaan'                => $request->ayah_pekerjaan,
            'ayah_pengeluaran_perbulan'     => $request->ayah_pengeluaran_perbulan,
            'ayah_alamat'                   => $request->ayah_alamat,
            'ayah_no_hp'                    => $request->ayah_no_hp,
            'ayah_status'                   => $request->ayah_status,
            'status'                        => 'aktif',
        ]);

        return redirect()->route('siswa.index')->with('success', 'Data siswa berhasil ditambahkan.');
    }

    public function show(string $id)
    {
        $siswa = Siswa::findOrFail($id);
        $this->cekAksesKeSiswa($siswa);
        $kelas = \App\Models\Kelas::all();
        return view('detailsiswa', compact('siswa', 'kelas'));
    }

    public function edit(string $id)
    {
        $siswa = Siswa::findOrFail($id);
        $this->cekAksesKeSiswa($siswa);
        $kelas = \App\Models\Kelas::all();
        return view('detailsiswa', compact('siswa', 'kelas'));
    }

    public function update(Request $request, string $id)
    {
        $siswa = Siswa::findOrFail($id);
        $this->cekAksesKeSiswa($siswa);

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
            'kelas_id'                      => 'nullable',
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

    /**
     * Pindahkan siswa ke status alumni
     */
    public function luluskan(Request $request, string $id)
    {
        $request->validate([
            'tahun_lulus'      => 'required|digits:4',
            'keterangan_lulus' => 'nullable|string|max:255',
        ]);

        $siswa = Siswa::findOrFail($id);

        $siswa->update([
            'status'           => 'alumni',
            'tahun_lulus'      => $request->tahun_lulus,
            'keterangan_lulus' => $request->keterangan_lulus ?? 'Lulus',
            'kelas_id'         => null, // lepas dari kelas aktif
        ]);

        return redirect()->route('siswa.index', ['tab' => 'aktif'])
            ->with('success', "{$siswa->nama_lengkap} berhasil dipindahkan ke data alumni.");
    }

    /**
     * Aktifkan kembali alumni menjadi siswa aktif
     */
    public function aktifkanKembali(string $id)
    {
        $siswa = Siswa::findOrFail($id);

        $siswa->update([
            'status'           => 'aktif',
            'tahun_lulus'      => null,
            'keterangan_lulus' => null,
        ]);

        return redirect()->route('siswa.index', ['tab' => 'alumni'])
            ->with('success', "{$siswa->nama_lengkap} berhasil diaktifkan kembali sebagai siswa aktif.");
    }

    public function kelasSiswa($kelasId)
    {
        $kelas        = Kelas::findOrFail($kelasId);
        $siswaDiKelas = Siswa::where('kelas_id', $kelas->id)
                             ->where('status', 'aktif')
                             ->orderBy('nama_lengkap')->get();

        $semuaSiswa = Siswa::whereNull('kelas_id')
                           ->where('status', 'aktif')
                           ->orderBy('nama_lengkap')->get();

        return view('datasiswa_kelas', compact('kelas', 'siswaDiKelas', 'semuaSiswa'));
    }

    public function tambahSiswaKelas(Request $request, $kelasId)
    {
        $request->validate([
            'siswa_ids'   => 'required|array',
            'siswa_ids.*' => 'exists:siswa,id',
        ]);

        $kelas = Kelas::findOrFail($kelasId);

        Siswa::whereIn('id', $request->siswa_ids)
             ->update(['kelas_id' => $kelas->id]);

        return redirect()
            ->route('siswa.kelas.show', $kelasId)
            ->with('success', count($request->siswa_ids) . ' siswa berhasil ditambahkan ke kelas ' . $kelas->nama_kelas);
    }

    public function hapusSiswaKelas($kelasId, $siswaId)
    {
        Siswa::where('id', $siswaId)->update(['kelas_id' => null]);

        return redirect()
            ->route('siswa.kelas.show', $kelasId)
            ->with('success', 'Siswa berhasil dikeluarkan dari kelas.');
    }

    public function dashboard()
    {
        $totalSiswa     = Siswa::where('status', 'aktif')->count();
        $totalAlumni    = Siswa::where('status', 'alumni')->count();
        $totalKelas     = Kelas::count();
        $totalLaki      = Siswa::where('jenis_kelamin', 'laki-laki')->where('status', 'aktif')->count();
        $totalPerempuan = Siswa::where('jenis_kelamin', 'perempuan')->where('status', 'aktif')->count();

        $siswaTerbaru  = Siswa::where('status', 'aktif')->latest()->take(8)->get();

        $siswaPerKelas = Siswa::selectRaw('kelas_id, COUNT(*) as total')
                              ->whereNotNull('kelas_id')
                              ->where('status', 'aktif')
                              ->groupBy('kelas_id')
                              ->orderBy('kelas_id')
                              ->get();

        $kelas = Kelas::withCount('siswa')->get();

        return view('dashboard', compact(
            'totalSiswa', 'totalAlumni',
            'totalKelas', 'totalLaki', 'totalPerempuan',
            'siswaTerbaru', 'siswaPerKelas', 'kelas'
        ));
    }

    public function export()
    {
        $filename = 'data-siswa-' . date('Y-m-d') . '.xlsx';
        return Excel::download(new SiswaExport, $filename);
    }

    public function downloadTemplate()
{
    $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
    $sheet = $spreadsheet->getActiveSheet();

    // Baris 1-3 untuk info/judul
    $sheet->setCellValue('A1', 'TEMPLATE IMPORT DATA SISWA');
    $sheet->setCellValue('A2', 'SMKS Al-Muhajirin');
    $sheet->setCellValue('A3', 'Isi data mulai baris ke-5. Jangan ubah baris header (baris 4).');

    // Header di baris ke-4
    $headers = [
        'niss', 'nisn', 'nama_lengkap', 'nama_panggilan', 'jenis_kelamin',
        'tempat_tanggal_lahir', 'agama', 'kewarganegaraan', 'anak_ke',
        'jumlah_saudara_kandung', 'jumlah_saudara_tiri', 'jumlah_saudara_angkat',
        'yatim_piatu', 'bahasa_sehari_hari', 'alamat_lengkap', 'no_telp',
        'tinggal_dengan', 'jarak_ke_sekolah', 'golongan_darah',
        'penyakit_yang_pernah_diderita', 'kelainan_jasmani', 'tinggi_badan',
        'berat_badan', 'tamatan_dari', 'tanggal_ijazah', 'nomor_ijazah',
        'lama_belajar', 'dari_sekolah', 'alasan_pindah', 'di_kelas',
        'bidang_keahlian', 'program_keahlian', 'jurusan', 'tanggal_masuk',
        'bulan_masuk', 'tahun_masuk', 'ayah_nama', 'ayah_agama',
        'ayah_kewarganegaraan', 'ayah_pendidikan_terakhir', 'ayah_pekerjaan',
        'ayah_pengeluaran_perbulan', 'ayah_alamat', 'ayah_no_hp', 'ayah_status',
    ];

    foreach ($headers as $col => $header) {
        $sheet->setCellValueByColumnAndRow($col + 1, 4, $header);
    }

    $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
    $temp = tempnam(sys_get_temp_dir(), 'template_import_siswa');
    $writer->save($temp);

    return response()->download($temp, 'template_import_siswa.xlsx')->deleteFileAfterSend(true);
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

    public function exportPdf()
    {
        return (new SiswaPdfExport())->download();
    }

    public function exportPdfSingle(Siswa $siswa)
    {
        return (new SiswaPdfExport())->downloadSingle($siswa);
    }
}