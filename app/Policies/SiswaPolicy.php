<?php

namespace App\Policies;

use App\Models\Siswa;
use App\Models\User;

class SiswaPolicy
{
    public function viewAny(User $user): bool
    {
        return in_array($user->role, ['admin', 'kepala_sekolah', 'guru', 'wali_kelas']);
    }

    public function view(User $user, Siswa $siswa): bool
    {
        // Admin, kepala sekolah, guru, wali kelas bisa lihat semua
        if (in_array($user->role, ['admin', 'kepala_sekolah', 'guru', 'wali_kelas'])) {
            return true;
        }

        // Wali murid hanya bisa lihat anaknya sendiri
        if ($user->role === 'wali_murid') {
            return $user->isWaliDari($siswa->id);
        }

        return false;
    }
}