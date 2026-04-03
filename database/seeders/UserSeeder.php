<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            // ── Admin ──────────────────────────────────────────
            [
                'name'      => 'Administrator',
                'email'     => 'admin@smk.sch.id',
                'username'  => 'admin',
                'password'  => Hash::make('admin123'),
                'role'      => 'admin',
                'is_active' => true,
            ],
            // ── Kepala Sekolah ─────────────────────────────────
            [
                'name'      => 'Drs. Budi Santoso, M.Pd',
                'email'     => 'kepsek@smk.sch.id',
                'username'  => 'kepsek',
                'password'  => Hash::make('kepsek123'),
                'role'      => 'kepala_sekolah',
                'is_active' => true,
            ],
            // ── Guru ───────────────────────────────────────────
            [
                'name'      => 'Siti Rahayu, S.Pd',
                'email'     => 'guru@smk.sch.id',
                'username'  => 'guru01',
                'password'  => Hash::make('guru123'),
                'role'      => 'guru',
                'is_active' => true,
            ],
            // ── Wali Kelas ─────────────────────────────────────
            [
                'name'      => 'Dewi Lestari, S.Pd',
                'email'     => 'walikelas@smk.sch.id',
                'username'  => 'walikelas01',
                'password'  => Hash::make('walikelas123'),
                'role'      => 'wali_kelas',
                'is_active' => true,
            ],
            // ── Siswa ──────────────────────────────────────────
            [
                'name'      => 'Andi Pratama',
                'email'     => 'siswa@smk.sch.id',
                'username'  => 'siswa01',
                'password'  => Hash::make('siswa123'),
                'role'      => 'siswa',
                'is_active' => true,
            ],
            // ── Wali Murid ─────────────────────────────────────
            [
                'name'      => 'Hendra Gunawan',
                'email'     => 'walimurid@smk.sch.id',
                'username'  => 'walimurid01',
                'password'  => Hash::make('walimurid123'),
                'role'      => 'wali_murid',
                'is_active' => true,
            ],
        ];

        foreach ($users as $data) {
            User::updateOrCreate(['email' => $data['email']], $data);
        }

        $this->command->info('');
        $this->command->info('✅  UserSeeder berhasil dijalankan!');
        $this->command->table(
            ['Role', 'Email', 'Password'],
            [
                ['Admin',          'admin@smk.sch.id',      'admin123'],
                ['Kepala Sekolah', 'kepsek@smk.sch.id',     'kepsek123'],
                ['Guru',           'guru@smk.sch.id',        'guru123'],
                ['Wali Kelas',     'walikelas@smk.sch.id',  'walikelas123'],
                ['Siswa',          'siswa@smk.sch.id',       'siswa123'],
                ['Wali Murid',     'walimurid@smk.sch.id',  'walimurid123'],
            ]
        );
    }
}