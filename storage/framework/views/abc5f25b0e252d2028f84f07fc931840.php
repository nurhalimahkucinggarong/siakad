<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <style>
        body {
            font-family: sans-serif;
            font-size: 11px;
            color: #1e1b4b;
        }

        h2 {
            font-size: 14px;
            margin-bottom: 4px;
        }

        p {
            margin: 0 0 12px;
            font-size: 11px;
            color: #6b7280;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            background: #1e1b4b;
            color: white;
            padding: 7px 8px;
            font-size: 10px;
            text-align: center;
        }

        th.th-jam {
            text-align: left;
        }

        td {
            border: 1px solid #e5e7eb;
            padding: 6px 8px;
            vertical-align: top;
            font-size: 10px;
        }

        td.td-jam {
            background: #f8faff;
            font-weight: 700;
            white-space: nowrap;
        }

        .mapel {
            font-weight: 700;
        }

        .guru {
            color: #6b7280;
            margin-top: 2px;
        }
    </style>
</head>

<body>
    <h2>Jadwal Kelas <?php echo e($kelas->nama_kelas); ?></h2>
    <p>Tahun Ajaran <?php echo e($tahun); ?>/<?php echo e($tahun + 1); ?> &mdash; Semester <?php echo e(ucfirst($semester)); ?></p>

    <table>
        <thead>
            <tr>
                <th class="th-jam">Jam</th>
                <?php $__currentLoopData = $hariList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $hari): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <th><?php echo e($hari); ?></th>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tr>
        </thead>
        <tbody>
            <?php $__currentLoopData = $jamPelajarans; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $jam): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr>
                    <td class="td-jam">
                        JP <?php echo e($jam->ke); ?><br>
                        <span style="font-weight:400;color:#6b7280">
                            <?php echo e(substr($jam->jam_mulai, 0, 5)); ?>-<?php echo e(substr($jam->jam_selesai, 0, 5)); ?>

                        </span>
                    </td>
                    <?php $__currentLoopData = $hariList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $hari): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php $slot = $grid[$hari][$jam->id] ?? null; ?>
                        <td>
                            <?php if($slot): ?>
                                <div class="mapel"><?php echo e($slot->mataPelajaran->nama ?? '-'); ?></div>
                                <div class="guru"><?php echo e($slot->guru->nama ?? '-'); ?></div>
                            <?php endif; ?>
                        </td>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </tbody>
    </table>
</body>

</html>
<?php /**PATH C:\laragon\www\siakad\resources\views/jadwal-exportpdf.blade.php ENDPATH**/ ?>