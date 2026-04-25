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
            font-size: 9px;
            color: #000;
            background: #fff;
            margin: 8mm 10mm;
            padding: 0;
        }

        /* ── JUDUL ── */
        .doc-title {
            text-align: center;
            margin-bottom: 8px;
        }

        .doc-title h1 {
            font-size: 13px;
            font-weight: 700;
            letter-spacing: 1px;
            text-transform: uppercase;
        }

        .doc-title h2 {
            font-size: 10px;
            font-weight: 700;
            margin-top: 2px;
        }

        .doc-title .garis {
            border-bottom: 1.5px solid #000;
            margin-top: 6px;
        }

        /* ── INFO ── */
        .info-row {
            margin-bottom: 8px;
            font-size: 8.5px;
        }

        .info-row table {
            width: 100%;
        }

        .info-row td {
            padding: 1px 0;
        }

        .info-row td:last-child {
            text-align: right;
        }

        /* ── TABLE ── */
        table.data-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 14px;
        }

        table.data-table th,
        table.data-table td {
            border: 1px solid #000;
            padding: 5px 7px;
            font-size: 8.5px;
            vertical-align: middle;
        }

        table.data-table thead th {
            font-weight: 700;
            text-align: center;
            background: #fff;
        }

        table.data-table tbody td.center {
            text-align: center;
        }

        table.data-table tbody td.mono {
            font-family: 'DejaVu Sans Mono', monospace;
            font-size: 8px;
        }

        /* ── FOOTER ── */
        .footer-wrap {
            display: table;
            width: 100%;
            margin-top: 10px;
        }

        .footer-left {
            display: table-cell;
            vertical-align: top;
            width: 60%;
            font-size: 8px;
        }

        .footer-right {
            display: table-cell;
            vertical-align: top;
            width: 40%;
            text-align: center;
            font-size: 8.5px;
        }

        .ttd-place {
            margin-bottom: 2px;
        }

        .ttd-space {
            height: 46px;
        }

        .ttd-line {
            border-bottom: 1px solid #000;
            width: 130px;
            margin: 0 auto;
        }

        .ttd-name {
            font-weight: 700;
            margin-top: 3px;
            font-size: 8.5px;
        }

        .ttd-nip {
            font-size: 8px;
            color: #333;
            margin-top: 1px;
        }

        .footer-note {
            border-top: 1px solid #000;
            padding-top: 4px;
            margin-top: 10px;
            font-size: 7.5px;
            color: #555;
            display: table;
            width: 100%;
        }

        .footer-note td:last-child {
            text-align: right;
        }
    </style>
</head>

<body>

    
    <div class="doc-title">
        <h1>SMKS Al-Muhajirin</h1>
        <h2>Daftar Data Guru</h2>
        <div class="garis"></div>
    </div>

    
    <div class="info-row">
        <table cellpadding="0" cellspacing="0">
            <tr>
                <td>Tahun Akademik:
                    <strong><?php echo e(\Carbon\Carbon::now()->year); ?>/<?php echo e(\Carbon\Carbon::now()->addYear()->year); ?></strong>
                </td>
                <td>Total Guru: <strong><?php echo e($guru->count()); ?> Orang</strong></td>
                <td>Tanggal Cetak: <strong><?php echo e(\Carbon\Carbon::now()->translatedFormat('d F Y, H:i')); ?> WIB</strong></td>
            </tr>
        </table>
    </div>

    
    <table class="data-table" cellpadding="0" cellspacing="0">
        <thead>
            <tr>
                <th width="3%">No</th>
                <th width="7%">Kode</th>
                <th width="20%">Nama Guru</th>
                <th width="11%">NPYP</th>
                <th width="10%">Jabatan</th>
                <th width="4%">JK</th>
                <th width="8%">Pendidikan</th>
                <th width="10%">Mulai Kerja</th>
                <th width="18%">Email</th>
                <th width="10%">No. Telp</th>
                <th width="9%">Keterangan</th>
            </tr>
        </thead>
        <tbody>
            <?php $__empty_1 = true; $__currentLoopData = $guru; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $g): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td class="center"><?php echo e($index + 1); ?></td>
                    <td class="mono"><?php echo e($g->kode ?? '-'); ?></td>
                    <td><?php echo e($g->nama); ?></td>
                    <td class="mono"><?php echo e($g->npyp ?? '-'); ?></td>
                    <td class="center"><?php echo e($g->jabatan ?? '-'); ?></td>
                    <td class="center"><?php echo e($g->jenis_kelamin === 'laki-laki' ? 'L' : 'P'); ?></td>
                    <td class="center"><?php echo e($g->pendidikan ?? '-'); ?></td>
                    <td class="center">
                        <?php echo e($g->tanggal_mulai_kerja ? \Carbon\Carbon::parse($g->tanggal_mulai_kerja)->format('d/m/Y') : '-'); ?>

                    </td>
                    <td class="mono"><?php echo e($g->email ?? '-'); ?></td>
                    <td class="mono"><?php echo e($g->no_telp ?? '-'); ?></td>
                    <td><?php echo e($g->keterangan ?? '-'); ?></td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr>
                    <td colspan="11" class="center" style="padding:14px;color:#555;">Belum ada data guru.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

    
    <table class="data-table" cellpadding="0" cellspacing="0">
        <thead>
            <tr>
                <th width="3%">No</th>
                <th width="25%">Nama Guru</th>
                <th width="18%">Tempat Lahir</th>
                <th width="13%">Tanggal Lahir</th>
                <th width="41%">Alamat</th>
            </tr>
        </thead>
        <tbody>
            <?php $__empty_1 = true; $__currentLoopData = $guru; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $g): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td class="center"><?php echo e($index + 1); ?></td>
                    <td><?php echo e($g->nama); ?></td>
                    <td><?php echo e($g->tempat_lahir ?? '-'); ?></td>
                    <td class="center">
                        <?php echo e($g->tanggal_lahir ? \Carbon\Carbon::parse($g->tanggal_lahir)->format('d/m/Y') : '-'); ?>

                    </td>
                    <td><?php echo e($g->alamat ?? '-'); ?></td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr>
                    <td colspan="5" class="center" style="padding:14px;color:#555;">Belum ada data guru.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

    
    <div class="footer-wrap">
        <div class="footer-left">
            Total guru terdaftar: <strong><?php echo e($guru->count()); ?> orang</strong><br>
            Digenerate otomatis oleh Sistem Informasi Akademik (SIAKAD).
        </div>
        <div class="footer-right">
            <div class="ttd-place"><?php echo e(\Carbon\Carbon::now()->translatedFormat('d F Y')); ?></div>
            <div class="ttd-place">Kepala Sekolah,</div>
            <div class="ttd-space"></div>
            <div class="ttd-line"></div>
            <div class="ttd-nip">NIP. __________________</div>
        </div>
    </div>

    <table class="footer-note" cellpadding="0" cellspacing="0">

    </table>

</body>

</html>
<?php /**PATH C:\laragon\www\siakad\resources\views/dataguru-exportpdf.blade.php ENDPATH**/ ?>