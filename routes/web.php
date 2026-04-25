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
use App\Http\Controllers\UserController;

Route::get('/', fn () => redirect()->route('login'));

// Guest
Route::middleware('guest')->group(function () {
    Route::get('/login',  [LoginController::class, 'index'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->name('login.post');
});

// Auth
Route::middleware('auth')->group(function () {

    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

    // Dashboard & Aktivitas
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard.index');
    Route::get('/aktivitas', [AktivitasController::class, 'index'])->name('aktivitas.index');

    // Profil
    Route::get('/profil',      [ProfilController::class, 'index'])->name('profil.index');
    Route::put('/profil/{id}', [ProfilController::class, 'update'])->name('profil.update');

    // Siswa - index & show semua role, sisanya dibatasi
    Route::get('/siswa/export',            [DataSiswaController::class, 'export'])->name('siswa.export')->middleware('role:admin|guru|wali_kelas|kepala_sekolah');
    Route::get('/siswa/template-download', [DataSiswaController::class, 'downloadTemplate'])->name('siswa.template.download')->middleware('role:admin|guru|wali_kelas|kepala_sekolah');
    Route::post('/siswa/import',           [DataSiswaController::class, 'import'])->name('siswa.import')->middleware('role:admin|guru|wali_kelas|kepala_sekolah');
    Route::get('/siswa/export/pdf',        [DataSiswaController::class, 'exportPdf'])->name('siswa.export.pdf')->middleware('role:admin|guru|wali_kelas|kepala_sekolah');
    Route::get('/siswa/{siswa}/export/pdf',[DataSiswaController::class, 'exportPdfSingle'])->name('siswa.export.pdf.single')->middleware('role:admin|guru|wali_kelas|kepala_sekolah');

    // ── Alumni (tambahkan di sini, sebelum resource) ──
    Route::post('/siswa/{id}/luluskan', [DataSiswaController::class, 'luluskan'])->name('siswa.luluskan')->middleware('role:admin|wali_kelas');
    Route::post('/siswa/{id}/aktifkan', [DataSiswaController::class, 'aktifkanKembali'])->name('siswa.aktifkan')->middleware('role:admin|wali_kelas');

    Route::resource('siswa', DataSiswaController::class)->only(['index', 'show']);
    Route::resource('siswa', DataSiswaController::class)->except(['index', 'show', 'create'])->middleware('role:admin|guru|wali_kelas|kepala_sekolah');

    Route::get('/tambah-data-siswa', [DataSiswaController::class, 'create'])
    ->name('tambahdatasiswa')
    ->middleware('role:admin|wali_kelas');
    
    // Siswa per kelas
    Route::prefix('siswa/kelas')->name('siswa.kelas.')->middleware('role:admin|guru|wali_kelas|kepala_sekolah')->group(function () {
        Route::get('/{kelas}',            [DataSiswaController::class, 'kelasSiswa'])->name('show');
        Route::post('/{kelas}/tambah',    [DataSiswaController::class, 'tambahSiswaKelas'])->name('tambah');
        Route::delete('/{kelas}/{siswa}', [DataSiswaController::class, 'hapusSiswaKelas'])->name('hapus');
    });

    // Raport - show & cetak semua role, store & cetak-semua dibatasi
    Route::prefix('raport-wali-kelas')->name('raport-wali-kelas.')->group(function () {
        Route::get('/',                    [RaporWaliKelasController::class, 'index'])->name('index');
        Route::get('/siswa/{siswa}',       [RaporWaliKelasController::class, 'show'])->name('show');
        Route::get('/siswa/{siswa}/cetak', [RaporWaliKelasController::class, 'cetak'])->name('cetak');
        Route::post('/siswa/{siswa}',      [RaporWaliKelasController::class, 'store'])->name('store')->middleware('role:admin|wali_kelas|kepala_sekolah');
        Route::get('/cetak-semua',         [RaporWaliKelasController::class, 'cetakSemua'])->name('cetak-semua')->middleware('role:admin|wali_kelas|kepala_sekolah');
    });

    // Absensi siswa - rekap semua role, sisanya dibatasi
    Route::prefix('absensi/siswa')->name('absensi.siswa.')->group(function () {
        Route::get('/rekap', [AbsensiSiswaController::class, 'rekap'])->name('rekap')->middleware('role:admin|guru|wali_kelas|kepala_sekolah|wali_murid');
        Route::get('/',                      [AbsensiSiswaController::class, 'index'])->name('index')->middleware('role:admin|guru|wali_kelas|kepala_sekolah|wali_murid');
        Route::get('/form/{pembelajaran_id}',[AbsensiSiswaController::class, 'form'])->name('form')->middleware('role:admin|guru|wali_kelas|kepala_sekolah|wali_murid');
        Route::post('/store',                [AbsensiSiswaController::class, 'store'])->name('store')->middleware('role:admin|guru|wali_kelas|kepala_sekolah');
        Route::get('/export-csv',            [AbsensiSiswaController::class, 'exportCsv'])->name('export-csv')->middleware('role:admin|guru|wali_kelas|kepala_sekolah');
        Route::get('/cetak-nilai',           [AbsensiSiswaController::class, 'cetakNilai'])->name('cetak-nilai')->middleware('role:admin|guru|wali_kelas|kepala_sekolah');
    });

    // Route khusus non wali_murid
    Route::middleware('role:admin|guru|wali_kelas|kepala_sekolah')->group(function () {

        // Kelas
        Route::resource('kelas', KelasController::class);
        Route::delete('/kelas/{kelas}', [KelasController::class, 'destroy'])->name('kelas.destroy');

        // Mapel & Pembelajaran
        Route::resource('mapel', MataPelajaranController::class);
        Route::post('pembelajaran/bulk', [PembelajaranController::class, 'bulk'])->name('pembelajaran.bulk');
        Route::resource('pembelajaran', PembelajaranController::class);

        // Guru
        Route::get('/guru/export',            [DataGuruController::class, 'export'])->name('guru.export');
        Route::get('/guru/template-download', [DataGuruController::class, 'downloadTemplate'])->name('guru.template.download');
        Route::post('/guru/import',           [DataGuruController::class, 'import'])->name('guru.import');
        Route::get('/dataguru-exportpdf',     [DataGuruController::class, 'exportPdf'])->name('export.pdf');
        Route::resource('guru', DataGuruController::class);

        });

        
        // Absensi Guru
        Route::prefix('absensi/guru')->name('absensi.guru.')->group(function () {
            Route::get('/',             [AbsensiGuruController::class, 'index'])->name('index');
            Route::post('/store',       [AbsensiGuruController::class, 'store'])->name('store');
            Route::get('/rekap',        [AbsensiGuruController::class, 'rekap'])->name('rekap');
            Route::get('/export/excel', [AbsensiGuruController::class, 'exportExcel'])->name('export.excel');
            Route::get('/export/pdf',   [AbsensiGuruController::class, 'exportPdf'])->name('export.pdf');
        });

        // Rekapitulasi
        Route::get('/rekapitulasi', [RekapitulasiController::class, 'index'])->name('rekapitulasi.index');

        // Kelola User
        Route::get   ('/kelolaakses',               [UserController::class, 'index'])->name('kelolaakses.index');
        Route::post  ('/kelolaakses',               [UserController::class, 'store'])->name('kelolaakses.store');
        Route::put   ('/kelolaakses/{user}',        [UserController::class, 'update'])->name('kelolaakses.update');
        Route::patch ('/kelolaakses/{user}/toggle', [UserController::class, 'toggle'])->name('kelolaakses.toggle');
        Route::delete('/kelolaakses/{user}',        [UserController::class, 'destroy'])->name('kelolaakses.destroy');
    });


    // Jadwal Kelas
        Route::middleware('role:admin|guru|wali_kelas|kepala_sekolah|wali_murid')->group(function () {
        Route::prefix('jadwal-kelas')->name('jadwal-kelas.')->group(function () {
            Route::get('/',                       [JadwalKelasController::class, 'index'])->name('index');
            Route::post('/generate',              [JadwalKelasController::class, 'generate'])->name('generate');
            Route::post('/store',                 [JadwalKelasController::class, 'store'])->name('store');
            Route::delete('/{jadwalKelas}',       [JadwalKelasController::class, 'destroy'])->name('destroy');
            Route::post('/reset',                 [JadwalKelasController::class, 'reset'])->name('reset');
            Route::get('/export-excel/{kelasId}', [JadwalKelasController::class, 'exportExcel'])->name('export-excel');
            Route::get('/export-pdf/{kelasId}',   [JadwalKelasController::class, 'exportPdf'])->name('export-pdf');
            Route::get('/pengaturan-jam',         [JadwalKelasController::class, 'pengaturanJam'])->name('pengaturan-jam');
            Route::post('/pengaturan-jam',        [JadwalKelasController::class, 'simpanPengaturanJam'])->name('simpan-pengaturan-jam');
            Route::post('/simpan-hari-aktif',     [JadwalKelasController::class, 'simpanHariAktif'])->name('simpan-hari-aktif');
        });

        Route::put('/jam-pelajaran/{jamPelajaran}', [JadwalKelasController::class, 'updateJam'])->name('jam-pelajaran.update');

        // Raport Guru
        Route::prefix('raport')->name('raport.')->group(function () {
            Route::get('/guru',                      [RaportGuruController::class, 'index'])->name('guru.index');
            Route::post('/guru/simpan',              [RaportGuruController::class, 'simpan'])->name('guru.simpan');
            Route::get('/guru/{pembelajaran}/input', [RaportGuruController::class, 'inputNilai'])->name('guru.input');
            Route::get('/guru/{id}/export-pdf',      [RaportGuruController::class, 'exportPdf'])->name('guru.nilaiguru_pdf');
        });
});