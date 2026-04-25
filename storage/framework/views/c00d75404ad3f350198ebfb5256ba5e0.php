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

        
        <div class="header">
            <h2>Daftar Nilai Siswa</h2>
            <h3>SMKS AL MUHAJIRIN</h3>
        </div>

        
        <table class="meta-grid">
            <tr>
                <td class="lbl">Kelas</td>
                <td class="sep">:</td>
                <td class="val"><?php echo e($pembelajaran->kelas->nama_kelas ?? '-'); ?></td>
                <td class="gap"></td>
                <td class="lbl">Semester</td>
                <td class="sep">:</td>
                <td class="val"><?php echo e(ucfirst($semester)); ?></td>
            </tr>
            <tr>
                <td class="lbl">Mata Pelajaran</td>
                <td class="sep">:</td>
                <td class="val"><?php echo e($pembelajaran->mataPelajaran->nama ?? '-'); ?></td>
                <td class="gap"></td>
                <td class="lbl">Tahun Pelajaran</td>
                <td class="sep">:</td>
                <td class="val"><?php echo e($tahunPelajaran ?? '2025 / 2026'); ?></td>
            </tr>
            <tr>
                <td class="lbl">Guru</td>
                <td class="sep">:</td>
                <td class="val"><?php echo e($pembelajaran->guru->nama ?? '-'); ?></td>
                <td class="gap"></td>
                <td></td>
                <td></td>
                <td></td>
            </tr>
        </table>

        
        <table class="nilai-table">
            <colgroup>
                <col class="w-urt">
                <col class="w-nipd">
                <col class="w-nama">
                <?php for($p = 1; $p <= $jmlPertemuan; $p++): ?>
                    <col class="w-pt">
                <?php endfor; ?>
                <col class="w-mir">
                <col class="w-mir">
                <col class="w-mir">
                <col class="w-mir">
            </colgroup>

            <thead>
                <tr>
                    <th colspan="2" class="th-nomor">Nomor</th>

                    <th rowspan="2" class="th-nama-siswa">Nama Siswa</th>

                    <th colspan="<?php echo e($jmlPertemuan); ?>" class="th-grup-tugas">
                        Nilai Tugas / Ulangan Harian
                    </th>

                    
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

                    <?php for($p = 1; $p <= $jmlPertemuan; $p++): ?>
                        <th class="th-pt-normal w-pt">P-<?php echo e($p); ?></th>
                    <?php endfor; ?>
                </tr>
            </thead>

            <tbody>
                <?php $__currentLoopData = $siswas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php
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
                    ?>
                    <tr class="data-row">
                        <td class="col-no"><?php echo e($i + 1); ?></td>
                        <td class="col-nipd"><?php echo e($s->niss); ?></td>
                        <td class="col-nama"><?php echo e($s->nama_lengkap); ?></td>
                        <?php for($p = 1; $p <= $jmlPertemuan; $p++): ?>
                            <td class="col-pt"><?php echo e($pertemuan[$p] ?? ''); ?></td>
                        <?php endfor; ?>
                        <td class="col-mir" style="font-weight:600;"><?php echo e($rataP ?? ''); ?></td>
                        <td class="col-mir"><?php echo e($uts ?? ''); ?></td>
                        <td class="col-mir"><?php echo e($pas ?? ''); ?></td>
                        <td class="col-mir <?php echo e($kelasA); ?>" style="font-weight:700;"><?php echo e($akhir ?? ''); ?></td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                
                <?php for($e = $siswas->count() + 1; $e <= 20; $e++): ?>
                    <tr class="empty-row">
                        <td class="col-no"><?php echo e($e); ?></td>
                        <td class="col-nipd"></td>
                        <td class="col-nama"></td>
                        <?php for($p = 1; $p <= $jmlPertemuan; $p++): ?>
                            <td class="col-pt"></td>
                        <?php endfor; ?>
                        <td class="col-mir"></td>
                        <td class="col-mir"></td>
                        <td class="col-mir"></td>
                        <td class="col-mir"></td>
                    </tr>
                <?php endfor; ?>
            </tbody>
        </table>

        
        <table style="width:100%; margin-top:6px;">
            <tr>
                <td style="width:60%;"></td>
                <td style="width:25%; text-align:center;">
                    <div style="font-weight:700; text-transform:uppercase; letter-spacing:.04em; margin-bottom:52px;">
                        Guru Mapel</div>
                    <div
                        style="width:120px; border-top:0.8px solid #000; padding-top:3px; font-size:10pt; text-align:center; margin:0 auto;">
                        <?php echo e($pembelajaran->guru->nama ?? '..............................'); ?>

                    </div>
                </td>
            </tr>
        </table>

    </div>
</body>

</html>
<?php /**PATH C:\laragon\www\siakad\resources\views/cetaknilaisiswa_guru.blade.php ENDPATH**/ ?>