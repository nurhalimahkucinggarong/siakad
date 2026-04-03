<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Kelas;

class KelasSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['nama_kelas' => 'X A',   'tingkat' => 'X',   'jurusan' => 'TKJ', 'tahun_ajaran' => '2025', 'semester' => 'ganjil'],
            ['nama_kelas' => 'X B',   'tingkat' => 'X',   'jurusan' => 'TKJ', 'tahun_ajaran' => '2025', 'semester' => 'ganjil'],
            ['nama_kelas' => 'XI A',  'tingkat' => 'XI',  'jurusan' => 'TKJ', 'tahun_ajaran' => '2025', 'semester' => 'ganjil'],
            ['nama_kelas' => 'XI B',  'tingkat' => 'XI',  'jurusan' => 'TKJ', 'tahun_ajaran' => '2025', 'semester' => 'ganjil'],
            ['nama_kelas' => 'XII A', 'tingkat' => 'XII', 'jurusan' => 'TKJ', 'tahun_ajaran' => '2025', 'semester' => 'ganjil'],
            ['nama_kelas' => 'XII B', 'tingkat' => 'XII', 'jurusan' => 'TKJ', 'tahun_ajaran' => '2025', 'semester' => 'ganjil'],
        ];

        foreach ($data as $item) {
            Kelas::create($item);
        }
    }
}