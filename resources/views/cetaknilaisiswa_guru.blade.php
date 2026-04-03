<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Daftar Nilai Siswa</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Times New Roman', Times, serif;
            font-size: 11pt;
            color: #000;
            background: #fff;
        }

        .page {
            width: 100%;
            padding: 3mm 3mm 4mm 4mm;
        }

        /* ── HEADER ── */
        .header {
            text-align: center;
            margin-bottom: 8px;
        }

        .header h2 {
            font-size: 14pt;
            font-weight: 700;
            text-transform: uppercase;
        }

        .header h3 {
            font-size: 13pt;
            font-weight: 700;
            text-transform: uppercase;
        }

        /* ── META ── */
        .meta-grid {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 8px;
            font-size: 11pt;
        }

        .meta-grid td {
            padding: 1.5px 0;
            vertical-align: top;
        }

        .meta-grid td.lbl {
            font-weight: 700;
            white-space: nowrap;
            width: 1%;
        }

        .meta-grid td.sep {
            padding: 1.5px 6px;
            width: 1%;
        }

        .meta-grid td.val {
            padding-right: 20px;
            white-space: nowrap;
        }

        .meta-grid td.gap {
            width: 60px;
        }

        .nilai-table {
            width: auto;
            border-collapse: collapse;
            margin-bottom: 10px;
            table-layout: fixed;
            font-size: 11pt;
        }

        .nilai-table th,
        .nilai-table td {
            border: 1px solid #000;
            text-align: center;
            padding: 3px 4px;
            vertical-align: middle;
            overflow: hidden;
        }

        /* ── Lebar kolom ── */
        .w-urt {
            width: 22px;
        }

        .w-nipd {
            width: 65px;
        }

        .w-nama {
            width: 160px;
        }

        .w-pt {
            width: 22px;
        }

        /* ── Lebar kolom ringkasan (Rata-rata, UTS, PAS, Akhir) ── */
        .w-mir {
            width: 34px;
        }

        /* ── HEADER VERTIKAL — rotate(-90deg) tanpa writing-mode ── */
        .th-vert {
            padding: 0 !important;
            vertical-align: middle !important;
            text-align: center !important;
            height: 155px;
            width: 42px;
            overflow: visible;
            position: relative;
        }

        .th-vert span {
            display: block;
            position: absolute;
            left: 50%;
            top: 50%;
            transform: translate(-50%, -50%) rotate(-90deg);
            transform-origin: center center;
            white-space: nowrap;
            font-size: 11pt;
            font-weight: 700;
            line-height: 1;
            width: 150px;
            text-align: center;
        }

        /* ── Header teks normal ── */
        .th-nomor {
            font-size: 11pt;
            font-weight: 700;
            text-align: center;
            vertical-align: middle !important;
            padding: 4px !important;
        }

        .th-nama-siswa {
            font-size: 11pt;
            font-weight: 700;
            text-align: center;
            vertical-align: middle !important;
        }

        .th-grup-tugas {
            font-size: 11pt;
            font-weight: 700;
            text-align: center;
            padding: 4px 6px !important;
        }

        .th-sub {
            font-size: 11pt;
            font-weight: 700;
            text-align: center;
            vertical-align: middle !important;
            padding: 4px 2px !important;
        }

        .th-pt-normal {
            font-size: 7pt;
            font-weight: 700;
            text-align: center;
            vertical-align: middle !important;
            padding: 4px 2px !important;
        }

        /* Warna nilai akhir */
        .lulus {
            background: #d1fae5;
        }

        .cukup {
            background: #fef3c7;
        }

        .kurang {
            background: #fee2e2;
        }

        /* Baris data */
        tr.data-row {
            height: 20px;
        }

        tr.empty-row {
            height: 18px;
        }

        .col-no {
            text-align: center;
        }

        .col-nipd {
            text-align: left;
            padding-left: 4px !important;
            font-size: 10pt;
        }

        .col-nama {
            text-align: left !important;
            padding-left: 5px !important;
        }

        .col-pt {
            text-align: center;
            font-size: 11pt;
        }

        .col-mir {
            text-align: center;
        }

        /* ── FOOTER ── */


        .formula {
            font-size: 11pt;
            line-height: 1.8;
        }

        .kkm-legend {
            font-size: 11pt;
            margin-top: 4px;
        }





        /* ── KERTAS F4 ── */
        @page {
            size: 215mm 330mm portrait;
            margin: 3mm 3mm 4mm 4mm;
        }

        @media print {
            body {
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
        }
    </style>
</head>

<body>
    <div class="page">

        {{-- HEADER --}}
        <div class="header">
            <h2>Daftar Nilai Siswa</h2>
            <h3>SMKS AL MUHAJIRIN</h3>
        </div>

        {{-- META --}}
        <table class="meta-grid">
            <tr>
                <td class="lbl">Kelas</td>
                <td class="sep">:</td>
                <td class="val">{{ $pembelajaran->kelas->nama_kelas ?? '-' }}</td>
                <td class="gap"></td>
                <td class="lbl">Semester</td>
                <td class="sep">:</td>
                <td class="val">{{ ucfirst($semester) }}</td>
            </tr>
            <tr>
                <td class="lbl">Mata Pelajaran</td>
                <td class="sep">:</td>
                <td class="val">{{ $pembelajaran->mataPelajaran->nama ?? '-' }}</td>
                <td class="gap"></td>
                <td class="lbl">Tahun Pelajaran</td>
                <td class="sep">:</td>
                <td class="val">{{ $tahunPelajaran ?? '2025 / 2026' }}</td>
            </tr>
            <tr>
                <td class="lbl">Guru</td>
                <td class="sep">:</td>
                <td class="val">{{ $pembelajaran->guru->nama ?? '-' }}</td>
                <td class="gap"></td>
                <td></td>
                <td></td>
                <td></td>
            </tr>
        </table>

        {{-- TABLE NILAI --}}
        <table class="nilai-table">
            <colgroup>
                <col class="w-urt">
                <col class="w-nipd">
                <col class="w-nama">
                @for ($p = 1; $p <= $jmlPertemuan; $p++)
                    <col class="w-pt">
                @endfor
                <col class="w-mir">
                <col class="w-mir">
                <col class="w-mir">
                <col class="w-mir">
            </colgroup>

            <thead>
                <tr>
                    <th colspan="2" class="th-nomor">Nomor</th>

                    <th rowspan="2" class="th-nama-siswa">Nama Siswa</th>

                    <th colspan="{{ $jmlPertemuan }}" class="th-grup-tugas">
                        Nilai Tugas / Ulangan Harian
                    </th>

                    {{-- 4 kolom vertikal, rowspan=2 — sesuai gambar referensi --}}
                    <th rowspan="2" class="th-vert w-mir">
                        <span>Rata-rata Nilai Tugas</span>
                    </th>
                    <th rowspan="2" class="th-vert w-mir">
                        <span>Nilai UTS</span>
                    </th>
                    <th rowspan="2" class="th-vert w-mir">
                        <span>Nilai PAS</span>
                    </th>
                    <th rowspan="2" class="th-vert w-mir">
                        <span>Nilai Akhir</span>
                    </th>
                </tr>

                <tr>
                    <th class="th-sub w-urt">URT</th>
                    <th class="th-sub w-nipd">NIPD</th>

                    @for ($p = 1; $p <= $jmlPertemuan; $p++)
                        <th class="th-pt-normal w-pt">P-{{ $p }}</th>
                    @endfor
                </tr>
            </thead>

            <tbody>
                @foreach ($siswas as $i => $s)
                    @php
                        $n = $nilaiMap[$s->id] ?? null;
                        $pertemuan = $n ? $n->nilai_pertemuan ?? [] : [];
                        $vals = array_filter($pertemuan, fn($v) => $v !== null && $v !== '');
                        $rataP = count($vals) ? round(array_sum($vals) / count($vals), 1) : null;
                        $uts = $n ? $n->nilai_uts : null;
                        $pas = $n ? $n->nilai_pas : null;
                        $akhir =
                            $rataP !== null || $uts || $pas
                                ? round(($rataP ?? 0) * 0.4 + ($uts ?? 0) * 0.3 + ($pas ?? 0) * 0.3, 1)
                                : null;
                        $kelasA = $akhir === null ? '' : ($akhir >= 75 ? 'lulus' : ($akhir >= 60 ? 'cukup' : 'kurang'));
                    @endphp
                    <tr class="data-row">
                        <td class="col-no">{{ $i + 1 }}</td>
                        <td class="col-nipd">{{ $s->niss }}</td>
                        <td class="col-nama">{{ $s->nama_lengkap }}</td>
                        @for ($p = 1; $p <= $jmlPertemuan; $p++)
                            <td class="col-pt">{{ $pertemuan[$p] ?? '' }}</td>
                        @endfor
                        <td class="col-mir" style="font-weight:600;">{{ $rataP ?? '' }}</td>
                        <td class="col-mir">{{ $uts ?? '' }}</td>
                        <td class="col-mir">{{ $pas ?? '' }}</td>
                        <td class="col-mir {{ $kelasA }}" style="font-weight:700;">{{ $akhir ?? '' }}</td>
                    </tr>
                @endforeach

                {{-- Baris kosong s/d 20 --}}
                @for ($e = $siswas->count() + 1; $e <= 20; $e++)
                    <tr class="empty-row">
                        <td class="col-no">{{ $e }}</td>
                        <td class="col-nipd"></td>
                        <td class="col-nama"></td>
                        @for ($p = 1; $p <= $jmlPertemuan; $p++)
                            <td class="col-pt"></td>
                        @endfor
                        <td class="col-mir"></td>
                        <td class="col-mir"></td>
                        <td class="col-mir"></td>
                        <td class="col-mir"></td>
                    </tr>
                @endfor
            </tbody>
        </table>

        {{-- FOOTER --}}
        <table style="width:100%; margin-top:6px;">
            <tr>
                <td style="width:60%;"></td>
                <td style="width:25%; text-align:center;">
                    <div style="font-weight:700; text-transform:uppercase; letter-spacing:.04em; margin-bottom:52px;">
                        Guru Mapel</div>
                    <div
                        style="width:120px; border-top:0.8px solid #000; padding-top:3px; font-size:10pt; text-align:center; margin:0 auto;">
                        {{ $pembelajaran->guru->nama ?? '..............................' }}
                    </div>
                </td>
            </tr>
        </table>

    </div>
</body>

</html>
