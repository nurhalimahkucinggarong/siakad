<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kelas', function (Blueprint $table) {
        $table->id();
        $table->string('nama_kelas');
        $table->string('tingkat', 5)->nullable();
        $table->string('jurusan', 50)->nullable();
        $table->foreignId('wali_kelas_id')
            ->nullable()
            ->constrained('guru')
            ->nullOnDelete();

        $table->year('tahun_ajaran')->nullable();
        $table->enum('semester', ['ganjil', 'genap'])->default('ganjil');

        $table->timestamps();
    });
    }

    public function down(): void
    {
        Schema::dropIfExists('kelas');
    }
};