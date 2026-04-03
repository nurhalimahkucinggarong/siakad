<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
{
    Schema::table('pembelajaran', function (Blueprint $table) {
        $table->foreignId('kelas_id')->after('id')->constrained('kelas')->cascadeOnDelete();
        $table->foreignId('mata_pelajaran_id')->after('kelas_id')->constrained('mata_pelajarans')->cascadeOnDelete();
        $table->foreignId('guru_id')->after('mata_pelajaran_id')->constrained('guru')->cascadeOnDelete();
        $table->enum('semester', ['ganjil', 'genap'])->after('guru_id');
        $table->year('tahun_ajaran')->nullable()->after('semester');
    });
}

public function down(): void
{
    Schema::table('pembelajaran', function (Blueprint $table) {
        $table->dropForeign(['kelas_id']);
        $table->dropForeign(['mata_pelajaran_id']);
        $table->dropForeign(['guru_id']);
        $table->dropColumn(['kelas_id', 'mata_pelajaran_id', 'guru_id', 'semester', 'tahun_ajaran']);
    });
}
};
