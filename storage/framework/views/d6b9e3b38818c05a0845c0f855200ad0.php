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
        <p>Periode: <?php echo e($namaBulan); ?> &nbsp;|&nbsp; Dicetak: <?php echo e(now()->translatedFormat('d F Y H:i')); ?></p>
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
            <?php $__currentLoopData = $rekap; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php
                    $pct = $item['total'] > 0 ? round(($item['Hadir'] / $item['total']) * 100) : 0;
                ?>
                <tr>
                    <td><?php echo e($i + 1); ?></td>
                    <td><?php echo e($item['guru']->nama); ?></td>
                    <td><?php echo e($item['guru']->pelajaran ?? '-'); ?></td>
                    <td class="center"><span class="badge hadir"><?php echo e($item['Hadir']); ?></span></td>
                    <td class="center"><span class="badge sakit"><?php echo e($item['Sakit']); ?></span></td>
                    <td class="center"><span class="badge izin"><?php echo e($item['Izin']); ?></span></td>
                    <td class="center"><span class="badge alpha"><?php echo e($item['Alpha']); ?></span></td>
                    <td class="center" style="font-weight:bold"><?php echo e($item['total']); ?></td>
                    <td class="center"
                        style="font-weight:bold;color:<?php echo e($pct >= 90 ? '#059669' : ($pct >= 75 ? '#d97706' : '#dc2626')); ?>">
                        <?php echo e($pct); ?>%
                    </td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </tbody>
    </table>

    <div class="footer">
        Dokumen ini dibuat secara otomatis oleh Sistem Informasi Akademik
    </div>

</body>

</html>
<?php /**PATH C:\laragon\www\siakad\resources\views/absensiguru_pdf.blade.php ENDPATH**/ ?>