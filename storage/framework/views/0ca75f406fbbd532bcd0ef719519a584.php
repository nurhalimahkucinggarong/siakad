<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Cetak Semua Raport – <?php echo e($kelas->nama_kelas ?? ''); ?></title>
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
            font-size: 10pt;
        }

        /* ── Control bar ── */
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

            @page {
                size: 215mm 330mm portrait;
                margin: 10mm 12mm;
            }

            .paper {
                width: 100% !important;
                min-height: auto !important;
                margin: 0 !important;
                box-shadow: none !important;
                padding: 8mm 10mm !important;
                break-after: page;
                page-break-after: always;
            }

            .paper:last-child {
                break-after: avoid;
                page-break-after: avoid;
            }
        }

        /* ── Paper ── */
        .paper {
            width: 210mm;
            margin: 20px auto 0;
            background: white;
            box-shadow: 0 6px 40px rgba(0, 0, 0, .15);
            padding: 10mm 12mm 12mm;
            position: relative;
        }

        /* ── Kop ── */
        .kop {
            text-align: center;
            margin-bottom: 4px;
        }

        .kop-sekolah {
            font-size: 13pt;
            font-weight: 800;
            color: #111827;
            letter-spacing: .02em;
            text-transform: uppercase;
        }

        .kop-alamat {
            font-size: 8pt;
            color: #374151;
            margin-top: 2px;
            line-height: 1.5;
        }

        .kop-line {
            border: none;
            border-top: 3px solid #111827;
            margin: 5px 0 1px;
        }

        .kop-line-thin {
            border: none;
            border-top: 1px solid #111827;
            margin-bottom: 8px;
        }

        /* ── Judul ── */
        .page-judul {
            text-align: center;
            font-size: 11pt;
            font-weight: 800;
            color: #111827;
            letter-spacing: .06em;
            text-transform: uppercase;
            margin-bottom: 10px;
        }

        /* ── Info Siswa ── */
        .info-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 0 16px;
            margin-bottom: 10px;
            font-size: 8.5pt;
        }

        .info-row {
            display: flex;
            line-height: 1.85;
        }

        .info-key {
            width: 120px;
            flex-shrink: 0;
            color: #111827;
        }

        .info-sep {
            margin-right: 4px;
        }

        .info-val {
            color: #111827;
        }

        /* ── Section Title ── */
        .sec-title {
            font-size: 9pt;
            font-weight: 700;
            color: #111827;
            margin-bottom: 6px;
            text-decoration: underline;
        }

        /* ── Tabel Nilai ── */
        .nilai-tbl {
            width: 100%;
            border-collapse: collapse;
            font-size: 7.5pt;
            margin-bottom: 10px;
        }

        .nilai-tbl thead tr.tr-main th {
            background: #d1d5db;
            color: #111827;
            padding: 4px 5px;
            font-weight: 700;
            font-size: 7.5pt;
            vertical-align: middle;
            border: 1px solid #6b7280;
            text-align: center;
        }

        .nilai-tbl thead tr.tr-sub th {
            background: #e5e7eb;
            color: #111827;
            padding: 3px 5px;
            font-weight: 600;
            font-size: 7pt;
            border: 1px solid #6b7280;
            text-align: center;
        }

        .tr-group td {
            background: #f3f4f6;
            font-weight: 800;
            font-size: 8pt;
            color: #111827;
            padding: 4px 6px;
            border: 1px solid #6b7280;
        }

        .nilai-tbl tbody tr td {
            padding: 4px 5px;
            border: 1px solid #6b7280;
            vertical-align: middle;
            line-height: 1.4;
        }

        .cell-no {
            text-align: center;
            width: 20px;
        }

        .cell-mapel {
            font-weight: 700;
            color: #111827;
        }

        .cell-guru {
            font-size: 6.5pt;
            color: #6b7280;
            margin-top: 1px;
        }

        .cell-kkm {
            text-align: center;
            width: 28px;
        }

        .cell-angka {
            text-align: center;
            width: 50px;
            font-weight: 700;
            font-size: 8.5pt;
        }

        .cell-pred {
            text-align: center;
            width: 24px;
            font-weight: 700;
        }

        .cell-desk {
            font-size: 7pt;
            color: #374151;
            line-height: 1.4;
        }

        .angka-lulus {
            color: #111827;
        }

        .angka-gagal {
            color: #111827;
        }

        .angka-empty {
            color: #9ca3af;
        }

        /* Footer rata-rata */
        .tbl-footer-row td {
            background: #e5e7eb;
            font-weight: 800;
            border-top: 2px solid #6b7280;
            font-size: 8pt;
        }

        /* ── Ekskul ── */
        .ekskul-tbl {
            width: 100%;
            border-collapse: collapse;
            font-size: 8.5pt;
            margin-bottom: 12px;
        }

        .ekskul-tbl th {
            background: #f3f4f6;
            border: 1px solid #6b7280;
            padding: 5px 8px;
            font-weight: 700;
            color: #111827;
            text-align: center;
            font-size: 8.5pt;
        }

        .ekskul-tbl th:first-child {
            width: 36px;
        }

        .ekskul-tbl th:nth-child(2) {
            width: 160px;
            text-align: left;
        }

        .ekskul-tbl td {
            border: 1px solid #6b7280;
            padding: 6px 8px;
            font-size: 8.5pt;
            vertical-align: middle;
        }

        .ekskul-tbl td:first-child {
            text-align: center;
            font-weight: 700;
        }

        /* ── Ketidakhadiran ── */
        .absen-tbl {
            border-collapse: collapse;
            font-size: 8.5pt;
            width: 200px;
            margin-bottom: 12px;
        }

        .absen-tbl td {
            border: 1px solid #6b7280;
            padding: 4px 8px;
        }

        .absen-tbl td:first-child {
            width: 120px;
        }

        .absen-tbl td:nth-child(2) {
            text-align: center;
            width: 14px;
        }

        .absen-tbl td:nth-child(3) {
            text-align: right;
            width: 36px;
            font-weight: 700;
        }

        .absen-tbl td:last-child {
            width: 36px;
        }

        /* ── Catatan box ── */
        .catatan-box {
            border: 1px solid #6b7280;
            padding: 6px 10px;
            min-height: 50px;
            font-size: 8.5pt;
            color: #111827;
            line-height: 1.7;
            margin-bottom: 10px;
        }

        /* ── Status Bar ── */
        .status-bar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 6px 12px;
            border: 1px solid #6b7280;
            margin-bottom: 10px;
            font-size: 9pt;
            font-weight: 700;
        }

        /* ── Tanda Tangan ── */
        .ttd-wrap {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-top: 16px;
            font-size: 8.5pt;
        }

        .ttd-col {
            text-align: center;
            min-width: 160px;
        }

        .ttd-label {
            line-height: 1.6;
            margin-bottom: 52px;
        }

        .ttd-name {
            font-weight: 800;
            text-decoration: underline;
        }

        .ttd-nip {
            font-size: 7.5pt;
            margin-top: 2px;
        }

        .ttd-kepsek {
            text-align: center;
            margin-top: 20px;
            font-size: 8.5pt;
        }

        .ttd-kepsek .ttd-label {
            margin-bottom: 52px;
        }

        /* ── Doc Footer ── */
        .doc-footer {
            margin-top: 10px;
            padding-top: 4px;
            border-top: 1px solid #e5e7eb;
            font-size: 6.5pt;
            color: #9ca3af;
            text-align: center;
        }
    </style>
