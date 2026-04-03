<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <style>
        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 11px;
            color: #1f2937;
            margin: 0;
            padding: 0;
        }

        .header {
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 2px solid #6366f1;
            padding-bottom: 12px;
        }

        .header h1 {
            font-size: 16px;
            font-weight: bold;
            color: #1e1b4b;
            margin: 0 0 4px;
        }

        .header p {
            font-size: 11px;
            color: #6b7280;
            margin: 0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        thead th {
            background: #6366f1;
            color: white;
            font-size: 10px;
            padding: 8px 10px;
            text-align: left;
        }

        thead th.center {
            text-align: center;
        }

        tbody td {
            padding: 7px 10px;
            border-bottom: 1px solid #f3f4f6;
            font-size: 10px;
        }

        tbody tr:nth-child(even) td {
            background: #f9fafb;
        }

        tbody td.center {
            text-align: center;
        }

        .badge {
            display: inline-block;
            padding: 1px 6px;
            border-radius: 8px;
            font-size: 9px;
            font-weight: bold;
        }

        .hadir {
            background: #ecfdf5;
            color: #059669;
        }

        .sakit {
            background: #fffbeb;
            color: #d97706;
        }

        .izin {
            background: #eef2ff;
            color: #6366f1;
        }

        .alpha {
            background: #fef2f2;
            color: #dc2626;
        }

        .footer {
            margin-top: 20px;
            font-size: 9px;
            color: #9ca3af;
            text-align: right;
        }
    </style>
</head>

<body>

    <div class="header">
        <h1>Rekap Absensi Guru</h1>
        <p>Periode: {{ $namaBulan }} &nbsp;|&nbsp; Dicetak: {{ now()->translatedFormat('d F Y H:i') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th style="width:24px">#</th>
                <th>Nama Guru</th>
                <th>Mata Pelajaran</th>
                <th class="center">Hadir</th>
                <th class="center">Sakit</th>
                <th class="center">Izin</th>
                <th class="center">Alpha</th>
                <th class="center">Total</th>
                <th class="center">% Hadir</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($rekap as $i => $item)
                @php
                    $pct = $item['total'] > 0 ? round(($item['Hadir'] / $item['total']) * 100) : 0;
                @endphp
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $item['guru']->nama }}</td>
                    <td>{{ $item['guru']->pelajaran ?? '-' }}</td>
                    <td class="center"><span class="badge hadir">{{ $item['Hadir'] }}</span></td>
                    <td class="center"><span class="badge sakit">{{ $item['Sakit'] }}</span></td>
                    <td class="center"><span class="badge izin">{{ $item['Izin'] }}</span></td>
                    <td class="center"><span class="badge alpha">{{ $item['Alpha'] }}</span></td>
                    <td class="center" style="font-weight:bold">{{ $item['total'] }}</td>
                    <td class="center"
                        style="font-weight:bold;color:{{ $pct >= 90 ? '#059669' : ($pct >= 75 ? '#d97706' : '#dc2626') }}">
                        {{ $pct }}%
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        Dokumen ini dibuat secara otomatis oleh Sistem Informasi Akademik
    </div>

</body>

</html>
