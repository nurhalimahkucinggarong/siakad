<?php

namespace App\Imports;

use App\Models\Guru;
use Illuminate\Support\Facades\Hash;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;
use Maatwebsite\Excel\Concerns\SkipsOnError;
use Maatwebsite\Excel\Concerns\SkipsErrors;

class GuruImport implements ToModel, WithHeadingRow, SkipsOnError
{
    use SkipsErrors;

    public function model(array $row)
    {
        if (empty($row['kode']) || empty($row['nama'])) return null;

        return new Guru([
            'kode'         => $row['kode'],
            'nama'         => $row['nama'],
            'password'     => Hash::make($row['password'] ?? 'password123'),
            'npyp'         => $row['npyp']         ?? null,
            'email'        => $row['email']        ?? null,
            'jabatan'      => $row['jabatan']      ?? null,
            'pelajaran'    => $row['pelajaran']    ?? null,
            'alamat'       => $row['alamat']       ?? null,
            'no_telp'      => $row['no_telp']      ?? null,
            'jenis_kelamin'=> $row['jenis_kelamin']?? null,
        ]);
    }
}