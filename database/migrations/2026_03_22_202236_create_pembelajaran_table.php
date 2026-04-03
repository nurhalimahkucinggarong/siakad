<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pembelajaran', function (Blueprint $table) {
            $table->id();

            // Kelas yang diajar
            $table->foreignId('kelas_id')
                  ->constrained('kelas')
                  ->onDelete('cascade');

            // Mata pelajaran yang diajarkan
            $table->foreignId('mata_pelajaran_id')
                  ->constrained('mata_pelajarans')
                  ->onDelete('cascade');

            // Guru yang mengajar
            $table->foreignId('guru_id')
                  ->constrained('guru')
                  ->onDelete('cascade');

            $table->enum('semester', ['ganjil', 'genap'])->default('ganjil');
            $table->year('tahun_ajaran')->nullable();

            $table->timestamps();

            // Satu guru tidak bisa mengajar mapel yang sama di kelas yang sama dalam semester yang sama
            $table->unique(
                ['kelas_id', 'mata_pelajaran_id', 'guru_id', 'semester'],
                'uq_pembelajaran'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pembelajaran');
    }
};