</head>

<body>

    
    <div class="ctrl-bar">
        <div>
            <div class="ctrl-title">Cetak Semua Raport — <?php echo e($kelas->nama_kelas ?? ''); ?></div>
            <div class="ctrl-sub">Sem. <?php echo e(ucfirst($semester)); ?> · TA <?php echo e($tahunAjaran); ?>/<?php echo e($tahunAjaran + 1); ?></div>
        </div>
        <div class="ctrl-acts">
            <a href="<?php echo e(url()->previous()); ?>" class="btn-ctrl btn-back">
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

    <?php
        // ── Info kelas ──
        $namaKelas = $kelas->nama_kelas ?? '—';
        $progKeahlian = $kelas->prog_keahlian ?? ($kelas->jurusan ?? 'Tek. Komp. dan Informatika');
        $namaWali = $kelas->waliKelas->nama ?? ($kelas->wali_kelas ?? '—');

        // ── Label semester ──
        $tingkat = strtoupper(substr($namaKelas, 0, 3));
        $tingkatNum = str_starts_with($tingkat, 'XII') ? 3 : (str_starts_with($tingkat, 'XI') ? 2 : 1);
        $semAngka = ($tingkatNum - 1) * 2 + ($semester === 'ganjil' ? 1 : 2);
        $semLabel = match ($semAngka) {
            1 => '1 (Satu)',
            2 => '2 (Dua)',
            3 => '3 (Tiga)',
            4 => '4 (Empat)',
            5 => '5 (Lima)',
            6 => '6 (Enam)',
            default => $semAngka . ' (' . ucfirst($semester) . ')',
        };
    ?>

    <?php $__currentLoopData = $siswaDenganData; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <?php
            $siswa = $row['siswa'];
            $nilaiMap = $row['nilaiMap'];
            $catatan = $row['catatan'] ?? null;
            $pembelajaran = $row['pembelajaran'];

            // Group mapel — gunakan mapelGroups dari row jika tersedia, fallback group sendiri
            if (!empty($row['mapelGroups'])) {
                $mapelGroups = $row['mapelGroups'];
            } else {
                $mapelGroups = [];
                foreach ($pembelajaran as $p) {
                    $kel = $p->mataPelajaran->kelompok ?? 'Lainnya';
                    $mapelGroups[$kel][] = $p;
                }
            }

            // Sikap
            $sikapRows = [];
            $rawSikap = $catatan?->catatan_perilaku ?? '';
            if ($rawSikap && str_starts_with(trim($rawSikap), '[')) {
                try {
                    $sikapRows = json_decode($rawSikap, true) ?? [];
                } catch (\Exception $e) {
                }
            }
            if (empty($sikapRows) && $rawSikap) {
                $sikapRows = [['dimensi' => 'Catatan Sikap', 'penjelasan' => $rawSikap]];
            }
        ?>

        
        <div class="paper">

            
            <div class="info-grid">
                <div>
                    <div class="info-row">
                        <span class="info-key">Nama Peserta Didik</span>
                        <span class="info-sep">:</span>
                        <span class="info-val"><?php echo e($siswa->nama_lengkap); ?></span>
                    </div>
                    <div class="info-row">
                        <span class="info-key">Nomor Induk/NISN</span>
                        <span class="info-sep">:</span>
                        <span class="info-val"><?php echo e($siswa->niss ?? '—'); ?> / <?php echo e($siswa->nisn ?? '—'); ?></span>
                    </div>
                    <div class="info-row">
                        <span class="info-key">Sekolah</span>
                        <span class="info-sep">:</span>
                        <span class="info-val">SMKS Al Muhajirin</span>
                    </div>
                    <div class="info-row">
                        <span class="info-key">Alamat</span>
                        <span class="info-sep">:</span>
                        <span class="info-val">Paserean Bawah Buduran Arosbaya</span>
                    </div>
                </div>
                <div>
                    <div class="info-row">
                        <span class="info-key">Kelas</span>
                        <span class="info-sep">:</span>
                        <span class="info-val"><?php echo e($namaKelas); ?></span>
                    </div>
                    <div class="info-row">
                        <span class="info-key">Semester</span>
                        <span class="info-sep">:</span>
                        <span class="info-val"><?php echo e($semLabel); ?></span>
                    </div>
                    <div class="info-row">
                        <span class="info-key">Tahun Pelajaran</span>
                        <span class="info-sep">:</span>
                        <span class="info-val"><?php echo e($tahunAjaran); ?>/<?php echo e($tahunAjaran + 1); ?></span>
                    </div>
                </div>
            </div>

            
            <div class="sec-title">A. Sikap</div>
            <table class="nilai-tbl" style="margin-bottom:10px;">
                <thead>
                    <tr class="tr-main">
                        <th style="width:32%;text-align:left;padding:4px 6px;">Dimensi</th>
                        <th style="text-align:left;padding:4px 6px;">Penjelasan</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $sikapRows; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $baris): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr>
                            <td
                                style="font-weight:700;padding:5px 6px;vertical-align:top;font-size:8pt;border:1px solid #6b7280;">
                                <?php echo e($baris['dimensi'] ?? '—'); ?>

                            </td>
                            <td
                                style="padding:5px 6px;vertical-align:top;font-size:8pt;line-height:1.5;border:1px solid #6b7280;">
                                <?php echo e($baris['penjelasan'] ?? '—'); ?>

                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="2"
                                style="padding:8px 6px;text-align:center;color:#9ca3af;font-size:8pt;border:1px solid #6b7280;">
                                Belum ada data sikap.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>

            
            <div class="sec-title">B. Nilai Akademik</div>
            <table class="nilai-tbl">
                <thead>
                    <tr class="tr-main">
                        <th style="width:20px;">No</th>
                        <th style="text-align:left;">Mata Pelajaran</th>
                        <th style="width:50px;">Nilai Akhir</th>
                        <th>Capaian Kompetensi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no = 1; ?>
                    <?php $__currentLoopData = $mapelGroups; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $groupName => $mapelList): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr class="tr-group">
                            <td colspan="4"><?php echo e($groupName); ?></td>
                        </tr>
                        <?php $__currentLoopData = $mapelList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <?php
                                $n = $nilaiMap[$p->mata_pelajaran_id] ?? null;
                                $kkm = $n?->kkm ?? ($p->mataPelajaran->kkm ?? 70);
                                $np = $n?->nilai_pengetahuan;
                                $nk = $n?->nilai_keterampilan;

                                $nilaiAkhir = null;
                                if ($np !== null && $nk !== null) {
                                    $nilaiAkhir = round(($np + $nk) / 2, 0);
                                } elseif ($np !== null) {
                                    $nilaiAkhir = $np;
                                } elseif ($nk !== null) {
                                    $nilaiAkhir = $nk;
                                }

                                $pred =
                                    $nilaiAkhir !== null
                                        ? \App\Http\Controllers\RaporWaliKelasController::hitungPredikat($nilaiAkhir)
                                        : '—';
                                $desk = $n?->deskripsi_pengetahuan ?: ($n?->deskripsi_keterampilan ?: '—');
                                $naClass =
                                    $nilaiAkhir !== null
                                        ? ($nilaiAkhir >= $kkm
                                            ? 'angka-lulus'
                                            : 'angka-gagal')
                                        : 'angka-empty';
                            ?>
                            <tr>
                                <td class="cell-no"><?php echo e($no++); ?></td>
                                <td>
                                    <div class="cell-mapel"><?php echo e($p->mataPelajaran->nama_mapel ?? '—'); ?></div>
                                    <div class="cell-guru">Guru : <?php echo e($p->guru->nama ?? '—'); ?></div>
                                </td>
                                <td class="cell-angka">
                                    <span class="<?php echo e($naClass); ?>">
                                        <?php echo e($nilaiAkhir !== null ? $nilaiAkhir : '—'); ?>

                                    </span>
                                </td>
                                <td class="cell-desk"><?php echo e($desk); ?></td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>

            <div class="doc-footer">
                <?php echo e($siswa->nama_lengkap); ?> · <?php echo e($namaKelas); ?> ·
                Dicetak dari e-Rapor SMKS Al Muhajirin · <?php echo e(now()->format('d F Y')); ?>

            </div>
        </div>

        
        <div class="paper">

            <div class="page-judul">Catatan Akhir Semester</div>

            
            <div class="info-grid" style="margin-bottom:14px;">
                <div>
                    <div class="info-row">
                        <span class="info-key">Nama Peserta Didik</span>
                        <span class="info-sep">:</span>
                        <span class="info-val"><?php echo e($siswa->nama_lengkap); ?></span>
                    </div>
                    <div class="info-row">
                        <span class="info-key">Nomor Induk/NISN</span>
                        <span class="info-sep">:</span>
                        <span class="info-val"><?php echo e($siswa->niss ?? '—'); ?> / <?php echo e($siswa->nisn ?? '—'); ?></span>
                    </div>
                    <div class="info-row">
                        <span class="info-key">Kelas</span>
                        <span class="info-sep">:</span>
                        <span class="info-val"><?php echo e($namaKelas); ?></span>
                    </div>
                    <div class="info-row">
                        <span class="info-key">Tahun Pelajaran</span>
                        <span class="info-sep">:</span>
                        <span class="info-val"><?php echo e($tahunAjaran); ?>/<?php echo e($tahunAjaran + 1); ?></span>
                    </div>
                </div>
                <div>
                    <div class="info-row">
                        <span class="info-key">Semester</span>
                        <span class="info-sep">:</span>
                        <span class="info-val"><?php echo e($semLabel); ?></span>
                    </div>
                    <div class="info-row">
                        <span class="info-key">Prog. Keahlian</span>
                        <span class="info-sep">:</span>
                        <span class="info-val"><?php echo e($progKeahlian); ?></span>
                    </div>
                </div>
            </div>

            
            <div class="sec-title">B. Ekstrakurikuler</div>
            <table class="ekskul-tbl">
                <thead>
                    <tr>
                        <th>No</th>
                        <th style="text-align:left;">Kegiatan Ekstrakulikuler</th>
                        <th style="text-align:left;">Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if($catatan?->ekstrakulikuler): ?>
                        <?php $__currentLoopData = explode(',', $catatan->ekstrakulikuler); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $idx => $ekskul): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr>
                                <td><?php echo e($idx + 1); ?></td>
                                <td style="font-weight:700;"><?php echo e(strtoupper(trim($ekskul))); ?></td>
                                <td><?php echo e($catatan->prestasi ?? 'Melaksanakan kegiatan ekstrakulikuler dengan Baik'); ?>

                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="3" style="text-align:center;color:#9ca3af;">—</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>

            
            <div class="sec-title">C. Ketidakhadiran :</div>
            <table class="absen-tbl">
                <tbody>
                    <tr>
                        <td>Sakit</td>
                        <td>:</td>
                        <td><?php echo e($catatan?->sakit_hari ?? '-'); ?></td>
                        <td>hari</td>
                    </tr>
                    <tr>
                        <td>Izin</td>
                        <td>:</td>
                        <td><?php echo e($catatan?->izin_hari ?? '-'); ?></td>
                        <td>hari</td>
                    </tr>
                    <tr>
                        <td>Tanpa Keterangan</td>
                        <td>:</td>
                        <td><?php echo e($catatan?->alpha_hari ?? '-'); ?></td>
                        <td>hari</td>
                    </tr>
                </tbody>
            </table>

            
            <div class="sec-title">Catatan untuk perhatian orang tua/wali</div>
            <div class="catatan-box"><?php echo e($catatan?->catatan_ortu ?? '—'); ?></div>

            
            <?php if(($catatan?->status_naik_kelas ?? 'pending') !== 'pending'): ?>
                <?php
                    $stLbl =
                        $catatan->status_naik_kelas === 'naik' ? 'Dinyatakan NAIK KELAS' : 'Dinyatakan TINGGAL KELAS';
                ?>
                <div class="status-bar">
                    <span>Keputusan Wali Kelas</span>
                    <strong><?php echo e($stLbl); ?></strong>
                </div>
            <?php endif; ?>

            
            <div class="ttd-wrap">
                <div class="ttd-col">
                    <div class="ttd-label">Orang Tua/Wali</div>
                    <div style="border-top:1.5px solid #111827;display:inline-block;min-width:140px;padding-top:4px;">
                        <div class="ttd-name"><?php echo e($siswa->nama_ortu ?? '____________________'); ?></div>
                    </div>
                </div>
                <div class="ttd-col">
                    <div class="ttd-label" style="text-align:right;">
                        Bangkalan, <?php echo e(now()->isoFormat('D MMMM Y')); ?><br>Wali Kelas
                    </div>
                    <div
                        style="border-top:1.5px solid #111827;display:inline-block;min-width:140px;padding-top:4px;text-align:center;">
                        <div class="ttd-name"><?php echo e($namaWali); ?></div>
                        <div class="ttd-nip">NIP. _______________</div>
                    </div>
                </div>
            </div>

            
            <div class="ttd-kepsek">
                <div>Mengetahui,<br>Kepala Sekolah</div>
                <div class="ttd-label" style="margin-bottom:52px;margin-top:4px;"></div>
                <div
                    style="border-top:1.5px solid #111827;display:inline-block;min-width:160px;padding-top:4px;text-align:center;">
                    <div class="ttd-name">Muamar, S.Pd</div>
                    <div class="ttd-nip">NIP. _______________</div>
                </div>
            </div>

            <div class="doc-footer">
                <?php echo e($siswa->nama_lengkap); ?> · <?php echo e($namaKelas); ?> ·
                Dicetak dari e-Rapor SMKS Al Muhajirin · <?php echo e(now()->format('d F Y, H:i')); ?> WIB
            </div>
        </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

</body>

</html>
<?php /**PATH C:\laragon\www\siakad\resources\views/cetaksemuaraportwalikelas.blade.php ENDPATH**/ ?>