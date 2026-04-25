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
    Schema::create('siswa', function (Blueprint $table) {
    $table->id();
    $table->string('niss')->unique();
    $table->string('nisn')->unique();
    $table->string('nama_lengkap');
    $table->string('nama_panggilan');
    $table->string('jenis_kelamin');
    $table->string('tempat_tanggal_lahir');
    $table->string('agama');
    $table->string('kewarganegaraan');
    $table->string('anak_ke');
    $table->string('jumlah_saudara_kandung');
    $table->string('jumlah_saudara_tiri');
    $table->string('jumlah_saudara_angkat');
    $table->string('yatim_piatu');
    $table->string('bahasa_sehari_hari');
    $table->string('alamat_lengkap');
    $table->string('no_telp')->unique();
    $table->string('tinggal_dengan');
    $table->string('jarak_ke_sekolah');
    $table->string('golongan_darah');
    $table->string('penyakit_yang_pernah_diderita');
    $table->string('kelainan_jasmani');
    $table->string('tinggi_badan');
    $table->string('berat_badan');
    $table->string('tamatan_dari');
    $table->string('tanggal_ijazah')->nullable();
    $table->string('nomor_ijazah')->unique();
    $table->string('lama_belajar');
    $table->string('dari_sekolah')->nullable();
    $table->string('alasan_pindah')->nullable();
    $table->foreignId('kelas_id')
      ->nullable()
      ->constrained('kelas')
      ->nullOnDelete();
    $table->string('bidang_keahlian');
    $table->string('program_keahlian');
    $table->string('jurusan');
    $table->string('tanggal_masuk');
    $table->string('bulan_masuk');
    $table->string('tahun_masuk');
    $table->string('ayah_nama')->nullable();
    $table->string('ayah_agama')->nullable();
    $table->string('ayah_kewarganegaraan')->nullable();
    $table->string('ayah_pendidikan_terakhir')->nullable();
    $table->string('ayah_pekerjaan')->nullable();
    $table->string('ayah_pengeluaran_perbulan')->nullable();
    $table->string('ayah_alamat')->nullable();
    $table->string('ayah_no_hp')->nullable();
    $table->string('ayah_status')->nullable();
    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
