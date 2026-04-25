

<?php $__env->startSection('title', 'Detail Guru'); ?>

<?php $__env->startSection('content'); ?>
    <style>
        .btn-yellow {
            background: linear-gradient(135deg, #f59e0b, #f97316);
            transition: all 0.2s ease;
        }

        .btn-yellow:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(245, 158, 11, .4);
        }

        .btn-gray {
            background: #f3f4f6;
            color: #374151;
            transition: all 0.2s ease;
        }

        .btn-gray:hover {
            background: #e5e7eb;
        }

        .info-card {
            background: #f9fafb;
            border: 1.5px solid #e5e7eb;
            border-radius: 14px;
            padding: 18px 20px;
        }

        .info-label {
            font-size: 0.72rem;
            font-weight: 700;
            color: #9ca3af;
            text-transform: uppercase;
            letter-spacing: 0.07em;
            margin-bottom: 4px;
        }

        .info-value {
            font-size: 0.92rem;
            font-weight: 600;
            color: #1f2937;
        }

        .avatar-circle {
            width: 72px;
            height: 72px;
            border-radius: 50%;
            background: linear-gradient(135deg, #6366f1, #3b82f6);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.8rem;
            font-weight: 800;
            color: white;
            flex-shrink: 0;
        }

        .section-title {
            font-size: 0.78rem;
            font-weight: 700;
            color: #6366f1;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            margin-bottom: 12px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .section-title::after {
            content: '';
            flex: 1;
            height: 1.5px;
            background: linear-gradient(to right, #e0e7ff, transparent);
            border-radius: 2px;
        }

        .badge-mapel {
            display: inline-flex;
            align-items: center;
            padding: 5px 12px;
            border-radius: 999px;
            font-size: 0.78rem;
            font-weight: 600;
            background: #e0e7ff;
            color: #4338ca;
        }

        .badge-jabatan {
            display: inline-flex;
            align-items: center;
            padding: 4px 12px;
            border-radius: 999px;
            font-size: 0.78rem;
            font-weight: 600;
            background: #dbeafe;
            color: #1d4ed8;
        }
    </style>

    <div class="min-h-screen p-6 bg-gray-50">

        
        <div class="mb-6 flex items-center justify-between flex-wrap gap-3">
            <div>
                <p class="text-sm font-semibold text-blue-500 uppercase tracking-widest mb-1">Sistem Informasi Akademik</p>
                <h1 class="font-bold text-4xl text-gray-800">Detail Guru</h1>
                <div class="w-16 h-1 bg-gradient-to-r from-blue-500 to-indigo-500 rounded-full mt-2"></div>
            </div>
            <div class="flex gap-2">
                <a href="<?php echo e(route('guru.edit', $guru->id)); ?>"
                    class="btn-yellow inline-flex items-center gap-2 px-5 py-2.5 rounded-xl text-white text-sm font-semibold">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                    </svg>
                    Edit Data
                </a>
                <a href="<?php echo e(route('guru.index')); ?>"
                    class="btn-gray inline-flex items-center gap-2 px-5 py-2.5 rounded-xl text-sm font-semibold">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                    Kembali
                </a>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

            
            <div class="bg-white border border-gray-200 rounded-2xl shadow-sm p-6 flex flex-col items-center text-center">
                <div class="avatar-circle mb-4">
                    <?php echo e(strtoupper(substr($guru->nama, 0, 1))); ?>

                </div>
                <h2 class="font-bold text-xl text-gray-800 mb-1"><?php echo e($guru->nama); ?></h2>
                <span class="badge-jabatan mb-3"><?php echo e($guru->jabatan); ?></span>
                <p class="text-xs text-gray-500 font-mono mb-1"><?php echo e($guru->kode); ?></p>
                <p class="text-xs text-gray-400">NPYP: <?php echo e($guru->npyp); ?></p>

                <?php if($guru->keterangan): ?>
                <div class="mt-3">
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-700">
                        <?php echo e($guru->keterangan); ?>

                    </span>
                </div>
                <?php endif; ?>

                <div class="w-full border-t border-gray-100 mt-5 pt-5">
                    <p class="section-title">Mata Pelajaran</p>
                    <div class="flex flex-wrap gap-2 justify-center">
                        <?php $__empty_1 = true; $__currentLoopData = $guru->mataPelajaran; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $m): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <span class="badge-mapel"><?php echo e($m->nama_mapel); ?></span>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <span class="text-gray-400 text-sm">Belum ada mata pelajaran</span>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            
            <div class="lg:col-span-2 flex flex-col gap-5">

                
                <div class="bg-white border border-gray-200 rounded-2xl shadow-sm p-6">
                    <p class="section-title">Informasi Pribadi</p>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="info-card">
                            <p class="info-label">Nama Lengkap</p>
                            <p class="info-value"><?php echo e($guru->nama); ?></p>
                        </div>
                        <div class="info-card">
                            <p class="info-label">Jenis Kelamin</p>
                            <p class="info-value">
                                <?php echo e($guru->jenis_kelamin == 'laki-laki' ? 'Laki-laki' : 'Perempuan'); ?>

                            </p>
                        </div>
                        <div class="info-card">
                            <p class="info-label">Kode Guru</p>
                            <p class="info-value font-mono"><?php echo e($guru->kode); ?></p>
                        </div>
                        <div class="info-card">
                            <p class="info-label">NPYP</p>
                            <p class="info-value font-mono"><?php echo e($guru->npyp); ?></p>
                        </div>
                        <div class="info-card">
                            <p class="info-label">Jabatan</p>
                            <p class="info-value"><?php echo e($guru->jabatan); ?></p>
                        </div>
                        <div class="info-card">
                            <p class="info-label">No. Telepon</p>
                            <p class="info-value"><?php echo e($guru->no_telp ?? '—'); ?></p>
                        </div>
                        <div class="info-card">
                            <p class="info-label">Tempat Lahir</p>
                            <p class="info-value"><?php echo e($guru->tempat_lahir ?? '—'); ?></p>
                        </div>
                        <div class="info-card">
                            <p class="info-label">Tanggal Lahir</p>
                            <p class="info-value">
                                <?php echo e($guru->tanggal_lahir ? \Carbon\Carbon::parse($guru->tanggal_lahir)->translatedFormat('d F Y') : '—'); ?>

                            </p>
                        </div>
                        <div class="info-card">
                            <p class="info-label">Pendidikan</p>
                            <p class="info-value"><?php echo e($guru->pendidikan ?? '—'); ?></p>
                        </div>
                        <div class="info-card">
                            <p class="info-label">Tanggal Mulai Kerja</p>
                            <p class="info-value">
                                <?php echo e($guru->tanggal_mulai_kerja ? \Carbon\Carbon::parse($guru->tanggal_mulai_kerja)->translatedFormat('d F Y') : '—'); ?>

                            </p>
                        </div>
                    </div>
                </div>

                
                <div class="bg-white border border-gray-200 rounded-2xl shadow-sm p-6">
                    <p class="section-title">Kontak & Alamat</p>
                    <div class="grid grid-cols-1 gap-4">
                        <div class="info-card">
                            <p class="info-label">Email</p>
                            <p class="info-value"><?php echo e($guru->email); ?></p>
                        </div>
                        <div class="info-card">
                            <p class="info-label">Alamat</p>
                            <p class="info-value"><?php echo e($guru->alamat); ?></p>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\siakad\resources\views/detaildataguru.blade.php ENDPATH**/ ?>