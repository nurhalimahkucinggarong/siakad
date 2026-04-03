<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('nilai_guru', function (Blueprint $table) {
            $table->id();

          
            $table->foreignId('siswa_id')
                  ->constrained('siswa')       // → tabel siswa
                  ->onDelete('cascade');

            $table->foreignId('kelas_id')
                  ->constrained('kelas')        // → tabel kelas
                  ->onDelete('cascade');

            $table->foreignId('mapel_id')
                  ->constrained('mata_pelajaran')       // → tabel mapel 
                  ->onDelete('cascade');

            // Guru pengajar mapel ini di kelas ini (bisa null kalau belum ditentukan)
            $table->foreignId('guru_id')
                  ->nullable()
                  ->constrained('guru')         // → tabel guru
                  ->nullOnDelete();

            // Semester pakai enum sama seperti tabel kelas
            $table->enum('semester', ['ganjil', 'genap'])->default('ganjil');
            $table->year('tahun_ajaran')->nullable();

            // Nilai per pertemuan — disimpan JSON: {"1":78,"2":82,...}
            $table->json('nilai_pertemuan')->nullable();

            // Hasil kalkulasi
            $table->decimal('rata_pertemuan', 5, 2)->nullable();
            $table->decimal('nilai_uts',      5, 2)->nullable();
            $table->decimal('nilai_pas',      5, 2)->nullable();
            $table->decimal('nilai_akhir',    5, 2)->nullable();

            $table->timestamps();

            // 1 record per siswa per kelas per mapel per semester
            $table->unique(
                ['siswa_id', 'kelas_id', 'mapel_id', 'semester'],
                'uq_nilai_guru'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('nilai_guru');
    }
};