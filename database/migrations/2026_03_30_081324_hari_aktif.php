<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('hari_aktif', function (Blueprint $table) {
            $table->id();
            $table->string('nama_hari', 20)->unique(); // Senin, Selasa, dst
            $table->integer('urutan');                  // 1=Senin, 2=Selasa, dst
            $table->boolean('is_aktif')->default(true);
            $table->timestamps();
        });

        // Seed default
        DB::table('hari_aktif')->insert([
            ['nama_hari' => 'Senin',  'urutan' => 1, 'is_aktif' => true, 'created_at' => now(), 'updated_at' => now()],
            ['nama_hari' => 'Selasa', 'urutan' => 2, 'is_aktif' => true, 'created_at' => now(), 'updated_at' => now()],
            ['nama_hari' => 'Rabu',   'urutan' => 3, 'is_aktif' => true, 'created_at' => now(), 'updated_at' => now()],
            ['nama_hari' => 'Kamis',  'urutan' => 4, 'is_aktif' => true, 'created_at' => now(), 'updated_at' => now()],
            ['nama_hari' => 'Jumat',  'urutan' => 5, 'is_aktif' => true, 'created_at' => now(), 'updated_at' => now()],
            ['nama_hari' => 'Sabtu',  'urutan' => 6, 'is_aktif' => false, 'created_at' => now(), 'updated_at' => now()],
            ['nama_hari' => 'Minggu', 'urutan' => 7, 'is_aktif' => false, 'created_at' => now(), 'updated_at' => now()],
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('hari_aktif');
    }
};