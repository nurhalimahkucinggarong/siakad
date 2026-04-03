<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /*
    |------------------------------------------------------------------
    | Update tabel rapor_guru
    | Menyesuaikan format raport SMK (per gambar):
    |   - KKM per mapel
    |   - Nilai Pengetahuan (angka + predikat + deskripsi)
    |   - Nilai Keterampilan (angka + predikat + deskripsi)
    |   - Sikap (catatan oleh guru mapel)
    |
    | Jalankan: php artisan migrate
    |------------------------------------------------------------------
    */
    public function up(): void
    {
        // Buat tabel rapor_guru baru jika belum ada
        if (!Schema::hasTable('rapor_guru')) {
            Schema::create('rapor_guru', function (Blueprint $table) {
                $table->id();
                table->foreignId('siswa_id')->constrained('siswa')->onDelete('cascade');
                $table->foreignId('pembelajaran_id')->constrained('pembelajaran')->onDelete('cascade');
                $table->foreignId('mata_pelajaran_id')->constrained('mata_pelajaran')->onDelete('cascade');

                // KKM
                $table->unsignedSmallInteger('kkm')->default(70);

                // Pengetahuan (kolom B gambar 2)
                $table->decimal('nilai_pengetahuan', 5, 2)->nullable();
                $table->string('predikat_pengetahuan', 2)->nullable();
                $table->text('deskripsi_pengetahuan')->nullable();

                // Keterampilan (kolom C gambar 2)
                $table->decimal('nilai_keterampilan', 5, 2)->nullable();
                $table->string('predikat_keterampilan', 2)->nullable();
                $table->text('deskripsi_keterampilan')->nullable();

                $table->timestamps();

                $table->unique(['siswa_id', 'pembelajaran_id'], 'rapor_guru_unique');
            });
        } else {
            // Jika sudah ada, tambahkan kolom yang belum ada
            Schema::table('rapor_guru', function (Blueprint $table) {
                if (!Schema::hasColumn('rapor_guru', 'kkm'))
                    $table->unsignedSmallInteger('kkm')->default(70)->after('mata_pelajaran_id');

                if (!Schema::hasColumn('rapor_guru', 'nilai_pengetahuan'))
                    $table->decimal('nilai_pengetahuan', 5, 2)->nullable()->after('kkm');

                if (!Schema::hasColumn('rapor_guru', 'predikat_pengetahuan'))
                    $table->string('predikat_pengetahuan', 2)->nullable()->after('nilai_pengetahuan');

                if (!Schema::hasColumn('rapor_guru', 'deskripsi_pengetahuan'))
                    $table->text('deskripsi_pengetahuan')->nullable()->after('predikat_pengetahuan');

                if (!Schema::hasColumn('rapor_guru', 'nilai_keterampilan'))
                    $table->decimal('nilai_keterampilan', 5, 2)->nullable()->after('deskripsi_pengetahuan');

                if (!Schema::hasColumn('rapor_guru', 'predikat_keterampilan'))
                    $table->string('predikat_keterampilan', 2)->nullable()->after('nilai_keterampilan');

                if (!Schema::hasColumn('rapor_guru', 'deskripsi_keterampilan'))
                    $table->text('deskripsi_keterampilan')->nullable()->after('predikat_keterampilan');
            });
        }

        // Tabel catatan_wali_kelas — tambah kolom jika belum ada
        if (Schema::hasTable('catatan_wali_kelas')) {
            Schema::table('catatan_wali_kelas', function (Blueprint $table) {
                // Ketidakhadiran total (sum dari absensi semua mapel)
                if (!Schema::hasColumn('catatan_wali_kelas', 'sakit_hari'))
                    $table->unsignedSmallInteger('sakit_hari')->default(0)->after('prestasi');
                if (!Schema::hasColumn('catatan_wali_kelas', 'izin_hari'))
                    $table->unsignedSmallInteger('izin_hari')->default(0)->after('sakit_hari');
                if (!Schema::hasColumn('catatan_wali_kelas', 'alpha_hari'))
                    $table->unsignedSmallInteger('alpha_hari')->default(0)->after('izin_hari');
                // Catatan untuk orang tua (gambar 1)
                if (!Schema::hasColumn('catatan_wali_kelas', 'catatan_ortu'))
                    $table->text('catatan_ortu')->nullable()->after('alpha_hari');
            });
        } else {
            Schema::create('catatan_wali_kelas', function (Blueprint $table) {
                $table->id();
                $table->foreignId('siswa_id')->constrained('siswa')->onDelete('cascade');
                $table->foreignId('kelas_id')->constrained('kelas')->onDelete('cascade');
                $table->string('semester', 10);
                $table->year('tahun_ajaran');
                $table->text('catatan_akademik')->nullable();
                $table->text('catatan_perilaku')->nullable();
                $table->string('ekstrakulikuler')->nullable();
                $table->string('prestasi')->nullable();
                // Ketidakhadiran
                $table->unsignedSmallInteger('sakit_hari')->default(0);
                $table->unsignedSmallInteger('izin_hari')->default(0);
                $table->unsignedSmallInteger('alpha_hari')->default(0);
                // Catatan untuk orang tua/wali
                $table->text('catatan_ortu')->nullable();
                $table->enum('status_naik_kelas', ['naik','tinggal','pending'])->default('pending');
                $table->timestamps();

                $table->unique(['siswa_id','kelas_id','semester','tahun_ajaran'], 'cwk_unique');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('rapor_guru');
        Schema::dropIfExists('catatan_wali_kelas');
    }
};