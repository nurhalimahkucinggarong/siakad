<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('absensi_siswa', function (Blueprint $table) {
            $table->foreignId('pembelajaran_id')
                  ->nullable()
                  ->after('siswa_id')
                  ->constrained('pembelajaran')
                  ->nullOnDelete();
            $table->unsignedSmallInteger('pertemuan_ke')
                  ->nullable()
                  ->after('pembelajaran_id');
        });
    }

    public function down(): void
    {
        Schema::table('absensi_siswa', function (Blueprint $table) {
            $table->dropForeign(['pembelajaran_id']);
            $table->dropColumn(['pembelajaran_id', 'pertemuan_ke']);
        });
    }
};