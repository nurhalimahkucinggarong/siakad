<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Raport – {{ $siswa->nama_lengkap }}</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');

        *,
        *::before,
        *::after {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: #e5e7eb;
            color: #111827;
            font-size: 11pt;
        }

        /* ── Control bar (layar saja) ── */
        .ctrl-bar {
            background: #1e1b4b;
            padding: 10px 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            flex-wrap: wrap;
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .ctrl-title {
            font-size: .88rem;
            font-weight: 800;
            color: white;
        }

        .ctrl-sub {
            font-size: .7rem;
            color: rgba(255, 255, 255, .45);
        }

        .ctrl-acts {
            display: flex;
            gap: 8px;
        }

        .btn-ctrl {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 7px 14px;
            border-radius: 8px;
            border: none;
            font-size: .78rem;
            font-weight: 700;
            font-family: inherit;
            cursor: pointer;
            text-decoration: none;
            transition: all .2s;
        }

        .btn-ctrl svg {
            width: 13px;
            height: 13px;
            stroke: currentColor;
            fill: none;
            stroke-width: 2;
        }

        .btn-print {
            background: linear-gradient(135deg, #6366f1, #3b82f6);
            color: white;
        }

        .btn-back {
            background: rgba(255, 255, 255, .12);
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

            .paper {
                margin: 0 !important;
                box-shadow: none !important;
                border-radius: 0 !important;
                padding: 8mm 10mm 10mm !important;
            }

            .page-break {
                page-break-after: always;
            }

            .page-break:last-child {
                page-break-after: avoid;
            }
        }

        /* ── Paper ── */
        .paper {
            width: 210mm;
            min-height: 297mm;
            margin: 20px auto 0;
            background: white;
            box-shadow: 0 6px 40px rgba(0, 0, 0, .15);
            padding: 10mm 12mm 12mm;
            position: relative;
        }

        .paper+.paper {
            margin-top: 0;
        }

        /* ════════════════════════════════════════
   KOP SEKOLAH
════════════════════════════════════════ */
        .kop {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 6px;
        }

        .kop-logo {
            width: 52px;
            height: 52px;
            flex-shrink: 0;
            border: 2px solid #1e1b4b;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #1e1b4b, #4338ca);
        }

        .kop-logo svg {
            width: 26px;
            height: 26px;
            stroke: white;
            fill: none;
            stroke-width: 1.6;
        }

        .kop-teks {
            flex: 1;
            text-align: center;
        }

        .kop-sekolah {
            font-size: 13pt;
            font-weight: 800;
            color: #1e1b4b;
            letter-spacing: .03em;
        }

        .kop-alamat {
            font-size: 7.5pt;
            color: #4b5563;
            margin-top: 2px;
            line-height: 1.5;
        }

        .kop-npsn {
            font-size: 7pt;
            color: #6b7280;
        }

        .kop-line {
            border: none;
            border-top: 3px solid #1e1b4b;
            margin: 6px 0 4px;
        }

        .kop-line-thin {
            border: none;
            border-top: 1px solid #1e1b4b;
            margin-bottom: 10px;
        }

        /* ════════════════════════════════════════
   JUDUL HALAMAN
════════════════════════════════════════ */
        .page-judul {
            text-align: center;
            font-size: 12pt;
            font-weight: 800;
            color: #1e1b4b;
            letter-spacing: .08em;
            text-transform: uppercase;
            margin-bottom: 12px;
        }

        /* ════════════════════════════════════════
   INFO SISWA (dua kolom seperti aslinya)
════════════════════════════════════════ */
        .info-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 0 24px;
            margin-bottom: 14px;
            font-size: 9pt;
        }

        .info-row {
            display: flex;
            gap: 0;
            line-height: 1.8;
        }

        .info-key {
            width: 110px;
            flex-shrink: 0;
            font-weight: 600;
            color: #374151;
        }

        .info-sep {
            margin-right: 6px;
            color: #374151;
        }

        .info-val {
            font-weight: 700;
            color: #111827;
        }

        /* ════════════════════════════════════════
   SECTION TITLE
════════════════════════════════════════ */
        .sec-title {
            font-size: 9.5pt;
            font-weight: 800;
            color: #1e1b4b;
            margin-bottom: 8px;
            padding-bottom: 3px;
            border-bottom: 1.5px solid #c7d2fe;
        }

        .sec-subtitle {
            font-size: 8.5pt;
            font-weight: 700;
            color: #374151;
            margin: 10px 0 6px;
            padding-left: 4px;
            border-left: 3px solid #6366f1;
        }

        /* ════════════════════════════════════════
   TABEL NILAI (Halaman 1)
   Format: KKM | Angka | Predikat | Deskripsi  (untuk Pengetahuan & Keterampilan)
════════════════════════════════════════ */
        .nilai-tbl {
            width: 100%;
            border-collapse: collapse;
            font-size: 8pt;
            margin-bottom: 10px;
        }

        /* Header utama */
        .nilai-tbl thead tr.tr-main {
            background: #1e1b4b;
        }

        .nilai-tbl thead tr.tr-main th {
            color: white;
            padding: 5px 6px;
            font-weight: 700;
            font-size: 8pt;
            vertical-align: middle;
        }

        .nilai-tbl thead tr.tr-sub {
            background: #312e81;
        }

        .nilai-tbl thead tr.tr-sub th {
            color: #c7d2fe;
            padding: 3px 6px;
            font-weight: 600;
            font-size: 7.5pt;
        }

        /* Row group header (Muatan Nasional, dll) */
        .tr-group td {
            background: #eef2ff;
            font-weight: 800;
            font-size: 8pt;
            color: #3730a3;
            padding: 5px 8px;
            border: 1px solid #c7d2fe;
        }

        /* Data rows */
        .nilai-tbl tbody tr td {
            padding: 5px 6px;
            border: 1px solid #e5e7eb;
            vertical-align: middle;
            line-height: 1.4;
        }

        .nilai-tbl tbody tr:nth-child(even):not(.tr-group) td {
            background: #fafafa;
        }

        .cell-no {
            text-align: center;
            width: 22px;
            color: #9ca3af;
            font-weight: 700;
        }

        .cell-mapel {
            font-weight: 700;
            color: #111827;
        }

        .cell-guru {
            font-size: 7pt;
            color: #9ca3af;
            margin-top: 1px;
        }

        .cell-kkm {
            text-align: center;
            width: 30px;
            color: #6b7280;
            font-weight: 600;
        }

        .cell-angka {
            text-align: center;
            width: 34px;
            font-weight: 800;
            font-size: 9pt;
        }

        .cell-pred {
            text-align: center;
            width: 28px;
        }

        .cell-desk {
            font-size: 7.5pt;
            color: #374151;
            line-height: 1.45;
        }

        /* KKM lulus / tidak lulus */
        .angka-lulus {
            color: #059669;
        }

        .angka-gagal {
            color: #dc2626;
        }

        .angka-empty {
            color: #d1d5db;
        }

        /* Predikat pill */
        .pred-pill {
            display: inline-block;
            padding: 1px 5px;
            border-radius: 4px;
            font-size: 7pt;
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

        /* Tabel rata-rata footer */
        .tbl-footer-row td {
            background: #eef2ff;
            font-weight: 800;
            border-top: 2px solid #c7d2fe;
            font-size: 8.5pt;
        }

        /* ════════════════════════════════════════
   HALAMAN 2 — CATATAN AKHIR SEMESTER
════════════════════════════════════════ */

        /* Tabel ekstrakulikuler */
        .ekskul-tbl {
            width: 100%;
            border-collapse: collapse;
            font-size: 9pt;
            margin-bottom: 14px;
        }

        .ekskul-tbl th {
            background: #f9fafb;
            border: 1px solid #e5e7eb;
            padding: 6px 10px;
            font-weight: 700;
            color: #374151;
            text-align: center;
            font-size: 8.5pt;
        }

        .ekskul-tbl th:first-child {
            width: 40px;
        }

        .ekskul-tbl th:nth-child(2) {
            width: 180px;
            text-align: left;
        }

        .ekskul-tbl td {
            border: 1px solid #e5e7eb;
            padding: 7px 10px;
            font-size: 8.5pt;
            vertical-align: middle;
        }

        .ekskul-tbl td:first-child {
            text-align: center;
            font-weight: 700;
            color: #6b7280;
        }

        /* Tabel ketidakhadiran */
        .absen-tbl {
            border-collapse: collapse;
            font-size: 9pt;
            width: 220px;
            margin-bottom: 14px;
        }

        .absen-tbl td {
            border: 1px solid #e5e7eb;
            padding: 5px 10px;
        }

        .absen-tbl td:first-child {
            font-weight: 600;
            color: #374151;
        }

        .absen-tbl td:nth-child(2) {
            text-align: center;
            width: 14px;
            color: #9ca3af;
        }

        .absen-tbl td:nth-child(3) {
            text-align: right;
            font-weight: 800;
            width: 40px;
        }

        .absen-tbl td:last-child {
            color: #9ca3af;
            width: 40px;
        }

        /* Catatan ortu */
        .catatan-box {
            border: 1.5px solid #e5e7eb;
            border-radius: 8px;
            padding: 10px 14px;
            min-height: 80px;
            font-size: 9pt;
            color: #374151;
            line-height: 1.7;
            margin-bottom: 14px;
        }

        .catatan-box.empty {
            color: #9ca3af;
            font-style: italic;
        }

        /* Status kenaikan kelas */
        .status-bar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 8px 14px;
            border-radius: 8px;
            margin-bottom: 12px;
            font-size: 9pt;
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

        /* Tanda tangan */
        .ttd-wrap {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 0;
            margin-top: 12px;
            padding-top: 12px;
            border-top: 1.5px solid #e5e7eb;
        }

        .ttd-col {
            text-align: center;
            padding: 0 8px;
        }

        .ttd-col+.ttd-col {
            border-left: 1px solid #e5e7eb;
        }

        .ttd-label {
            font-size: 8.5pt;
            font-weight: 600;
            color: #374151;
            margin-bottom: 50px;
            line-height: 1.5;
        }

        .ttd-garis {
            display: inline-block;
            min-width: 140px;
            border-top: 1.5px solid #111827;
            padding-top: 5px;
        }

        .ttd-name {
            font-size: 9pt;
            font-weight: 800;
            color: #1e1b4b;
        }

        .ttd-nip {
            font-size: 7.5pt;
            color: #9ca3af;
            margin-top: 2px;
        }

        /* Footer dokumen */
        .doc-footer {
            margin-top: 12px;
            padding-top: 6px;
            border-top: 1px solid #e5e7eb;
            font-size: 7pt;
            color: #9ca3af;
            text-align: center;
        }
    </style>
</head>

<body>

    {{-- Control bar --}}
    <div class="ctrl-bar">
        <div>
            <div class="ctrl-title">Preview Raport — {{ $siswa->nama_lengkap }}</div>
            <div class="ctrl-sub">Sem. {{ ucfirst($semester) }} · TA {{ $tahunAjaran }}/{{ $tahunAjaran + 1 }}</div>
        </div>
        <div class="ctrl-acts">
            <a href="{{ route('raport-wali-kelas.show', $siswa->id) }}?semester={{ $semester }}&tahun_ajaran={{ $tahunAjaran }}"
                class="btn-ctrl btn-back">
                <svg viewBox="0 0 24 24">
                    <polyline points="15 18 9 12 15 6" />
                </svg>
                Kembali
            </a>
            <button onclick="window.print()" class="btn-ctrl btn-print">
                <svg viewBox="0 0 24 24">
                    <polyline points="6 9 6 2 18 2 18 9" />
                    <path d="M6 18H4a2 2 0 01-2-2v-5a2 2 0 012-2h16a2 2 0 012 2v5a2 2 0 01-2 2h-2" />
                    <rect x="6" y="14" width="12" height="8" />
                </svg>
                Cetak / Simpan PDF
            </button>
        </div>
    </div>

    @php
        /* ── Helper predikat ── */
        $predClass = fn($v) => match ($v) {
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

        /* ── Rata-rata ── */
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

        /* ── Info kelas ── */
        $namaKelas = $kelas->nama_kelas ?? '—';
        $progKeahlian = $kelas->prog_keahlian ?? ($kelas->jurusan ?? 'Tek. Komp. dan Informatika');
        $namaWali = $kelas->wali_kelas ?? '—';
    @endphp

    {{-- ═══════════════════════════════════════════════
     HALAMAN 1 — CAPAIAN HASIL BELAJAR
═══════════════════════════════════════════════ --}}
    <div class="paper page-break">

        {{-- Kop --}}
        <div class="kop">
            <div class="kop-logo">
                <svg viewBox="0 0 24 24">
                    <path d="M12 14l9-5-9-5-9 5 9 5z" />
                    <path
                        d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z" />
                </svg>
            </div>
            <div class="kop-teks">
                <div class="kop-sekolah">SMKS AL MUHAJIRIN AROSBAYA</div>
                <div class="kop-alamat">Jl. Aermata Dusun Paserean Desa Buduran, Bangkalan, Madura</div>
                <div class="kop-npsn">NPSN: 00000000 · Akreditasi: B</div>
            </div>
        </div>
        <hr class="kop-line">
        <hr class="kop-line-thin">

        <div class="page-judul">Capaian Hasil Belajar</div>

        {{-- Info Siswa --}}
        <div class="info-grid">
            <div>
                <div class="info-row"><span class="info-key">Nama Sekolah</span><span class="info-sep">:</span><span
                        class="info-val">SMKS Al Muhajirin Arosbaya</span></div>
                <div class="info-row"><span class="info-key">Alamat</span><span class="info-sep">:</span><span
                        class="info-val">Paserean Buduran Bawah</span></div>
                <div class="info-row"><span class="info-key">Nama</span><span class="info-sep">:</span><span
                        class="info-val">{{ $siswa->nama_lengkap }}</span></div>
                <div class="info-row"><span class="info-key">NIS/NISN</span><span class="info-sep">:</span><span
                        class="info-val">{{ $siswa->nis ?? '—' }} / {{ $siswa->nisn ?? '—' }}</span></div>
            </div>
            <div>
                <div class="info-row"><span class="info-key">Kelas</span><span class="info-sep">:</span><span
                        class="info-val">{{ $namaKelas }}</span></div>
                <div class="info-row"><span class="info-key">Prog. Keahlian</span><span class="info-sep">:</span><span
                        class="info-val">{{ $progKeahlian }}</span></div>
                <div class="info-row"><span class="info-key">Semester</span><span class="info-sep">:</span><span
                        class="info-val">{{ $semester === 'ganjil' ? '5 (Lima)' : '6 (Enam)' }}</span></div>
                <div class="info-row"><span class="info-key">Tahun Pelajaran</span><span class="info-sep">:</span><span
                        class="info-val">{{ $tahunAjaran }}/{{ $tahunAjaran + 1 }}</span></div>
            </div>
        </div>

        {{-- A. Sikap --}}
        <div class="sec-title">A. Sikap</div>
        <div class="catatan-box {{ !$catatan?->catatan_perilaku ? 'empty' : '' }}"
            style="min-height:54px;margin-bottom:12px;">
            {{ $catatan?->catatan_perilaku ?? 'Selalu bersyukur dan berdoa sebelum melakukan kegiatan, memiliki toleransi pada agama dan laat berbedah dengan baik serta Selalu bersyukur dan berdoa sebelum melakukan kegiatan serta memiliki sikap tolelan, santun, disiplin dan tanggung jawab yang baik, responsif dalam pergaulan' }}
        </div>

        {{-- B. Pengetahuan dan Keterampilan --}}
        <div class="sec-title">B. Pengetahuan dan Keterampilan</div>

        <table class="nilai-tbl">
            <thead>
                <tr class="tr-main">
                    <th rowspan="2" style="width:22px;">No</th>
                    <th rowspan="2" style="text-align:left;">Mata Pelajaran</th>
                    <th colspan="4" style="text-align:center;border-left:2px solid #4338ca;">Pengetahuan</th>
                    <th colspan="4" style="text-align:center;border-left:2px solid #4338ca;">Keterampilan</th>
                </tr>
                <tr class="tr-sub">
                    <th style="border-left:2px solid #4338ca;width:28px;">KKM</th>
                    <th style="width:34px;">Angka</th>
                    <th style="width:26px;">Pred.</th>
                    <th>Deskripsi</th>
                    <th style="border-left:2px solid #4338ca;width:28px;">KKM</th>
                    <th style="width:34px;">Angka</th>
                    <th style="width:26px;">Pred.</th>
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

                            $npClass = $np !== null ? ($np >= $kkm ? 'angka-lulus' : 'angka-gagal') : 'angka-empty';
                            $nkClass = $nk !== null ? ($nk >= $kkm ? 'angka-lulus' : 'angka-gagal') : 'angka-empty';
                        @endphp
                        <tr>
                            <td class="cell-no">{{ $no++ }}</td>
                            <td>
                                <div class="cell-mapel">{{ $p->mataPelajaran->nama ?? '—' }}</div>
                                <div class="cell-guru">Guru : {{ $p->guru->nama ?? '—' }}</div>
                            </td>
                            {{-- Pengetahuan --}}
                            <td class="cell-kkm" style="border-left:2px solid #e0e7ff;">{{ $kkm }}</td>
                            <td class="cell-angka"><span
                                    class="{{ $npClass }}">{{ $np !== null ? number_format($np, 0) : '—' }}</span>
                            </td>
                            <td class="cell-pred">
                                @if ($pp)
                                    <span class="pred-pill {{ $predClass($pp) }}">{{ $pp }}</span>
                                @else
                                    <span style="color:#d1d5db;">—</span>
                                @endif
                            </td>
                            <td class="cell-desk">{{ $dp ?: '—' }}</td>
                            {{-- Keterampilan --}}
                            <td class="cell-kkm" style="border-left:2px solid #e0e7ff;">{{ $kkm }}</td>
                            <td class="cell-angka"><span
                                    class="{{ $nkClass }}">{{ $nk !== null ? number_format($nk, 0) : '—' }}</span>
                            </td>
                            <td class="cell-pred">
                                @if ($pk)
                                    <span class="pred-pill {{ $predClass($pk) }}">{{ $pk }}</span>
                                @else
                                    <span style="color:#d1d5db;">—</span>
                                @endif
                            </td>
                            <td class="cell-desk">{{ $dk ?: '—' }}</td>
                        </tr>
                    @endforeach
                @endforeach
            </tbody>
            {{-- Rata-rata --}}
            @if ($rataRata)
                <tfoot>
                    <tr class="tbl-footer-row">
                        <td></td>
                        <td style="font-weight:800;">Rata-rata</td>
                        <td></td>
                        <td class="cell-angka" style="color:#4338ca;">{{ number_format($rataRata, 1) }}</td>
                        <td class="cell-pred">
                            @php $prClass = $predClass($predikatRata); @endphp
                            <span class="pred-pill {{ $prClass }}">{{ $predikatRata }}</span>
                        </td>
                        <td></td>
                        <td></td>
                        <td class="cell-angka" style="color:#4338ca;">{{ number_format($rataRata, 1) }}</td>
                        <td class="cell-pred"><span class="pred-pill {{ $prClass }}">{{ $predikatRata }}</span>
                        </td>
                        <td></td>
                    </tr>
                </tfoot>
            @endif
        </table>

        {{-- Peringkat & catatan akademik kecil --}}
        @if ($peringkat || $catatan?->catatan_akademik)
            <div style="display:flex;gap:20px;margin-bottom:8px;align-items:flex-start;font-size:8.5pt;">
                @if ($peringkat)
                    <div
                        style="border:1.5px solid #e0e7ff;border-radius:8px;padding:6px 14px;text-align:center;min-width:80px;">
                        <div style="font-size:1.3rem;font-weight:800;color:#4338ca;">{{ $peringkat }}</div>
                        <div style="font-size:7pt;color:#9ca3af;text-transform:uppercase;letter-spacing:.06em;">
                            Peringkat</div>
                    </div>
                @endif
                @if ($catatan?->catatan_akademik)
                    <div style="flex:1;color:#374151;line-height:1.6;font-size:8pt;">
                        <strong>Catatan Akademik:</strong> {{ $catatan->catatan_akademik }}
                    </div>
                @endif
            </div>
        @endif

        <div class="doc-footer">Halaman 1 dari 2 · Rapor Wali Kelas · SMKS Al Muhajirin Arosbaya · Dicetak:
            {{ now()->format('d F Y') }}</div>
    </div>{{-- /paper halaman 1 --}}


    {{-- ═══════════════════════════════════════════════
     HALAMAN 2 — CATATAN AKHIR SEMESTER
═══════════════════════════════════════════════ --}}
    <div class="paper page-break">

        {{-- Kop --}}
        <div class="kop">
            <div class="kop-logo">
                <svg viewBox="0 0 24 24">
                    <path d="M12 14l9-5-9-5-9 5 9 5z" />
                    <path
                        d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z" />
                </svg>
            </div>
            <div class="kop-teks">
                <div class="kop-sekolah">SMKS AL MUHAJIRIN AROSBAYA</div>
                <div class="kop-alamat">Jl. Aermata Dusun Paserean Desa Buduran, Bangkalan, Madura</div>
                <div class="kop-npsn">NPSN: 00000000 · Akreditasi: B</div>
            </div>
        </div>
        <hr class="kop-line">
        <hr class="kop-line-thin">

        <div class="page-judul">Catatan Akhir Semester</div>

        {{-- Info Siswa --}}
        <div class="info-grid" style="margin-bottom:18px;">
            <div>
                <div class="info-row"><span class="info-key">Nama Sekolah</span><span class="info-sep">:</span><span
                        class="info-val">SMKS Al Muhajirin Arosbaya</span></div>
                <div class="info-row"><span class="info-key">Alamat</span><span class="info-sep">:</span><span
                        class="info-val">Paserean Buduran Bawah</span></div>
                <div class="info-row"><span class="info-key">Nama</span><span class="info-sep">:</span><span
                        class="info-val">{{ $siswa->nama_lengkap }}</span></div>
                <div class="info-row"><span class="info-key">NIS/NISN</span><span class="info-sep">:</span><span
                        class="info-val">{{ $siswa->nis ?? '—' }} / {{ $siswa->nisn ?? '—' }}</span></div>
            </div>
            <div>
                <div class="info-row"><span class="info-key">Kelas</span><span class="info-sep">:</span><span
                        class="info-val">{{ $namaKelas }}</span></div>
                <div class="info-row"><span class="info-key">Prog. Keahlian</span><span
                        class="info-sep">:</span><span class="info-val">{{ $progKeahlian }}</span></div>
                <div class="info-row"><span class="info-key">Semester</span><span class="info-sep">:</span><span
                        class="info-val">{{ $semester === 'ganjil' ? '5 (Lima)' : '6 (Enam)' }}</span></div>
                <div class="info-row"><span class="info-key">Tahun Pelajaran</span><span
                        class="info-sep">:</span><span
                        class="info-val">{{ $tahunAjaran }}/{{ $tahunAjaran + 1 }}</span></div>
            </div>
        </div>

        {{-- 1. Pengembangan Diri dan Kepribadian (Ekstrakulikuler) --}}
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
                    @foreach (explode(',', $catatan->ekstrakulikuler) as $idx => $ekskul)
                        <tr>
                            <td>{{ $idx + 1 }}.</td>
                            <td style="font-weight:700;text-transform:uppercase;">{{ strtoupper(trim($ekskul)) }}</td>
                            <td>{{ $catatan->prestasi ?? 'Melaksanakan kegiatan ekstrakulikuler dengan Baik' }}</td>
                        </tr>
                    @endforeach
                @else
                    <tr>
                        <td style="text-align:center;color:#9ca3af;" colspan="3">—</td>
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
                    <td>{{ $catatan?->sakit_hari ?? '—' }}</td>
                    <td>hari</td>
                </tr>
                <tr>
                    <td>2. Izin</td>
                    <td>:</td>
                    <td>{{ $catatan?->izin_hari ?? '—' }}</td>
                    <td>hari</td>
                </tr>
                <tr>
                    <td>3. Tanpa Keterangan</td>
                    <td>:</td>
                    <td>{{ $catatan?->alpha_hari ?? '—' }}</td>
                    <td>hari</td>
                </tr>
            </tbody>
        </table>

        {{-- 3. Catatan untuk orang tua --}}
        <div class="sec-title">3. Catatan untuk perhatian orang tua/wali</div>
        <div class="catatan-box {{ !$catatan?->catatan_ortu ? 'empty' : '' }}">
            {{ $catatan?->catatan_ortu ?? 'Tidak ada catatan khusus.' }}
        </div>

        {{-- Status kenaikan kelas (jika bukan pending, tampilkan) --}}
        @if (($catatan?->status_naik_kelas ?? 'pending') !== 'pending')
            @php
                $stCls = $catatan->status_naik_kelas === 'naik' ? 'status-naik' : 'status-tinggal';
                $stLbl =
                    $catatan->status_naik_kelas === 'naik' ? '✅ Dinyatakan NAIK KELAS' : '❌ Dinyatakan TINGGAL KELAS';
            @endphp
            <div class="status-bar {{ $stCls }}">
                <span>Keputusan Wali Kelas</span>
                <strong>{{ $stLbl }}</strong>
            </div>
        @endif

        {{-- Tanda Tangan --}}
        <div class="ttd-wrap">
            <div class="ttd-col">
                <div class="ttd-label">Mengetahui<br>Orang Tua / Wali</div>
                <div>
                    <div class="ttd-garis"></div>
                </div>
                <div class="ttd-name">{{ $siswa->nama_ortu ?? '____________________' }}</div>
                <div class="ttd-nip">&nbsp;</div>
            </div>
            <div class="ttd-col" style="text-align:center;">
                <div class="ttd-label" style="text-align:center;">
                    Bangkalan, {{ now()->isoFormat('D MMMM Y') }}<br>Wali Kelas
                </div>
                <div>
                    <div class="ttd-garis"></div>
                </div>
                <div class="ttd-name">{{ $namaWali }}</div>
                <div class="ttd-nip">NIP. _______________</div>
            </div>
        </div>

        {{-- Kepala Sekolah (di bawah tengah) --}}
        <div style="text-align:center;margin-top:20px;padding-top:12px;border-top:1px solid #e5e7eb;">
            <div style="font-size:8.5pt;font-weight:600;color:#374151;margin-bottom:44px;">Kepala Sekolah</div>
            <div
                style="display:inline-block;min-width:160px;border-top:1.5px solid #111827;padding-top:5px;text-align:center;">
                <div style="font-size:9pt;font-weight:800;color:#1e1b4b;">Anang Sudarto, ST.MT</div>
                <div style="font-size:7.5pt;color:#9ca3af;margin-top:1px;">NIP. _______________</div>
            </div>
        </div>

        <div class="doc-footer">Halaman 2 dari 2 · Rapor Wali Kelas · SMKS Al Muhajirin Arosbaya · Dicetak:
            {{ now()->format('d F Y, H:i') }} WIB</div>
    </div>{{-- /paper halaman 2 --}}

</body>

</html>
