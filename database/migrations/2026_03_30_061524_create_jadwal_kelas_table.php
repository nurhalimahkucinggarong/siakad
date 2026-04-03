<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jadwal_kelas', function (Blueprint $table) {
            $table->id();

            $table->foreignId('kelas_id')
                ->constrained('kelas')
                ->cascadeOnDelete();

            $table->foreignId('pembelajaran_id')
                ->constrained('pembelajaran')
                ->cascadeOnDelete();

            $table->unsignedBigInteger('guru_id');
            $table->foreign('guru_id')
                ->references('id')->on('guru')
                ->cascadeOnDelete();

            $table->foreignId('mata_pelajaran_id')
                ->constrained('mata_pelajarans')
                ->cascadeOnDelete();

            $table->foreignId('jam_pelajaran_id')
                ->constrained('jam_pelajarans')
                ->cascadeOnDelete();

            $table->string('hari', 10);
            $table->string('ruangan', 50)->nullable();
            $table->enum('semester', ['ganjil', 'genap'])->default('ganjil');
            $table->year('tahun_ajaran');
            $table->boolean('is_aktif')->default(true);
            $table->timestamps();

            $table->unique(
                ['kelas_id', 'hari', 'jam_pelajaran_id', 'semester', 'tahun_ajaran'],
                'unique_slot_kelas'
            );

            $table->unique(
                ['guru_id', 'hari', 'jam_pelajaran_id', 'semester', 'tahun_ajaran'],
                'unique_slot_guru_kelas'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jadwal_kelas');
    }
};