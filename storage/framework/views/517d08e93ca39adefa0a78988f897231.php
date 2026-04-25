
<?php $__env->startSection('title', 'Absensi Siswa'); ?>
<?php $__env->startSection('content'); ?>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');

        .abs-wrap {
            font-family: 'Plus Jakarta Sans', sans-serif;
            min-height: 100vh;
            background: #f0f4ff;
            padding: 28px 24px 48px;
        }

        .abs-eyebrow {
            font-size: .72rem;
            font-weight: 700;
            letter-spacing: .12em;
            text-transform: uppercase;
            color: #6366f1;
            margin-bottom: 4px;
        }

        .abs-title {
            font-size: 1.9rem;
            font-weight: 800;
            color: #1e1b4b;
            line-height: 1.15;
        }

        .abs-bar {
            width: 44px;
            height: 4px;
            background: linear-gradient(90deg, #6366f1, #3b82f6);
            border-radius: 4px;
            margin-top: 8px;
            margin-bottom: 24px;
        }

        .grid-cards {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 16px;
        }

        .mapel-card {
            background: #fff;
            border-radius: 16px;
            border: 1.5px solid #e0e7ff;
            padding: 20px;
            box-shadow: 0 2px 8px rgba(99, 102, 241, .07);
            transition: transform .2s, box-shadow .2s;
            text-decoration: none;
            display: block;
        }

        .mapel-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 24px rgba(99, 102, 241, .15);
            border-color: #6366f1;
        }

        .mc-kelas {
            font-size: .7rem;
            font-weight: 700;
            background: #eef2ff;
            color: #6366f1;
            padding: 3px 10px;
            border-radius: 20px;
            display: inline-block;
            margin-bottom: 10px;
        }

        .mc-mapel {
            font-size: 1rem;
            font-weight: 800;
            color: #1e1b4b;
            margin-bottom: 4px;
        }

        .mc-guru {
            font-size: .78rem;
            color: #6b7280;
        }

        .mc-footer {
            margin-top: 14px;
            padding-top: 12px;
            border-top: 1px solid #f3f4f6;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .mc-btn {
            font-size: .75rem;
            font-weight: 700;
            background: linear-gradient(135deg, #6366f1, #3b82f6);
            color: #fff;
            padding: 6px 14px;
            border-radius: 8px;
            text-decoration: none;
        }

        .mc-rekap {
            font-size: .75rem;
            font-weight: 600;
            color: #6366f1;
            text-decoration: none;
        }

        .mc-rekap:hover {
            text-decoration: underline;
        }
    </style>
    <div class="abs-wrap">
        <p class="abs-eyebrow">Sistem Informasi Akademik</p>
        <h1 class="abs-title">Absensi Siswa</h1>
        <div class="abs-bar"></div>
        <p style="font-size:.85rem;color:#6b7280;margin-bottom:20px">Pilih mata pelajaran untuk mengisi absensi:</p>
        <?php if(session('success')): ?>
            <div
                style="background:#ecfdf5;border:1px solid #6ee7b7;border-radius:12px;padding:12px 16px;color:#065f46;font-size:.82rem;font-weight:600;margin-bottom:18px;">
                ✅ <?php echo e(session('success')); ?>

            </div>
        <?php endif; ?>
        <div class="grid-cards">
            <?php $__empty_1 = true; $__currentLoopData = $pembelajaranList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <div class="mapel-card">
                    <span class="mc-kelas"><?php echo e($p->kelas->nama_kelas ?? '-'); ?></span>
                    <div class="mc-mapel"><?php echo e($p->mataPelajaran->nama_mapel ?? '-'); ?></div>
                    <div class="mc-guru">👨‍🏫 <?php echo e($p->guru->nama ?? '-'); ?></div>
                    <div class="mc-footer">
                        <a href="<?php echo e(route('absensi.siswa.form', $p->id)); ?>" class="mc-btn">Isi Absensi</a>
                        <a href="<?php echo e(route('absensi.siswa.rekap', ['pembelajaran_id' => $p->id])); ?>" class="mc-rekap">Lihat
                            Rekap →</a>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <div style="grid-column:1/-1;text-align:center;padding:60px;color:#9ca3af">
                    <p style="font-weight:700">Belum ada data pembelajaran.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\siakad\resources\views/absensisiswa.blade.php ENDPATH**/ ?>