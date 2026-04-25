<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Slot jam pelajaran
        Schema::create('jam_pelajarans', function (Blueprint $table) {
            $table->id();
            $table->tinyInteger('ke');
            $table->time('jam_mulai');
            $table->time('jam_selesai');
            $table->boolean('is_istirahat')->default(false);
            $table->timestamps();
        });

        // Jadwal utama — FK ke tabel 'guru' (bukan 'gurus')
        Schema::create('jadwals', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('guru_id');
            $table->foreign('guru_id')->references('id')->on('guru')->cascadeOnDelete();
            $table->foreignId('jam_pelajaran_id')->constrained('jam_pelajarans')->cascadeOnDelete();
            $table->string('hari', 10);
            $table->string('mata_pelajaran', 100);
            $table->string('kelas', 50);
            $table->string('ruangan', 50)->nullable();
            $table->year('tahun_ajaran');
            $table->enum('semester', ['ganjil', 'genap'])->default('ganjil');
            $table->boolean('is_aktif')->default(true);
            $table->timestamps();

            $table->unique(
                ['guru_id', 'hari', 'jam_pelajaran_id', 'tahun_ajaran', 'semester'],
                'unique_guru_slot'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jadwals');
        Schema::dropIfExists('jam_pelajarans');
    }
};