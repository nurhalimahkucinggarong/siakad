<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Data Guru - SMKS Al-Muhajirin</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 10px;
            color: #1a1a2e;
            background: #fff;
            margin: 3mm;
            padding: 0;
        }

        /* ── JUDUL ── */
        .doc-title {
            text-align: center;
            margin-bottom: 10px;
        }

        .doc-title h1 {
            font-size: 14px;
            font-weight: 700;
            color: #1e1b4b;
            letter-spacing: 1.5px;
            text-transform: uppercase;
        }

        .doc-title h2 {
            font-size: 11px;
            font-weight: 700;
            color: #1e3a8a;
            margin-top: 2px;
            letter-spacing: 0.8px;
            text-transform: uppercase;
        }

        .doc-title .underline {
            width: 80px;
            border-bottom: 2.5px solid #1e3a8a;
            margin: 4px auto 0;
        }

        /* ── INFO STRIP ── */
        .info-strip {
            width: 100%;
            background: #eff6ff;
            border: 1px solid #bfdbfe;
            border-radius: 4px;
            padding: 5px 10px;
            margin-bottom: 8px;
        }

        .info-strip td {
            font-size: 9px;
            color: #1e40af;
            padding-right: 20px;
        }

        .info-strip td strong {
            color: #1e1b4b;
        }

        /* ── TABLE ── */
        table.data-table {
            width: 100%;
            border-collapse: collapse;
        }

        table.data-table thead tr {
            background: #1e3a8a;
        }

        table.data-table thead th {
            padding: 7px 7px;
            color: #ffffff;
            font-size: 9px;
            font-weight: 700;
            letter-spacing: 0.4px;
            text-align: left;
            border: 1px solid #1e40af;
        }

        table.data-table thead th.center {
            text-align: center;
        }

        table.data-table tbody tr:nth-child(even) {
            background: #f0f4ff;
        }

        table.data-table tbody tr:nth-child(odd) {
            background: #ffffff;
        }

        table.data-table tbody td {
            padding: 6px 7px;
            font-size: 9px;
            border: 1px solid #e2e8f0;
            vertical-align: top;
            color: #1f2937;
        }

        table.data-table tbody td.center {
            text-align: center;
        }

        table.data-table tbody td.mono {
            font-family: 'DejaVu Sans Mono', monospace;
            font-size: 8.5px;
        }

        .badge {
            display: inline-block;
            padding: 2px 6px;
            border-radius: 3px;
            font-size: 8px;
            font-weight: 700;
            margin: 1px 1px 1px 0;
        }

        .badge-jabatan {
            background: #dbeafe;
            color: #1d4ed8;
            border: 1px solid #bfdbfe;
        }

        .badge-mapel {
            background: #ede9fe;
            color: #5b21b6;
            border: 1px solid #ddd6fe;
        }

        /* ── FOOTER ── */
        .doc-footer {
            margin-top: 14px;
        }

        .footer-top {
            display: table;
            width: 100%;
            margin-bottom: 10px;
        }

        .footer-left {
            display: table-cell;
            vertical-align: top;
            width: 60%;
        }

        .summary-box {
            background: #eff6ff;
            border: 1px solid #bfdbfe;
            border-radius: 4px;
            padding: 7px 10px;
            font-size: 9px;
            color: #374151;
            display: inline-block;
        }

        .summary-box .row {
            margin-bottom: 2px;
        }

        .summary-box .row:last-child {
            margin-bottom: 0;
        }

        .summary-box strong {
            color: #1e3a8a;
        }

        .footer-right {
            display: table-cell;
            vertical-align: top;
            width: 40%;
            text-align: right;
        }

        .ttd-box {
            display: inline-block;
            text-align: center;
            width: 170px;
        }

        .ttd-box .ttd-place {
            font-size: 9px;
            color: #374151;
            margin-bottom: 1px;
        }

        .ttd-space {
            height: 50px;
        }

        .ttd-line {
            border-bottom: 1px solid #374151;
            width: 140px;
            margin: 0 auto;
        }

        .ttd-name {
            font-size: 9px;
            font-weight: 700;
            color: #1e1b4b;
            margin-top: 4px;
        }

        .ttd-nip {
            font-size: 8.5px;
            color: #6b7280;
            margin-top: 1px;
        }

        .footer-bottom {
            border-top: 1px solid #e2e8f0;
            padding-top: 5px;
            display: table;
            width: 100%;
        }

        .footer-bottom td {
            font-size: 8px;
            color: #9ca3af;
        }

        .footer-bottom .right {
            text-align: right;
        }
    </style>
