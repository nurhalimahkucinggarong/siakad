<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: serif;
            font-size: 10px;
            color: #000;
        }

        .page {
            padding: 30px 35px;
        }

        .judul {
            text-align: center;
            font-size: 13px;
            font-weight: bold;
            margin-bottom: 2px;
        }

        .subjudul {
            text-align: center;
            font-size: 12px;
            font-weight: bold;
            margin-bottom: 14px;
        }

        .info-atas {
            width: 100%;
            margin-bottom: 10px;
        }

        .info-atas td {
            font-size: 10px;
            padding: 1px 0;
            vertical-align: top;
        }

        .info-atas td.label {
            width: 100px;
        }

        .info-atas td.colon {
            width: 10px;
        }

        .info-atas td.val {
            width: 200px;
        }

        .info-atas td.label-r {
            width: 120px;
            text-align: left;
            padding-left: 20px;
        }

        .tabel-absensi {
            width: 100%;
            border-collapse: collapse;
            margin-top: 6px;
        }

        .tabel-absensi th,
        .tabel-absensi td {
            border: 1px solid #000;
            text-align: center;
            vertical-align: middle;
            padding: 2px 3px;
        }

        .tabel-absensi th {
            font-size: 9px;
            font-weight: bold;
        }

        .tabel-absensi td {
            font-size: 9px;
        }

        .td-nama {
            text-align: left;
            padding-left: 6px !important;
        }



        .footer-area {
            margin-top: 24px;
            width: 100%;
        }

        .footer-area td {
            font-size: 10px;
            vertical-align: top;
        }
    </style>
</head>

<body>
    <div class="page">

        {{-- Judul --}}
        <div class="judul">ABSENSI SISWA</div>
        <div class="subjudul">{{ strtoupper($namaSekolah ?? 'SMKS AL MUHAJIRIN') }}</div>

        {{-- Info --}}
        <table class="info-atas">
            <tr>
                <td class="label">Kelas</td>
                <td class="colon">:</td>
                <td class="val">{{ $pembelajaran->kelas->nama_kelas ?? '-' }}</td>
                <td class="label-r">Semester</td>
                <td class="colon">:</td>
                <td>{{ $semester ?? '1 (SATU)' }}</td>
            </tr>
            <tr>
                <td class="label">Mata Pelajaran</td>
                <td class="colon">:</td>
                <td class="val">{{ $pembelajaran->mataPelajaran->nama_mapel ?? '-' }}</td>
                <td class="label-r">Tahun Pelajaran</td>
                <td class="colon">:</td>
                <td>{{ $tahunPelajaran ?? '2025 - 2026' }}</td>
            </tr>
        </table>

        {{-- Tabel Absensi --}}
        <table class="tabel-absensi">
            <thead>
                <tr>
                    <th colspan="2" style="width:75px">Nomor</th>
                    <th rowspan="3" style="width:55px">NISN</th>
                    <th rowspan="3" style="min-width:120px">Nama Siswa</th>
                    <th colspan="{{ $pertemuans->count() }}">PERTEMUAN KE</th>
                </tr>
                <tr>
                    <th rowspan="2" style="width:20px">Urut</th>
                    <th rowspan="2" style="width:55px">NIPD</th>
                    @foreach ($pertemuans as $i => $pt)
                        <th style="width:22px; font-weight:bold; font-size:9px">
                            {{ $i + 1 }}
                        </th>
                    @endforeach
                </tr>
                <tr>
                    @foreach ($pertemuans as $pt)
                        <th style="width:22px; font-size:8px; font-weight:normal">
                            @if ($pt->tanggal)
                                @php
                                    $carbon = \Carbon\Carbon::parse($pt->tanggal);
                                    $d = $carbon->format('d');
                                    $m = $carbon->format('m');
                                    $y = $carbon->format('y');
                                @endphp
                                {{ $d }}/<br>{{ $m }}/<br>{{ $y }}
                            @else
                                -
                            @endif
                        </th>
                    @endforeach
                </tr>
            </thead>
            <tbody>
                @forelse ($siswas as $i => $siswa)
                    <tr>
                        <td>{{ $i + 1 }}</td>
                        <td>{{ $siswa->niss ?? '-' }}</td>
                        <td>{{ $siswa->nisn ?? '-' }}</td>
                        <td class="td-nama">{{ strtoupper($siswa->nama_lengkap) }}</td>
                        @foreach ($pertemuans as $pt)
                            @php
                                $absensi = $siswa->absensiSiswa->firstWhere('pertemuan_ke', $pt->pertemuan_ke);
                                $status = '';
                                if ($absensi) {
                                    $status = match (strtolower($absensi->status ?? '')) {
                                        'hadir' => '•',
                                        'sakit' => 'S',
                                        'izin' => 'I',
                                        'alpha', 'alpa' => 'A',
                                        default => $absensi->status ?? '',
                                    };
                                }
                            @endphp
                            <td>{{ $status }}</td>
                        @endforeach
                    </tr>
                @empty
                    <tr>
                        <td colspan="{{ 4 + $pertemuans->count() }}" style="text-align:center; padding:10px">
                            Belum ada data
                        </td>
                    </tr>
                @endforelse

                {{-- Baris kosong sampai 20 --}}
                @for ($j = $siswas->count() + 1; $j <= 20; $j++)
                    <tr>
                        <td>{{ $j }}</td>
                        <td></td>
                        <td></td>
                        <td></td>
                        @foreach ($pertemuans as $pt)
                            <td></td>
                        @endforeach
                    </tr>
                @endfor
            </tbody>
        </table>

        {{-- Footer --}}
        <table class="footer-area">
            <tr>
                <td style="width:60%"></td>
                <td style="text-align:center; width:40%">
                    <p>GURU MAPEL</p>
                    <br><br><br>
                    <p>{{ $pembelajaran->guru->nama ?? '........................................' }}</p>
                </td>
            </tr>
        </table>

    </div>
</body>

</html>
