<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::table('nilai_guru', function (Blueprint $table) {
        // Drop foreign key lama
        $table->dropForeign(['mapel_id']);

        // Buat foreign key baru ke mata_pelajarans
        $table->foreign('mapel_id')
              ->references('id')
              ->on('mata_pelajarans')
              ->onDelete('cascade');
    });
}

public function down()
{
    Schema::table('nilai_guru', function (Blueprint $table) {
        $table->dropForeign(['mapel_id']);
        $table->foreign('mapel_id')
              ->references('id')
              ->on('mata_pelajaran')
              ->onDelete('cascade');
    });
}
};
