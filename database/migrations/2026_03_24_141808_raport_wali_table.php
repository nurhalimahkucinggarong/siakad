<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('raport_wali', function (Blueprint $table) {
            $table->id();

            $table->foreignId('siswa_id')
                  ->constrained('siswa')
                  ->cascadeOnDelete();

            $table->foreignId('kelas_id')
                  ->constrained('kelas')
                  ->cascadeOnDelete();

            $table->foreignId('guru_id')  // wali kelas
                  ->constrained('guru')
                  ->cascadeOnDelete();

            $table->enum('semester', ['ganjil', 'genap'])->default('ganjil');
            $table->year('tahun_ajaran');

            // Catatan wali kelas
            $table->text('catatan_wali')->nullable();

            // Absensi rekap
            $table->integer('hadir')->default(0);
            $table->integer('sakit')->default(0);
            $table->integer('izin')->default(0);
            $table->integer('alpha')->default(0);

            // Ekstrakulikuler (JSON: [{"nama":"Pramuka","nilai":"A","keterangan":"..."}])
            $table->json('ekstrakulikuler')->nullable();

            // Prestasi (JSON: [{"judul":"Juara 1 Olimpiade","tingkat":"Kabupaten","tahun":"2024"}])
            $table->json('prestasi')->nullable();

            // Kepribadian / Sikap
            $table->enum('sikap_spiritual', ['Sangat Baik', 'Baik', 'Cukup', 'Perlu Bimbingan'])->nullable();
            $table->enum('sikap_sosial',    ['Sangat Baik', 'Baik', 'Cukup', 'Perlu Bimbingan'])->nullable();
            $table->text('deskripsi_sikap')->nullable();

            $table->timestamps();

            // 1 raport per siswa per kelas per semester
            $table->unique(['siswa_id', 'kelas_id', 'semester', 'tahun_ajaran'], 'uq_raport_wali');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('raport_wali');
    }
};