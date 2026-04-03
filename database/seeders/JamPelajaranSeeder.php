<?php

namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\JamPelajaran;
 
class JamPelajaranSeeder extends Seeder
{
    public function run(): void
    {
        // Default: 07:00 mulai, 45 menit/JP, istirahat setelah JP 4 (20 menit)
        $slots = [
            [1, '07:00', '07:45'],
            [2, '07:45', '08:30'],
            [3, '08:30', '09:15'],
            [4, '09:15', '10:00'],
            // --- istirahat 10:00–10:20 ---
            [5, '10:20', '11:05'],
            [6, '11:05', '11:50'],
            [7, '11:50', '12:35'],
            [8, '12:35', '13:20'],
        ];
 
        foreach ($slots as [$ke, $mulai, $selesai]) {
            JamPelajaran::updateOrCreate(
                ['ke' => $ke],
                ['jam_mulai' => $mulai, 'jam_selesai' => $selesai, 'is_istirahat' => false]
            );
        }
 
        $this->command->info('✅  8 slot jam pelajaran berhasil dibuat.');
    }
}
 