</head>

<body>

    {{-- JUDUL --}}
    <div class="doc-title">
        <h1>SMKS Al-Muhajirin</h1>
        <h2>Daftar Data Guru</h2>
        <div class="underline"></div>
    </div>

    {{-- INFO STRIP --}}
    <table class="info-strip" cellpadding="0" cellspacing="0">
        <tr>
            <td>Tahun Akademik:
                <strong>{{ \Carbon\Carbon::now()->year }}/{{ \Carbon\Carbon::now()->addYear()->year }}</strong></td>
            <td>Total Guru: <strong>{{ $guru->count() }} Orang</strong></td>
            <td>Tanggal Cetak: <strong>{{ \Carbon\Carbon::now()->translatedFormat('d F Y, H:i') }} WIB</strong></td>
        </tr>
    </table>

    {{-- TABEL --}}
    <table class="data-table" cellpadding="0" cellspacing="0">
        <thead>
            <tr>
                <th class="center" width="3%">No</th>
                <th width="7%">Kode</th>
                <th width="16%">Nama Guru</th>
                <th width="10%">NPYP</th>
                <th width="10%">Jabatan</th>
                <th width="6%">JK</th>
                <th width="17%">Email</th>
                <th width="13%">No. Telp</th>
                <th width="18%">Mata Pelajaran</th>
            </tr>
        </thead>
        <tbody>
            @forelse($guru as $index => $g)
                <tr>
                    <td class="center">{{ $index + 1 }}</td>
                    <td class="mono">{{ $g->kode ?? '-' }}</td>
                    <td style="font-weight:700;">{{ $g->nama }}</td>
                    <td class="mono">{{ $g->npyp ?? '-' }}</td>
                    <td><span class="badge badge-jabatan">{{ $g->jabatan ?? '-' }}</span></td>
                    <td class="center">{{ $g->jenis_kelamin ?? '-' }}</td>
                    <td>{{ $g->email ?? '-' }}</td>
                    <td class="mono">{{ $g->no_telp ?? '-' }}</td>
                    <td>
                        @forelse($g->mataPelajarans as $m)
                            <span class="badge badge-mapel">{{ $m->nama }}</span>
                        @empty
                            <span style="color:#9ca3af;">—</span>
                        @endforelse
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="9" style="text-align:center;padding:16px;color:#9ca3af;">
                        Belum ada data guru.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{-- FOOTER --}}
    <div class="doc-footer">
        <table class="footer-top" cellpadding="0" cellspacing="0">
            <tr>
                <td class="footer-left" valign="top">
                    <div class="summary-box">
                        <div class="row">Total guru terdaftar: <strong>{{ $guru->count() }} orang</strong></div>
                        <div class="row">Digenerate otomatis oleh Sistem Informasi Akademik (SIAKAD).</div>
                    </div>
                </td>
                <td class="footer-right" valign="top">
                    <div class="ttd-box">
                        <div class="ttd-place">{{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}</div>
                        <div class="ttd-place">Kepala Sekolah,</div>
                        <div class="ttd-space"></div>
                        <div class="ttd-line"></div>
                        <div class="ttd-name">______________________</div>
                        <div class="ttd-nip">NIP. __________________</div>
                    </div>
                </td>
            </tr>
        </table>
        <table class="footer-bottom" cellpadding="0" cellspacing="0">
            <tr>
                <td>* Dokumen ini diterbitkan resmi &mdash; tidak memerlukan stempel basah.</td>
                <td class="right">Halaman 1 dari 1</td>
            </tr>
        </table>
    </div>

</body>

</html>
