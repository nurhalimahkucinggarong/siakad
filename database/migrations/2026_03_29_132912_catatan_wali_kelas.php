<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /*
    |------------------------------------------------------------------
    | Tabel catatan_wali_kelas
    | Digunakan oleh RaporWaliKelasController untuk menyimpan
    | catatan & keputusan wali kelas. Nilai guru dibaca dari tabel rapor.
    |------------------------------------------------------------------
    */
    public function up(): void
    {
        Schema::create('catatan_wali_kelas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('siswa_id')->constrained('siswa')->onDelete('cascade');
            $table->foreignId('kelas_id')->constrained('kelas')->onDelete('cascade');
            $table->string('semester', 10);          // ganjil / genap
            $table->year('tahun_ajaran');
            $table->text('catatan_akademik')->nullable();
            $table->text('catatan_perilaku')->nullable();
            $table->string('ekstrakulikuler')->nullable();
            $table->string('prestasi')->nullable();   // prestasi / penghargaan
            $table->enum('status_naik_kelas', ['naik', 'tinggal', 'pending'])->default('pending');
            $table->timestamps();

            $table->unique(
                ['siswa_id', 'kelas_id', 'semester', 'tahun_ajaran'],
                'cwk_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('catatan_wali_kelas');
    }
};