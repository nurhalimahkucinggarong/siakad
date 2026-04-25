<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // 🔥 Buat role dulu
        $roles = ['admin','kepala_sekolah','guru','wali_kelas','wali_murid'];

        foreach ($roles as $role) {
            Role::firstOrCreate(['name' => $role]);
        }

        $users = [
            [
                'name'      => 'Administrator',
                'email'     => 'admin@smk.sch.id',
                'username'  => 'admin',
                'password'  => Hash::make('admin123'),
                'role'      => 'admin',
                'is_active' => true,
            ],
            [
                'name'      => 'Drs. Budi Santoso, M.Pd',
                'email'     => 'kepsek@smk.sch.id',
                'username'  => 'kepsek',
                'password'  => Hash::make('kepsek123'),
                'role'      => 'kepala_sekolah',
                'is_active' => true,
            ],
            [
                'name'      => 'Siti Rahayu, S.Pd',
                'email'     => 'guru@smk.sch.id',
                'username'  => 'guru01',
                'password'  => Hash::make('guru123'),
                'role'      => 'guru',
                'is_active' => true,
            ],
            [
                'name'      => 'Dewi Lestari, S.Pd',
                'email'     => 'walikelas@smk.sch.id',
                'username'  => 'walikelas01',
                'password'  => Hash::make('walikelas123'),
                'role'      => 'wali_kelas',
                'is_active' => true,
            ],
            
                [
            'name'      => 'Hendra Gunawan',
            'email'     => 'walimurid@smk.sch.id',
            'username'  => 'walimurid01',
            'password'  => Hash::make('walimurid123'),
            'role'      => 'wali_murid',
            'siswa_id'  => 1, 
            'is_active' => true,
            ],
            
        ];

        foreach ($users as $data) {

            // simpan user
            $user = User::updateOrCreate(
                ['email' => $data['email']],
                $data
            );

            // 🔥 INI YANG PALING PENTING
            $user->syncRoles([$data['role']]);
        }

        $this->command->info('✅ UserSeeder + Role berhasil!');
    }
}