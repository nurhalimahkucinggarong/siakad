<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Cetak Semua Rapor – {{ $kelas->nama_kelas }} – Sem. {{ ucfirst($semester) }} {{ $tahunAjaran }}</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');

        *,
        *::before,
        *::after {
            box-sizing: border-box;
            margin: 0;
            padding: 0
        }

        :root {
            --navy: #1e1b4b;
            --ink: #1f2937;
            --ink-3: #6b7280;
            --ink-4: #9ca3af;
            --border: #e5e7eb;
            --surface: #f9fafb;
            --emerald: #059669;
            --amber: #d97706;
            --rose: #dc2626;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: #e5e7eb;
            color: var(--ink);
        }

        .ctrl-bar {
            background: var(--navy);
            padding: 12px 28px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            flex-wrap: wrap;
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .ctrl-title {
            font-size: .9rem;
            font-weight: 800;
            color: white;
        }

        .ctrl-sub {
            font-size: .72rem;
            color: rgba(255, 255, 255, .45);
            margin-top: 2px;
        }

        .ctrl-actions {
            display: flex;
            gap: 8px;
        }

        .btn-ctrl {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 8px 16px;
            border-radius: 9px;
            border: none;
            font-size: .8rem;
            font-weight: 700;
            font-family: inherit;
            cursor: pointer;
            text-decoration: none;
            transition: all .2s;
        }

        .btn-ctrl svg {
            width: 14px;
            height: 14px;
            stroke: currentColor;
            fill: none;
            stroke-width: 2;
        }

        .btn-print {
            background: linear-gradient(135deg, #6366f1, #3b82f6);
            color: white;
            box-shadow: 0 4px 12px rgba(99, 102, 241, .3);
        }

        .btn-back {
            background: rgba(255, 255, 255, .1);
            color: white;
            border: 1px solid rgba(255, 255, 255, .2);
        }

        @media print {
            .ctrl-bar {
                display: none !important;
            }

            body {
                background: white;
            }

            .rapor-paper {
                margin: 0 !important;
                box-shadow: none !important;
                border-radius: 0 !important;
                padding: 10mm 12mm 14mm !important;
            }

            .page-break {
                page-break-after: always;
            }

            .page-break:last-child {
                page-break-after: avoid;
            }
        }

        .rapor-paper {
            width: 210mm;
            min-height: 297mm;
            margin: 24px auto 0;
            background: white;
            box-shadow: 0 8px 48px rgba(0, 0, 0, .15);
            border-radius: 4px;
            padding: 14mm 16mm 18mm;
        }

        .rapor-paper+.rapor-paper {
            margin-top: 0;
        }

        /* Kop */
        .kop {
            display: flex;
            align-items: center;
            gap: 14px;
            padding-bottom: 10px;
            border-bottom: 3px solid var(--navy);
            margin-bottom: 4px;
        }

        .kop-logo {
            width: 50px;
            height: 50px;
            border-radius: 13px;
            flex-shrink: 0;
            border: 2px solid var(--navy);
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #1e1b4b, #6366f1);
        }

        .kop-logo svg {
            width: 24px;
            height: 24px;
            stroke: white;
            fill: none;
            stroke-width: 1.6;
        }

        .kop-text {
            flex: 1;
        }

        .kop-nama {
            font-size: 1.05rem;
            font-weight: 800;
            color: var(--navy);
        }

        .kop-alamat {
            font-size: .65rem;
            color: var(--ink-3);
            margin-top: 2px;
            line-height: 1.5;
        }

        .kop-doc {
            text-align: right;
            flex-shrink: 0;
        }

        .kop-doc-judul {
            font-size: .95rem;
            font-weight: 800;
            color: var(--navy);
        }

        .kop-doc-sub {
            font-size: .65rem;
            color: var(--ink-3);
            margin-top: 2px;
        }

        .stripe {
            height: 4px;
            background: linear-gradient(90deg, #1e1b4b 0%, #6366f1 40%, #3b82f6 70%, #06b6d4 100%);
            margin-bottom: 12px;
        }

        /* Info siswa */
        .info-siswa {
            display: grid;
            grid-template-columns: 1fr 1fr;
            border: 1.5px solid var(--border);
            border-radius: 8px;
            overflow: hidden;
            margin-bottom: 12px;
            font-size: .77rem;
        }

        .is-half {
            border-right: 1px solid var(--border);
        }

        .is-half:last-child {
            border-right: none;
        }

        .is-row {
            display: flex;
            border-bottom: 1px solid var(--border);
            min-height: 26px;
        }

        .is-row:last-child {
            border-bottom: none;
        }

        .is-key {
            width: 110px;
            flex-shrink: 0;
            padding: 4px 8px;
            background: var(--surface);
            font-weight: 700;
            color: var(--ink-3);
            border-right: 1px solid var(--border);
            display: flex;
            align-items: center;
            font-size: .72rem;
        }

        .is-val {
            padding: 4px 8px;
            color: var(--ink);
            display: flex;
            align-items: center;
            font-weight: 500;
        }

        /* Section title */
        .sec-title {
            font-size: .63rem;
            font-weight: 800;
            letter-spacing: .1em;
            text-transform: uppercase;
            color: #6366f1;
            margin-bottom: 6px;
            padding-bottom: 3px;
            border-bottom: 2px solid #e0e7ff;
            display: inline-block;
        }

        /* Tabel nilai */
        .nilai-tbl {
            width: 100%;
            border-collapse: collapse;
            font-size: .68rem;
            margin-bottom: 12px;
        }

        .nilai-tbl thead tr.tr-main {
            background: var(--navy);
        }

        .nilai-tbl thead tr.tr-main th {
            color: white;
            padding: 5px 6px;
            font-weight: 700;
            font-size: .6rem;
            text-align: center;
        }

        .nilai-tbl thead tr.tr-main th:nth-child(2) {
            text-align: left;
        }

        .nilai-tbl thead tr.tr-sub {
            background: #312e81;
        }

        .nilai-tbl thead tr.tr-sub th {
            color: #c7d2fe;
            padding: 3px 6px;
            font-weight: 600;
            font-size: .58rem;
            text-align: center;
        }

        .tr-group td {
            background: #eef2ff;
            font-weight: 800;
            font-size: .68rem;
            color: #3730a3;
            padding: 4px 7px;
            border: 1px solid #c7d2fe;
        }

        .nilai-tbl tbody tr td {
            padding: 4px 6px;
            border-bottom: 1px solid #f3f4f6;
            text-align: center;
            vertical-align: middle;
            line-height: 1.3;
        }

        .nilai-tbl tbody tr:nth-child(even):not(.tr-group) td {
            background: var(--surface);
        }

        .nilai-tbl tbody tr:last-child td {
            border-bottom: none;
        }

        .nilai-tbl tfoot td {
            background: #eef2ff;
            font-weight: 800;
            border-top: 2px solid #c7d2fe;
            padding: 5px 6px;
            font-size: .7rem;
        }

        .cell-mapel {
            font-weight: 700;
            color: var(--ink);
            text-align: left;
        }

        .cell-guru {
            font-size: .58rem;
            color: var(--ink-4);
        }

        .cell-kkm {
            text-align: center;
            color: var(--ink-3);
            font-weight: 600;
        }

        .cell-angka {
            text-align: center;
            font-weight: 800;
        }

        .cell-desk {
            font-size: .6rem;
            color: var(--ink-3);
            text-align: left;
            line-height: 1.4;
            max-width: 120px;
        }

        .angka-lulus {
            color: #059669;
        }

        .angka-gagal {
            color: #dc2626;
        }

        .angka-empty {
            color: #d1d5db;
        }

        .pred-pill {
            display: inline-block;
            padding: 1px 5px;
            border-radius: 4px;
            font-size: .6rem;
            font-weight: 800;
        }

        .pA,
        .pAm {
            background: #ccfbf1;
            color: #0f766e;
        }

        .pBp,
        .pB,
        .pBm {
            background: #dbeafe;
            color: #1e40af;
        }

        .pCp,
        .pC,
        .pCm {
            background: #fef9c3;
            color: #854d0e;
        }

        .pD {
            background: #fee2e2;
            color: #991b1b;
        }

        .pE,
        .px {
            background: #f3f4f6;
            color: #9ca3af;
        }

        /* Absensi */
        .absen-tbl {
            border-collapse: collapse;
            font-size: .72rem;
            width: 200px;
            margin-bottom: 12px;
        }

        .absen-tbl td {
            border: 1px solid var(--border);
            padding: 4px 8px;
        }

        .absen-tbl td:first-child {
            font-weight: 600;
            color: var(--ink-3);
        }

        .absen-tbl td:nth-child(2) {
            text-align: center;
            width: 14px;
            color: var(--ink-4);
        }

        .absen-tbl td:nth-child(3) {
            text-align: right;
            font-weight: 800;
            width: 40px;
        }

        .absen-tbl td:last-child {
            color: var(--ink-4);
            width: 40px;
        }

        /* Catatan ortu */
        .catatan-ortu-box {
            border: 1.5px solid var(--border);
            border-radius: 7px;
            padding: 8px 10px;
            min-height: 60px;
            font-size: .72rem;
            color: var(--ink-3);
            line-height: 1.6;
            margin-bottom: 12px;
        }

        /* Status */
        .status-bar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 6px 12px;
            border-radius: 7px;
            margin-bottom: 10px;
            font-size: .76rem;
            font-weight: 700;
            border: 1.5px solid;
        }

        .status-naik {
            background: #f0fdf4;
            border-color: #86efac;
            color: #065f46;
        }

        .status-tinggal {
            background: #fff5f5;
            border-color: #fca5a5;
            color: #991b1b;
        }

        .status-pending {
            background: #fffbeb;
            border-color: #fde68a;
            color: #92400e;
        }

        /* Ekskul */
        .ekskul-tbl {
            width: 100%;
            border-collapse: collapse;
            font-size: .7rem;
            margin-bottom: 12px;
        }

        .ekskul-tbl th {
            background: var(--surface);
            border: 1px solid var(--border);
            padding: 4px 8px;
            font-weight: 700;
            color: var(--ink-3);
            text-align: center;
            font-size: .65rem;
        }

        .ekskul-tbl th:first-child {
            width: 32px;
        }

        .ekskul-tbl th:nth-child(2) {
            text-align: left;
            width: 160px;
        }

        .ekskul-tbl td {
            border: 1px solid var(--border);
            padding: 5px 8px;
            font-size: .7rem;
            vertical-align: middle;
        }

        .ekskul-tbl td:first-child {
            text-align: center;
            font-weight: 700;
            color: var(--ink-3);
        }

        /* TTD */
        .ttd-wrap {
            display: grid;
            grid-template-columns: 1fr 1fr 1fr;
            margin-top: 10px;
            padding-top: 8px;
            border-top: 1.5px solid var(--border);
        }

        .ttd-col {
            text-align: center;
            padding: 0 8px;
        }

        .ttd-col+.ttd-col {
            border-left: 1px solid var(--border);
        }

        .ttd-title {
            font-size: .67rem;
            font-weight: 700;
            color: var(--ink-3);
            margin-bottom: 38px;
            line-height: 1.4;
        }

        .ttd-garis {
            display: inline-block;
            min-width: 120px;
            border-top: 1.5px solid var(--ink);
            padding-top: 4px;
        }

        .ttd-name {
            font-size: .72rem;
            font-weight: 800;
            color: var(--navy);
        }

        .ttd-nip {
            font-size: .62rem;
            color: var(--ink-4);
            margin-top: 2px;
        }

        .rp-footer {
            margin-top: 10px;
            padding-top: 6px;
            border-top: 1px solid var(--border);
            font-size: .6rem;
            color: var(--ink-4);
            text-align: center;
        }
    </style>
</head>

<body>

    {{-- Control bar --}}
    <div class="ctrl-bar">
        <div>
            <div class="ctrl-title">Cetak Semua Rapor — {{ $kelas->nama_kelas }}</div>
            <div class="ctrl-sub">Semester {{ ucfirst($semester) }} · TA {{ $tahunAjaran }}/{{ $tahunAjaran + 1 }} ·
                {{ $dataSiswa->count() }} siswa</div>
        </div>
        <div class="ctrl-actions">
            <a href="{{ route('raport-wali-kelas.index') }}?kelas_id={{ $kelas->id }}&semester={{ $semester }}&tahun_ajaran={{ $tahunAjaran }}"
                class="btn-ctrl btn-back">
                <svg viewBox="0 0 24 24">
                    <polyline points="15 18 9 12 15 6" />
                </svg>Kembali
            </a>
            <button onclick="window.print()" class="btn-ctrl btn-print">
                <svg viewBox="0 0 24 24">
                    <polyline points="6 9 6 2 18 2 18 9" />
                    <path d="M6 18H4a2 2 0 01-2-2v-5a2 2 0 012-2h16a2 2 0 012 2v5a2 2 0 01-2 2h-2" />
                    <rect x="6" y="14" width="12" height="8" />
                </svg>
                Cetak Semua / Simpan PDF
            </button>
        </div>
    </div>

    @foreach ($dataSiswa as $d)
        @php
            $siswa = $d['siswa'];
            $nilaiMap = $d['nilaiMap'];
            $catatan = $d['catatan'];
            $peringkat = $peringkatMap[$siswa->id] ?? null;

            // Absensi dari catatan_wali_kelas
            $totalSakit = $catatan->sakit_hari ?? 0;
            $totalIzin = $catatan->izin_hari ?? 0;
            $totalAlpha = $catatan->alpha_hari ?? 0;

            // Hitung rata-rata dari rapor_guru (nilai_pengetahuan + nilai_keterampilan)
            $allNilai = collect();
            foreach ($pembelajaran as $p) {
                $n = $nilaiMap[$p->mata_pelajaran_id] ?? null;
                if ($n?->nilai_pengetahuan) {
                    $allNilai->push($n->nilai_pengetahuan);
                }
                if ($n?->nilai_keterampilan) {
                    $allNilai->push($n->nilai_keterampilan);
                }
            }
            $rataRata = $allNilai->count() ? round($allNilai->avg(), 1) : null;
            $predikatRata = $rataRata ? \App\Http\Controllers\RaporWaliKelasController::hitungPredikat($rataRata) : '—';

            $predCls = fn($v) => match ($v) {
                'A' => 'pA',
                'A-' => 'pAm',
                'B+' => 'pBp',
                'B' => 'pB',
                'B-' => 'pBm',
                'C+', 'C', 'C-' => 'pCp',
                'D' => 'pD',
                'E' => 'pE',
                default => 'px',
            };
        @endphp

        <div class="rapor-paper page-break">

            {{-- Kop --}}
            <div class="kop">
                <div class="kop-logo">
                    <svg viewBox="0 0 24 24">
                        <path d="M12 14l9-5-9-5-9 5 9 5z" />
                        <path
                            d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z" />
                    </svg>
                </div>
                <div class="kop-text">
                    <div class="kop-nama">SMKS AL MUHAJIRIN AROSBAYA</div>
                    <div class="kop-alamat">Jl. Aermata Dusun Paserean Desa Buduran, Bangkalan · Telp (031)
                        000-0000<br>NPSN: 00000000 · Akreditasi: B Baik</div>
                </div>
                <div class="kop-doc">
                    <div class="kop-doc-judul">LAPORAN HASIL BELAJAR SISWA</div>
                    <div class="kop-doc-sub">Wali Kelas · Sem. {{ ucfirst($semester) }} · TA
                        {{ $tahunAjaran }}/{{ $tahunAjaran + 1 }}</div>
                </div>
            </div>
            <div class="stripe"></div>

            {{-- Info Siswa --}}
            <div class="info-siswa">
                <div class="is-half">
                    <div class="is-row">
                        <div class="is-key">Nama Siswa</div>
                        <div class="is-val" style="font-weight:800;">{{ $siswa->nama_lengkap }}</div>
                    </div>
                    <div class="is-row">
                        <div class="is-key">NIS / NISN</div>
                        <div class="is-val">{{ $siswa->niss ?? '—' }} / {{ $siswa->nisn ?? '—' }}</div>
                    </div>
                    <div class="is-row" style="border-bottom:none;">
                        <div class="is-key">Kelas</div>
                        <div class="is-val">{{ $kelas->nama_kelas }}</div>
                    </div>
                </div>
                <div class="is-half">
                    <div class="is-row">
                        <div class="is-key">Semester</div>
                        <div class="is-val">{{ ucfirst($semester) }}</div>
                    </div>
                    <div class="is-row">
                        <div class="is-key">Tahun Ajaran</div>
                        <div class="is-val">{{ $tahunAjaran }}/{{ $tahunAjaran + 1 }}</div>
                    </div>
                    <div class="is-row" style="border-bottom:none;">
                        <div class="is-key">Wali Kelas</div>
                        <div class="is-val">{{ $kelas->wali_kelas ?? '—' }}</div>
                    </div>
                </div>
            </div>

            {{-- A. Sikap --}}
            <div class="sec-title">A. Sikap</div>
            <div class="catatan-ortu-box" style="margin-bottom:10px;min-height:40px;">
                {{ $catatan->catatan_perilaku ?? 'Selalu bersyukur dan berdoa sebelum melakukan kegiatan, memiliki toleransi, santun, disiplin dan tanggung jawab yang baik.' }}
            </div>

            {{-- B. Pengetahuan & Keterampilan --}}
            <div class="sec-title">B. Pengetahuan dan Keterampilan</div>
            <table class="nilai-tbl">
                <thead>
                    <tr class="tr-main">
                        <th rowspan="2" style="width:20px;">No</th>
                        <th rowspan="2" style="text-align:left;">Mata Pelajaran</th>
                        <th colspan="4" style="border-left:2px solid #4338ca;">Pengetahuan</th>
                        <th colspan="4" style="border-left:2px solid #4338ca;">Keterampilan</th>
                    </tr>
                    <tr class="tr-sub">
                        <th style="border-left:2px solid #4338ca;">KKM</th>
                        <th>Angka</th>
                        <th>Pred.</th>
                        <th>Deskripsi</th>
                        <th style="border-left:2px solid #4338ca;">KKM</th>
                        <th>Angka</th>
                        <th>Pred.</th>
                        <th>Deskripsi</th>
                    </tr>
                </thead>
                <tbody>
                    @php $no = 1; @endphp
                    @foreach ($mapelGroups as $groupName => $mapelList)
                        <tr class="tr-group">
                            <td colspan="10">{{ $groupName }}</td>
                        </tr>
                        @foreach ($mapelList as $p)
                            @php
                                $n = $nilaiMap[$p->mata_pelajaran_id] ?? null;
                                $kkm = $n?->kkm ?? 70;
                                $np = $n?->nilai_pengetahuan;
                                $nk = $n?->nilai_keterampilan;
                                $pp = $n?->predikat_pengetahuan;
                                $pk = $n?->predikat_keterampilan;
                                $dp = $n?->deskripsi_pengetahuan;
                                $dk = $n?->deskripsi_keterampilan;
                                $npCls = $np !== null ? ($np >= $kkm ? 'angka-lulus' : 'angka-gagal') : 'angka-empty';
                                $nkCls = $nk !== null ? ($nk >= $kkm ? 'angka-lulus' : 'angka-gagal') : 'angka-empty';
                            @endphp
                            <tr>
                                <td style="color:#9ca3af;font-weight:700;">{{ $no++ }}</td>
                                <td>
                                    <div class="cell-mapel">{{ $p->mataPelajaran->nama ?? '—' }}</div>
                                    <div class="cell-guru">{{ $p->guru->nama ?? '—' }}</div>
                                </td>
                                <td class="cell-kkm" style="border-left:2px solid #e0e7ff;">{{ $kkm }}</td>
                                <td class="cell-angka"><span
                                        class="{{ $npCls }}">{{ $np !== null ? number_format($np, 0) : '—' }}</span>
                                </td>
                                <td>
                                    @if ($pp)
                                        <span
                                        class="pred-pill {{ $predCls($pp) }}">{{ $pp }}</span>@else<span
                                            style="color:#d1d5db;">—</span>
                                    @endif
                                </td>
                                <td class="cell-desk">{{ $dp ?: '—' }}</td>
                                <td class="cell-kkm" style="border-left:2px solid #e0e7ff;">{{ $kkm }}</td>
                                <td class="cell-angka"><span
                                        class="{{ $nkCls }}">{{ $nk !== null ? number_format($nk, 0) : '—' }}</span>
                                </td>
                                <td>
                                    @if ($pk)
                                        <span
                                        class="pred-pill {{ $predCls($pk) }}">{{ $pk }}</span>@else<span
                                            style="color:#d1d5db;">—</span>
                                    @endif
                                </td>
                                <td class="cell-desk">{{ $dk ?: '—' }}</td>
                            </tr>
                        @endforeach
                    @endforeach
                </tbody>
                @if ($rataRata)
                    <tfoot>
                        <tr>
                            <td></td>
                            <td style="text-align:left;font-weight:800;">Rata-rata</td>
                            <td></td>
                            <td style="text-align:center;color:#4338ca;">{{ number_format($rataRata, 1) }}</td>
                            <td><span class="pred-pill {{ $predCls($predikatRata) }}">{{ $predikatRata }}</span></td>
                            <td></td>
                            <td></td>
                            <td style="text-align:center;color:#4338ca;">{{ number_format($rataRata, 1) }}</td>
                            <td><span class="pred-pill {{ $predCls($predikatRata) }}">{{ $predikatRata }}</span></td>
                            <td></td>
                        </tr>
                    </tfoot>
                @endif
            </table>

            {{-- 1. Ekstrakulikuler --}}
            <div class="sec-title">1. Pengembangan Diri dan Kepribadian</div>
            <table class="ekskul-tbl">
                <thead>
                    <tr>
                        <th>No</th>
                        <th style="text-align:left;">Kegiatan Ekstrakulikuler</th>
                        <th style="text-align:left;">Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                    @if ($catatan?->ekstrakulikuler)
                        <tr>
                            <td>1.</td>
                            <td style="font-weight:700;text-transform:uppercase;">
                                {{ strtoupper($catatan->ekstrakulikuler) }}</td>
                            <td>{{ $catatan->prestasi ?? 'Melaksanakan kegiatan ekstrakulikuler dengan Baik' }}</td>
                        </tr>
                    @else
                        <tr>
                            <td colspan="3" style="text-align:center;color:#9ca3af;">—</td>
                        </tr>
                    @endif
                </tbody>
            </table>

            {{-- 2. Ketidakhadiran --}}
            <div class="sec-title">2. Ketidakhadiran :</div>
            <table class="absen-tbl">
                <tbody>
                    <tr>
                        <td>1. Sakit</td>
                        <td>:</td>
                        <td>{{ $totalSakit }}</td>
                        <td>hari</td>
                    </tr>
                    <tr>
                        <td>2. Izin</td>
                        <td>:</td>
                        <td>{{ $totalIzin }}</td>
                        <td>hari</td>
                    </tr>
                    <tr>
                        <td>3. Tanpa Keterangan</td>
                        <td>:</td>
                        <td>{{ $totalAlpha }}</td>
                        <td>hari</td>
                    </tr>
                </tbody>
            </table>

            {{-- 3. Catatan Orang Tua --}}
            <div class="sec-title">3. Catatan untuk perhatian orang tua/wali</div>
            <div class="catatan-ortu-box">
                {{ $catatan?->catatan_ortu ?? 'Tidak ada catatan khusus.' }}
            </div>

            {{-- Status --}}
            @if (($catatan?->status_naik_kelas ?? 'pending') !== 'pending')
                @php
                    $stCls = $catatan->status_naik_kelas === 'naik' ? 'status-naik' : 'status-tinggal';
                    $stLbl =
                        $catatan->status_naik_kelas === 'naik'
                            ? '✅ Dinyatakan NAIK KELAS'
                            : '❌ Dinyatakan TINGGAL KELAS';
                @endphp
                <div class="status-bar {{ $stCls }}"><span>Keputusan Wali
                        Kelas</span><strong>{{ $stLbl }}</strong></div>
            @endif

            {{-- TTD --}}
            <div class="ttd-wrap">
                <div class="ttd-col">
                    <div class="ttd-title">Mengetahui<br>Orang Tua / Wali</div>
                    <div>
                        <div class="ttd-garis"></div>
                    </div>
                    <div class="ttd-name">____________________</div>
                    <div class="ttd-nip">&nbsp;</div>
                </div>
                <div class="ttd-col">
                    <div class="ttd-title" style="text-align:center;">Bangkalan, {{ now()->format('d F Y') }}<br>Wali
                        Kelas</div>
                    <div>
                        <div class="ttd-garis"></div>
                    </div>
                    <div class="ttd-name">{{ $kelas->wali_kelas ?? '____________________' }}</div>
                    <div class="ttd-nip">NIP. _______________</div>
                </div>
                <div class="ttd-col">
                    <div class="ttd-title">Kepala Sekolah</div>
                    <div>
                        <div class="ttd-garis"></div>
                    </div>
                    <div class="ttd-name">Anang Sudarto, ST.MT</div>
                    <div class="ttd-nip">NIP. _______________</div>
                </div>
            </div>

            <div class="rp-footer">Dokumen diterbitkan via Sistem Informasi Akademik · Dicetak:
                {{ now()->format('d F Y, H:i') }} WIB</div>

        </div>{{-- /rapor-paper --}}
    @endforeach

</body>

</html>
