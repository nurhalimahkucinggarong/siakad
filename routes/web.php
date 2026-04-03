<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfilController;
use App\Http\Controllers\AbsensiSiswaController;
use App\Http\Controllers\AbsensiGuruController;
use App\Http\Controllers\JadwalKelasController;
use App\Http\Controllers\DataGuruController;
use App\Http\Controllers\DataSiswaController;
use App\Http\Controllers\RaportController;
use App\Http\Controllers\RekapitulasiController;
use App\Http\Controllers\RaportGuruController;
use App\Http\Controllers\PembelajaranController;
use App\Http\Controllers\MataPelajaranController;
use App\Http\Controllers\RaporWaliKelasController;
use App\Http\Controllers\AktivitasController;
use App\Http\Controllers\KelasController;

/*
|--------------------------------------------------------------------------
| ROOT
|--------------------------------------------------------------------------
*/
Route::get('/', fn () => redirect()->route('login'));

/*
|--------------------------------------------------------------------------
| GUEST
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('/login',  [LoginController::class, 'index'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->name('login.post');
});

/*
|--------------------------------------------------------------------------
| AUTH
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {

    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard.index');
    Route::get('/aktivitas', [AktivitasController::class, 'index'])->name('aktivitas.index');

    // Profil
    Route::get('/profil',        [ProfilController::class, 'index'])->name('profil.index');
    Route::put('/profil/{id}',   [ProfilController::class, 'update'])->name('profil.update');

    // Data Siswa
    Route::get('/siswa/export',            [DataSiswaController::class, 'export'])->name('siswa.export');
    Route::get('/siswa/template-download', [DataSiswaController::class, 'downloadTemplate'])->name('siswa.template.download');
    Route::post('/siswa/import',           [DataSiswaController::class, 'import'])->name('siswa.import');
    Route::resource('siswa', DataSiswaController::class);

    Route::prefix('siswa/kelas')->name('siswa.kelas.')->group(function () {
        Route::get('/{kelas}',            [DataSiswaController::class, 'kelasSiswa'])->name('show');
        Route::post('/{kelas}/tambah',    [DataSiswaController::class, 'tambahSiswaKelas'])->name('tambah');
        Route::delete('/{kelas}/{siswa}', [DataSiswaController::class, 'hapusSiswaKelas'])->name('hapus');
    });

    // Data Kelas
    Route::resource('kelas', KelasController::class);

    // Mata Pelajaran & Pembelajaran
    Route::resource('mapel', MataPelajaranController::class);
    Route::post('pembelajaran/bulk', [PembelajaranController::class, 'bulk'])->name('pembelajaran.bulk');
    Route::resource('pembelajaran', PembelajaranController::class);
    
    
    // Data Guru
    Route::get('/guru/export',            [DataGuruController::class, 'export'])->name('guru.export');
    Route::get('/guru/template-download', [DataGuruController::class, 'downloadTemplate'])->name('guru.template.download');
    Route::post('/guru/import',           [DataGuruController::class, 'import'])->name('guru.import');
    Route::get('/dataguru-exportpdf',     [DataGuruController::class, 'exportPdf'])->name('export.pdf');
    Route::get('/siswa/export/pdf',        [DataSiswaController::class, 'exportPdf'])->name('siswa.export.pdf');
    Route::get('/siswa/{siswa}/export/pdf',[DataSiswaController::class, 'exportPdfSingle'])->name('siswa.export.pdf.single');
    Route::resource('guru', DataGuruController::class);
   
    // Raport Guru
    Route::prefix('raport')->name('raport.')->group(function () {
        Route::get('/guru',                      [RaportGuruController::class, 'index'])->name('guru.index');
        Route::post('/guru/simpan',              [RaportGuruController::class, 'simpan'])->name('guru.simpan');
        Route::get('/guru/{pembelajaran}/input', [RaportGuruController::class, 'inputNilai'])->name('guru.input');
        Route::get('/guru/{id}/export-pdf', [RaportGuruController::class, 'exportPdf']) ->name('guru.nilaiguru_pdf');
     });

    // Raport Wali Kelas
    Route::prefix('raport-wali-kelas')->name('raport-wali-kelas.')->group(function () {
        Route::get('/',                    [RaporWaliKelasController::class, 'index'])->name('index');
        Route::get('/siswa/{siswa}',       [RaporWaliKelasController::class, 'show'])->name('show');
        Route::post('/siswa/{siswa}',      [RaporWaliKelasController::class, 'store'])->name('store');
        Route::get('/siswa/{siswa}/cetak', [RaporWaliKelasController::class, 'cetak'])->name('cetak');
        Route::get('/cetak-semua',         [RaporWaliKelasController::class, 'cetakSemua'])->name('cetak-semua');
    });

    // Jadwal Kelas 
    Route::prefix('jadwal-kelas')->name('jadwal-kelas.')->group(function () {
        Route::get('/',                       [JadwalKelasController::class, 'index'])->name('index');
        Route::post('/generate',              [JadwalKelasController::class, 'generate'])->name('generate');
        Route::post('/store',                 [JadwalKelasController::class, 'store'])->name('store');
        Route::delete('/{jadwalKelas}',       [JadwalKelasController::class, 'destroy'])->name('destroy');
        Route::post('/reset',                 [JadwalKelasController::class, 'reset'])->name('reset');
        Route::get('/export-excel/{kelasId}', [JadwalKelasController::class, 'exportExcel'])->name('export-excel');
        Route::get('/export-pdf/{kelasId}', [JadwalKelasController::class, 'exportPdf'])->name('export-pdf');
        Route::get('/pengaturan-jam',         [JadwalKelasController::class, 'pengaturanJam'])->name('pengaturan-jam');
        Route::post('/pengaturan-jam',        [JadwalKelasController::class, 'simpanPengaturanJam'])->name('simpan-pengaturan-jam');
        Route::post('/simpan-hari-aktif',     [JadwalKelasController::class, 'simpanHariAktif'])->name('simpan-hari-aktif');
    });

    Route::put('/jam-pelajaran/{jamPelajaran}', [JadwalKelasController::class, 'updateJam'])
        ->name('jam-pelajaran.update');

    // ── Absensi Siswa ──────────────────────────────────────────────
    Route::prefix('absensi/siswa')->name('absensi.siswa.')->group(function () {
    Route::get('/',                      [AbsensiSiswaController::class, 'index'])->name('index');
    Route::get('/form/{pembelajaran_id}',[AbsensiSiswaController::class, 'form'])->name('form');
    Route::post('/store',                [AbsensiSiswaController::class, 'store'])->name('store');
    Route::get('/rekap',                 [AbsensiSiswaController::class, 'rekap'])->name('rekap');
    Route::get('/export-csv',            [AbsensiSiswaController::class, 'exportCsv'])->name('export-csv');
    Route::get('/cetak-nilai', [AbsensiSiswaController::class, 'cetakNilai'])->name('cetak-nilai');
});

    Route::prefix('absensi/guru')->name('absensi.guru.')->middleware('auth')->group(function () {
 
    // Absensi harian
    Route::get('/',        [AbsensiGuruController::class, 'index'])->name('index');
    Route::post('/store',  [AbsensiGuruController::class, 'store'])->name('store');
 
    // Rekap
    Route::get('/rekap',   [AbsensiGuruController::class, 'rekap'])->name('rekap');
 
    // Export
    Route::get('/export/excel', [AbsensiGuruController::class, 'exportExcel'])->name('export.excel');
    Route::get('/export/pdf',   [AbsensiGuruController::class, 'exportPdf'])->name('export.pdf');
});

    // Rekapitulasi
    Route::get('/rekapitulasi', [RekapitulasiController::class, 'index'])->name('rekapitulasi.index');

    // Admin
    Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', fn () => view('admin.dashboard'))->name('dashboard');
    });

    // Guru
    Route::middleware('role:guru')->prefix('guru')->name('guru.')->group(function () {
        Route::get('/dashboard', fn () => view('guru.dashboard'))->name('dashboard');
        Route::get('/jadwal',    fn () => view('guru.jadwal'))->name('jadwal');
    });

    // Siswa
    Route::middleware('role:siswa')->prefix('siswa')->name('siswa.')->group(function () {
        Route::get('/dashboard', fn () => view('siswa.dashboard'))->name('dashboard');
        Route::get('/jadwal',    fn () => view('siswa.jadwal'))->name('jadwal');
    });

});