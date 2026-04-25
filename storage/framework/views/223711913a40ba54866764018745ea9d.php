

<?php $__env->startSection('title', 'Data Siswa'); ?>

<?php $__env->startSection('content'); ?>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');

        .siswa-wrap {
            font-family: 'Plus Jakarta Sans', sans-serif;
            min-height: 100vh;
            background: #f0f4ff;
            padding: 28px 24px 48px;
        }

        /* ── Kelas Cards ── */
        .card-kelas {
            background: white;
            border: 1px solid #e5e7eb;
            border-radius: 16px;
            padding: 16px 18px 14px 22px;
            position: relative;
            overflow: hidden;
            transition: transform .2s, box-shadow .2s;
            text-decoration: none;
            display: block;
            box-shadow: 0 2px 8px rgba(0, 0, 0, .04);
        }

        .card-kelas::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 4px;
            height: 100%;
            background: linear-gradient(180deg, #6366f1, #3b82f6);
            border-radius: 4px 0 0 4px;
        }

        .card-kelas:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 24px rgba(99, 102, 241, .15);
        }

        /* ── Buttons ── */
        .btn-tambah {
            background: linear-gradient(135deg, #f59e0b, #f97316);
            transition: all .2s;
        }

        .btn-tambah:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(245, 158, 11, .4);
        }

        .btn-export {
            background: linear-gradient(135deg, #10b981, #059669);
            transition: all .2s;
        }

        .btn-export:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(16, 185, 129, .4);
        }

        .btn-import {
            background: linear-gradient(135deg, #6366f1, #3b82f6);
            transition: all .2s;
        }

        .btn-import:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(99, 102, 241, .4);
        }

        /* ── Main Card ── */
        .main-card {
            background: white;
            border: 1px solid #e5e7eb;
            border-radius: 20px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, .05);
            overflow: hidden;
        }

        /* ── Tab Toggle ── */
        .tab-wrap {
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .tab-btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 7px 14px;
            border-radius: 10px;
            font-size: 0.8rem;
            font-weight: 700;
            text-decoration: none;
            transition: all .2s;
            border: 1.5px solid transparent;
        }

        .tab-btn.active-aktif {
            background: linear-gradient(135deg, #eef2ff, #dbeafe);
            color: #4338ca;
            border-color: #c7d2fe;
        }

        .tab-btn.active-alumni {
            background: linear-gradient(135deg, #fdf4ff, #ede9fe);
            color: #7c3aed;
            border-color: #ddd6fe;
        }

        .tab-btn.inactive {
            background: #f9fafb;
            color: #9ca3af;
            border-color: #f3f4f6;
        }

        .tab-btn.inactive:hover {
            background: #f3f4f6;
            color: #6b7280;
        }

        .tab-badge {
            padding: 2px 7px;
            border-radius: 20px;
            font-size: 0.65rem;
            font-weight: 800;
        }

        .tab-badge-aktif {
            background: #c7d2fe;
            color: #4338ca;
        }

        .tab-badge-alumni {
            background: #ddd6fe;
            color: #7c3aed;
        }

        .tab-badge-inactive {
            background: #e5e7eb;
            color: #9ca3af;
        }

        /* ── Table ── */
        .siswa-table {
            width: 100%;
            border-collapse: collapse;
        }

        .siswa-table th {
            padding: 10px 16px;
            font-size: 0.68rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .07em;
            color: #9ca3af;
            background: #f9fafb;
            border-bottom: 1px solid #f3f4f6;
            text-align: left;
        }

        .siswa-table td {
            padding: 12px 16px;
            border-bottom: 1px solid #f9fafb;
            font-size: 0.84rem;
            color: #374151;
        }

        .siswa-table tbody tr:hover td {
            background: #f5f3ff;
        }

        .siswa-table tbody tr:last-child td {
            border-bottom: none;
        }

        /* ── Modal ── */
        .modal-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(15, 23, 42, 0.55);
            backdrop-filter: blur(4px);
            z-index: 50;
            align-items: center;
            justify-content: center;
        }

        .modal-overlay.open {
            display: flex;
        }

        .modal-box {
            background: white;
            border-radius: 20px;
            width: 100%;
            max-width: 500px;
            margin: 16px;
            box-shadow: 0 24px 64px rgba(0, 0, 0, .18);
            overflow: hidden;
        }
    </style>

    <div class="siswa-wrap">

        
        <div class="mb-6">
            <p
                style="font-size:0.72rem;font-weight:700;letter-spacing:0.12em;text-transform:uppercase;color:#6366f1;margin-bottom:4px;">
                Sistem Informasi Akademik
            </p>
            <h1 style="font-size:1.9rem;font-weight:800;color:#1e1b4b;line-height:1.15;">Data Siswa</h1>
            <div
                style="width:44px;height:4px;background:linear-gradient(90deg,#6366f1,#3b82f6);border-radius:4px;margin-top:8px;">
            </div>
        </div>

        
        <?php if(session('success')): ?>
            <div
                style="display:flex;align-items:center;gap:10px;background:#ecfdf5;border:1px solid #6ee7b7;border-radius:14px;padding:12px 18px;color:#065f46;font-size:0.82rem;font-weight:600;margin-bottom:20px;">
                <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"
                    style="flex-shrink:0;">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <?php echo e(session('success')); ?>

            </div>
        <?php endif; ?>

        <?php if(session('error')): ?>
            <div
                style="display:flex;align-items:center;gap:10px;background:#fef2f2;border:1px solid #fca5a5;border-radius:14px;padding:12px 18px;color:#991b1b;font-size:0.82rem;font-weight:600;margin-bottom:20px;">
                <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"
                    style="flex-shrink:0;">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <?php echo e(session('error')); ?>

            </div>
        <?php endif; ?>

        <?php if(session('import_errors')): ?>
            <div
                style="background:#fef2f2;border:1px solid #fca5a5;border-radius:14px;padding:14px 18px;margin-bottom:20px;">
                <p style="font-size:0.82rem;font-weight:700;color:#991b1b;margin-bottom:8px;">Import gagal pada beberapa
                    baris:</p>
                <ul style="font-size:0.75rem;color:#dc2626;padding-left:16px;">
                    <?php $__currentLoopData = session('import_errors'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $err): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li style="margin-bottom:3px;"><?php echo e($err); ?></li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
            </div>
        <?php endif; ?>

        <?php if (\Illuminate\Support\Facades\Blade::check('hasanyrole', 'wali_murid')): ?>
            <div
                style="display:flex;align-items:center;gap:10px;background:#fef2f2;border:1px solid #fca5a5;border-radius:14px;padding:12px 18px;color:#991b1b;font-size:0.82rem;font-weight:600;margin-bottom:20px;">
                <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"
                    style="flex-shrink:0;">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                Anda sedang masuk sebagai wali murid dari <strong><?php echo e(Auth::user()->siswa->nama_lengkap); ?></strong>.
            </div>
        <?php endif; ?>

        
        <?php if($tab === 'aktif'): ?>
            <div class="mb-8">
                <h4
                    style="font-size:0.68rem;font-weight:700;text-transform:uppercase;letter-spacing:.1em;color:#9ca3af;margin-bottom:14px;">
                    Siswa Per Kelas
                </h4>
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                    <?php $__currentLoopData = $kelas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div style="position:relative;">
                            <?php if (\Illuminate\Support\Facades\Blade::check('hasanyrole', 'admin|guru|wali_kelas')): ?>
                                <a href="<?php echo e(route('siswa.kelas.show', $k->id)); ?>" class="card-kelas">
                                    <div
                                        style="display:flex;align-items:center;justify-content:space-between;margin-bottom:8px;">
                                        <span
                                            style="font-size:0.65rem;font-weight:700;text-transform:uppercase;letter-spacing:.08em;color:#6366f1;">Kelas</span>
                                        <span
                                            style="background:#eef2ff;color:#6366f1;font-size:0.68rem;font-weight:700;padding:3px 8px;border-radius:20px;">
                                            <?php echo e($k->siswa->count()); ?> siswa
                                        </span>
                                    </div>
                                    <p style="font-weight:800;color:#1e1b4b;font-size:1.15rem;margin:0;"><?php echo e($k->nama_kelas); ?>

                                    </p>
                                    <?php if($k->tingkat): ?>
                                        <p style="font-size:0.72rem;color:#9ca3af;margin-top:4px;"><?php echo e($k->tingkat); ?> —
                                            <?php echo e($k->jurusan); ?></p>
                                    <?php endif; ?>
                                </a>
                            <?php endif; ?>
                            <?php if (\Illuminate\Support\Facades\Blade::check('hasanyrole', 'admin')): ?>
                                <form action="<?php echo e(route('kelas.destroy', $k->id)); ?>" method="POST"
                                    onsubmit="return confirm('Hapus kelas <?php echo e($k->nama_kelas); ?>?')"
                                    style="position:absolute;top:8px;right:8px;">
                                    <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                                    <button type="submit"
                                        style="background:#fef2f2;border:1px solid #fca5a5;color:#ef4444;border-radius:50%;width:24px;height:24px;display:flex;align-items:center;justify-content:center;cursor:pointer;padding:0;"
                                        title="Hapus kelas">
                                        <svg width="12" height="12" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24" stroke-width="2.5">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                                        </svg>
                                    </button>
                                </form>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    <?php if($kelas->isEmpty()): ?>
                        <div class="col-span-4" style="text-align:center;padding:40px;color:#9ca3af;">
                            <p style="font-size:0.875rem;">Belum ada kelas tersedia.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        <?php endif; ?>

        
        <div class="main-card">

            
            <div
                style="display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:12px;padding:18px 22px;border-bottom:1px solid #f3f4f6;">

                
                <div class="tab-wrap">
                    <a href="?tab=aktif" class="tab-btn <?php echo e($tab === 'aktif' ? 'active-aktif' : 'inactive'); ?>">
                        <svg width="13" height="13" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                            stroke-width="2.5">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                        Siswa Aktif
                        <span class="tab-badge <?php echo e($tab === 'aktif' ? 'tab-badge-aktif' : 'tab-badge-inactive'); ?>">
                            <?php echo e($totalAktif); ?>

                        </span>
                    </a>
                    <a href="?tab=alumni" class="tab-btn <?php echo e($tab === 'alumni' ? 'active-alumni' : 'inactive'); ?>">
                        <svg width="13" height="13" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                            stroke-width="2.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 14l9-5-9-5-9 5 9 5z" />
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z" />
                        </svg>
                        Alumni
                        <span class="tab-badge <?php echo e($tab === 'alumni' ? 'tab-badge-alumni' : 'tab-badge-inactive'); ?>">
                            <?php echo e($totalAlumni); ?>

                        </span>
                    </a>
                </div>

                <div style="display:flex;gap:8px;flex-wrap:wrap;align-items:center;">

                    <?php if($tab === 'aktif'): ?>
                        
                        <?php if (\Illuminate\Support\Facades\Blade::check('hasanyrole', 'admin')): ?>
                            <button onclick="document.getElementById('modalTambahKelas').classList.add('open')"
                                style="background:linear-gradient(135deg,#8b5cf6,#6366f1);transition:all .2s;"
                                class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl text-white text-sm font-semibold">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                                </svg>
                                Tambah Kelas
                            </button>
                        <?php endif; ?>

                        
                        <?php if (\Illuminate\Support\Facades\Blade::check('hasanyrole', 'admin|wali_kelas')): ?>
                            <a href="<?php echo e(route('tambahdatasiswa')); ?>"
                                class="btn-tambah inline-flex items-center gap-2 px-4 py-2.5 rounded-xl text-white text-sm font-semibold">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 4v16m8-8H4" />
                                </svg>
                                Tambah Siswa
                            </a>
                        <?php endif; ?>

                        
                        <?php if (\Illuminate\Support\Facades\Blade::check('hasanyrole', 'admin|wali_kelas|kepala_sekolah')): ?>
                            <a href="<?php echo e(route('siswa.export')); ?>"
                                class="btn-export inline-flex items-center gap-2 px-4 py-2.5 rounded-xl text-white text-sm font-semibold">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                                </svg>
                                Export Excel
                            </a>
                            <button onclick="document.getElementById('modalImport').classList.add('open')"
                                class="btn-import inline-flex items-center gap-2 px-4 py-2.5 rounded-xl text-white text-sm font-semibold">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" />
                                </svg>
                                Import Excel
                            </button>
                        <?php endif; ?>
                    <?php endif; ?>

                    
                    <div class="relative">
                        <span class="absolute inset-y-0 left-3 flex items-center pointer-events-none">
                            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                        </span>
                        <input type="search" id="searchSiswa" oninput="cariSiswa()"
                            placeholder="<?php echo e($tab === 'alumni' ? 'Cari alumni...' : 'Cari siswa...'); ?>"
                            class="pl-9 pr-4 py-2.5 text-sm border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-200 focus:border-indigo-400 bg-gray-50 w-48">
                    </div>
                </div>
            </div>

            
            <div class="overflow-x-auto">
                <table class="siswa-table">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>NISS</th>
                            <th>NISN</th>
                            <th>Nama Lengkap</th>
                            <th>Nama Panggilan</th>
                            <th>Jenis Kelamin</th>
                            <th>Agama</th>
                            <?php if($tab === 'alumni'): ?>
                                <th>Tahun Lulus</th>
                                <th>Keterangan</th>
                            <?php endif; ?>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="tableSiswa">
                        <?php $__empty_1 = true; $__currentLoopData = $siswaList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr>
                                <td style="color:#d1d5db;font-weight:700;"><?php echo e($loop->iteration); ?></td>
                                <td style="font-family:monospace;font-size:0.78rem;color:#6b7280;"><?php echo e($s->niss); ?>

                                </td>
                                <td style="font-family:monospace;font-size:0.78rem;color:#6b7280;"><?php echo e($s->nisn); ?>

                                </td>
                                <td style="font-weight:700;color:#111827;"><?php echo e($s->nama_lengkap); ?></td>
                                <td style="color:#6b7280;"><?php echo e($s->nama_panggilan); ?></td>
                                <td>
                                    <span
                                        style="display:inline-flex;align-items:center;padding:3px 10px;border-radius:20px;font-size:0.7rem;font-weight:700;
                                        <?php echo e($s->jenis_kelamin == 'laki-laki' ? 'background:#eef2ff;color:#6366f1;' : 'background:#fdf2f8;color:#db2777;'); ?>">
                                        <?php echo e(ucfirst($s->jenis_kelamin)); ?>

                                    </span>
                                </td>
                                <td style="color:#6b7280;"><?php echo e($s->agama); ?></td>

                                <?php if($tab === 'alumni'): ?>
                                    <td>
                                        <span
                                            style="background:#f3f4f6;color:#374151;padding:3px 10px;border-radius:20px;font-size:0.75rem;font-weight:700;">
                                            <?php echo e($s->tahun_lulus ?? '—'); ?>

                                        </span>
                                    </td>
                                    <td style="color:#6b7280;font-size:0.78rem;"><?php echo e($s->keterangan_lulus ?? '—'); ?></td>
                                <?php endif; ?>

                                <td>
                                    <div style="display:flex;align-items:center;gap:12px;flex-wrap:wrap;">
                                        
                                        <a href="<?php echo e(route('siswa.show', $s->id)); ?>"
                                            style="display:inline-flex;align-items:center;gap:4px;font-size:0.75rem;font-weight:700;color:#6366f1;text-decoration:none;"
                                            onmouseover="this.style.textDecoration='underline'"
                                            onmouseout="this.style.textDecoration='none'">
                                            <svg width="13" height="13" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                            </svg>
                                            Detail
                                        </a>

                                        <?php if (\Illuminate\Support\Facades\Blade::check('hasanyrole', 'admin|wali_kelas')): ?>
                                            <?php if($tab === 'aktif'): ?>
                                                
                                                <button
                                                    onclick="bukaModalLuluskan(<?php echo e($s->id); ?>, '<?php echo e(addslashes($s->nama_lengkap)); ?>')"
                                                    style="display:inline-flex;align-items:center;gap:4px;font-size:0.75rem;font-weight:700;color:#7c3aed;background:none;border:none;cursor:pointer;padding:0;"
                                                    onmouseover="this.style.textDecoration='underline'"
                                                    onmouseout="this.style.textDecoration='none'">
                                                    <svg width="13" height="13" fill="none" stroke="currentColor"
                                                        viewBox="0 0 24 24" stroke-width="2">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            d="M12 14l9-5-9-5-9 5 9 5z" />
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z" />
                                                    </svg>
                                                    Luluskan
                                                </button>
                                            <?php else: ?>
                                                
                                                <form action="<?php echo e(route('siswa.aktifkan', $s->id)); ?>" method="POST"
                                                    onsubmit="return confirm('Aktifkan kembali <?php echo e($s->nama_lengkap); ?> sebagai siswa aktif?')">
                                                    <?php echo csrf_field(); ?>
                                                    <button type="submit"
                                                        style="display:inline-flex;align-items:center;gap:4px;font-size:0.75rem;font-weight:700;color:#059669;background:none;border:none;cursor:pointer;padding:0;"
                                                        onmouseover="this.style.textDecoration='underline'"
                                                        onmouseout="this.style.textDecoration='none'">
                                                        <svg width="13" height="13" fill="none"
                                                            stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                                d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                                                        </svg>
                                                        Aktifkan
                                                    </button>
                                                </form>
                                            <?php endif; ?>

                                            
                                            <form action="<?php echo e(route('siswa.destroy', $s->id)); ?>" method="POST"
                                                onsubmit="return confirm('Hapus data siswa <?php echo e($s->nama_lengkap); ?>?')">
                                                <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                                                <button type="submit"
                                                    style="display:inline-flex;align-items:center;gap:4px;font-size:0.75rem;font-weight:700;color:#ef4444;background:none;border:none;cursor:pointer;padding:0;"
                                                    onmouseover="this.style.textDecoration='underline'"
                                                    onmouseout="this.style.textDecoration='none'">
                                                    <svg width="13" height="13" fill="none" stroke="currentColor"
                                                        viewBox="0 0 24 24" stroke-width="2">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                    </svg>
                                                    Hapus
                                                </button>
                                            </form>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="<?php echo e($tab === 'alumni' ? 10 : 8); ?>"
                                    style="text-align:center;padding:56px;color:#9ca3af;">
                                    <svg width="44" height="44" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24" style="margin:0 auto 12px;display:block;opacity:.3;">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                            d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                                    </svg>
                                    <p style="font-size:0.875rem;font-weight:600;">
                                        <?php echo e($tab === 'alumni' ? 'Belum ada data alumni.' : 'Belum ada data siswa aktif.'); ?>

                                    </p>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            
            <div
                style="padding:12px 22px;border-top:1px solid #f3f4f6;background:#f9fafb;font-size:0.72rem;color:#9ca3af;">
                <?php if($tab === 'alumni'): ?>
                    Total <strong style="color:#7c3aed;"><?php echo e($totalAlumni); ?></strong> alumni terdaftar
                <?php else: ?>
                    Total <strong style="color:#6366f1;"><?php echo e($totalAktif); ?></strong> siswa aktif terdaftar
                <?php endif; ?>
            </div>
        </div>

    </div>

    
    <div id="modalLuluskan" class="modal-overlay" onclick="if(event.target===this)tutupModalLuluskan()">
        <div class="modal-box">
            <div
                style="padding:22px 26px 18px;border-bottom:1px solid #f3f4f6;display:flex;align-items:center;justify-content:space-between;">
                <div>
                    <h2 style="font-size:1.05rem;font-weight:800;color:#1e1b4b;margin:0;">Luluskan Siswa</h2>
                    <p id="modalLuluskanNama" style="font-size:0.78rem;color:#6366f1;margin-top:4px;font-weight:700;"></p>
                </div>
                <button onclick="tutupModalLuluskan()"
                    style="width:34px;height:34px;border-radius:10px;border:1px solid #f3f4f6;background:#f9fafb;display:flex;align-items:center;justify-content:center;cursor:pointer;color:#9ca3af;"
                    onmouseover="this.style.background='#fee2e2';this.style.color='#ef4444'"
                    onmouseout="this.style.background='#f9fafb';this.style.color='#9ca3af'">
                    <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                        stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
            <div style="padding:22px 26px;">
                <form id="formLuluskan" action="" method="POST">
                    <?php echo csrf_field(); ?>

                    <div style="margin-bottom:14px;">
                        <label style="display:block;font-size:0.75rem;font-weight:700;color:#374151;margin-bottom:6px;">
                            Tahun Lulus <span style="color:#ef4444;">*</span>
                        </label>
                        <input type="number" name="tahun_lulus" required value="<?php echo e(date('Y')); ?>" min="2000"
                            max="2099"
                            style="width:100%;padding:10px 14px;border:1.5px solid #e5e7eb;border-radius:10px;font-size:0.85rem;font-family:inherit;outline:none;box-sizing:border-box;"
                            onfocus="this.style.borderColor='#6366f1'" onblur="this.style.borderColor='#e5e7eb'">
                    </div>

                    <div style="margin-bottom:20px;">
                        <label style="display:block;font-size:0.75rem;font-weight:700;color:#374151;margin-bottom:6px;">
                            Keterangan
                        </label>
                        <select name="keterangan_lulus"
                            style="width:100%;padding:10px 14px;border:1.5px solid #e5e7eb;border-radius:10px;font-size:0.85rem;font-family:inherit;outline:none;background:white;box-sizing:border-box;"
                            onfocus="this.style.borderColor='#6366f1'" onblur="this.style.borderColor='#e5e7eb'">
                            <option value="Lulus">Lulus</option>
                            <option value="Lulus UN">Lulus UN</option>
                            <option value="Pindah Sekolah">Pindah Sekolah</option>
                            <option value="Mengundurkan Diri">Mengundurkan Diri</option>
                            <option value="Lainnya">Lainnya</option>
                        </select>
                    </div>

                    <div
                        style="background:#fef9c3;border:1px solid #fde68a;border-radius:10px;padding:10px 14px;margin-bottom:18px;font-size:0.78rem;color:#92400e;">
                        ⚠️ Siswa akan dipindahkan ke data alumni dan dilepas dari kelas aktif.
                    </div>

                    <div
                        style="display:flex;justify-content:flex-end;gap:10px;padding-top:16px;border-top:1px solid #f3f4f6;">
                        <button type="button" onclick="tutupModalLuluskan()"
                            style="padding:9px 20px;border-radius:10px;border:1.5px solid #e5e7eb;background:white;font-size:0.82rem;font-weight:700;color:#6b7280;cursor:pointer;font-family:inherit;">
                            Batal
                        </button>
                        <button type="submit"
                            style="padding:9px 22px;border-radius:10px;border:none;background:linear-gradient(135deg,#8b5cf6,#7c3aed);font-size:0.82rem;font-weight:700;color:white;cursor:pointer;font-family:inherit;display:inline-flex;align-items:center;gap:7px;">
                            <svg width="15" height="15" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                            </svg>
                            Luluskan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    
    <div id="modalImport" class="modal-overlay" onclick="if(event.target===this)tutupModal()">
        <div class="modal-box">
            <div
                style="padding:22px 26px 18px;border-bottom:1px solid #f3f4f6;display:flex;align-items:center;justify-content:space-between;">
                <div>
                    <h2 style="font-size:1.05rem;font-weight:800;color:#1e1b4b;margin:0;">Import Data Siswa</h2>
                    <p style="font-size:0.72rem;color:#9ca3af;margin-top:4px;">Upload file Excel sesuai template</p>
                </div>
                <button onclick="tutupModal()"
                    style="width:34px;height:34px;border-radius:10px;border:1px solid #f3f4f6;background:#f9fafb;display:flex;align-items:center;justify-content:center;cursor:pointer;color:#9ca3af;"
                    onmouseover="this.style.background='#fee2e2';this.style.color='#ef4444'"
                    onmouseout="this.style.background='#f9fafb';this.style.color='#9ca3af'">
                    <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                        stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
            <div style="padding:22px 26px;">
                <a href="<?php echo e(route('siswa.template.download')); ?>"
                    style="display:flex;align-items:center;gap:12px;background:#ecfdf5;border:1.5px solid #6ee7b7;border-radius:14px;padding:14px 16px;text-decoration:none;margin-bottom:16px;transition:background .15s;"
                    onmouseover="this.style.background='#d1fae5'" onmouseout="this.style.background='#ecfdf5'">
                    <div
                        style="width:42px;height:42px;border-radius:12px;background:#10b981;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                        <svg width="20" height="20" fill="none" stroke="white" viewBox="0 0 24 24"
                            stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                        </svg>
                    </div>
                    <div>
                        <div style="font-size:0.85rem;font-weight:700;color:#065f46;">Download Template Excel</div>
                        <div style="font-size:0.72rem;color:#059669;margin-top:2px;">template_import_siswa.xlsx — 45 kolom
                            lengkap</div>
                    </div>
                    <div
                        style="margin-left:auto;font-size:0.72rem;font-weight:700;background:#d1fae5;color:#059669;padding:4px 10px;border-radius:20px;">
                        .xlsx</div>
                </a>

                <div style="display:flex;align-items:center;gap:10px;margin-bottom:16px;">
                    <div style="flex:1;height:1px;background:#f3f4f6;"></div>
                    <span style="font-size:0.7rem;color:#9ca3af;font-weight:600;">ATAU UPLOAD FILE</span>
                    <div style="flex:1;height:1px;background:#f3f4f6;"></div>
                </div>

                <form action="<?php echo e(route('siswa.import')); ?>" method="POST" enctype="multipart/form-data">
                    <?php echo csrf_field(); ?>
                    <div id="dropZone"
                        style="border:2px dashed #c7d2fe;border-radius:14px;padding:28px 20px;text-align:center;cursor:pointer;background:#f9fafb;position:relative;transition:all .2s;"
                        onclick="document.getElementById('fileImport').click()"
                        ondragenter="event.preventDefault();this.style.background='#eef2ff';this.style.borderColor='#6366f1';"
                        ondragover="event.preventDefault();this.style.background='#eef2ff';this.style.borderColor='#6366f1';"
                        ondragleave="this.style.background='#f9fafb';this.style.borderColor='#c7d2fe';"
                        ondrop="handleDrop(event)">
                        <input type="file" name="file_import" id="fileImport" accept=".xlsx,.xls"
                            style="display:none;" onchange="showFileName(this)">
                        <svg id="uploadIcon" width="38" height="38" fill="none" stroke="#6366f1"
                            viewBox="0 0 24 24" stroke-width="1.5" style="margin:0 auto 10px;display:block;">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5m-13.5-9L12 3m0 0l4.5 4.5M12 3v13.5" />
                        </svg>
                        <p id="uploadText" style="font-size:0.85rem;font-weight:700;color:#6366f1;margin:0;">Klik atau
                            drag & drop file di sini</p>
                        <p style="font-size:0.72rem;color:#9ca3af;margin-top:5px;">.xlsx atau .xls — Maks. 5MB</p>
                    </div>
                    <div
                        style="display:flex;justify-content:flex-end;gap:10px;margin-top:18px;padding-top:16px;border-top:1px solid #f3f4f6;">
                        <button type="button" onclick="tutupModal()"
                            style="padding:9px 20px;border-radius:10px;border:1.5px solid #e5e7eb;background:white;font-size:0.82rem;font-weight:700;color:#6b7280;cursor:pointer;font-family:inherit;">
                            Batal
                        </button>
                        <button type="submit" id="btnImport" disabled
                            style="padding:9px 22px;border-radius:10px;border:none;background:linear-gradient(135deg,#6366f1,#3b82f6);font-size:0.82rem;font-weight:700;color:white;cursor:pointer;font-family:inherit;display:inline-flex;align-items:center;gap:7px;opacity:0.4;pointer-events:none;">
                            <svg width="15" height="15" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" />
                            </svg>
                            Import Sekarang
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    
    <div id="modalTambahKelas" class="modal-overlay" onclick="if(event.target===this)tutupModalKelas()">
        <div class="modal-box">
            <div
                style="padding:22px 26px 18px;border-bottom:1px solid #f3f4f6;display:flex;align-items:center;justify-content:space-between;">
                <div>
                    <h2 style="font-size:1.05rem;font-weight:800;color:#1e1b4b;margin:0;">Tambah Kelas Baru</h2>
                    <p style="font-size:0.72rem;color:#9ca3af;margin-top:4px;">Isi data kelas yang akan ditambahkan</p>
                </div>
                <button onclick="tutupModalKelas()"
                    style="width:34px;height:34px;border-radius:10px;border:1px solid #f3f4f6;background:#f9fafb;display:flex;align-items:center;justify-content:center;cursor:pointer;color:#9ca3af;">
                    <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                        stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
            <div style="padding:22px 26px;">
                <form action="<?php echo e(route('kelas.store')); ?>" method="POST">
                    <?php echo csrf_field(); ?>
                    <div style="margin-bottom:14px;">
                        <label
                            style="display:block;font-size:0.75rem;font-weight:700;color:#374151;margin-bottom:6px;">Nama
                            Kelas <span style="color:#ef4444;">*</span></label>
                        <input type="text" name="nama_kelas" required placeholder="Contoh: XII RPL 1"
                            style="width:100%;padding:10px 14px;border:1.5px solid #e5e7eb;border-radius:10px;font-size:0.85rem;font-family:inherit;outline:none;box-sizing:border-box;"
                            onfocus="this.style.borderColor='#6366f1'" onblur="this.style.borderColor='#e5e7eb'">
                    </div>
                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;margin-bottom:14px;">
                        <div>
                            <label
                                style="display:block;font-size:0.75rem;font-weight:700;color:#374151;margin-bottom:6px;">Tingkat</label>
                            <select name="tingkat"
                                style="width:100%;padding:10px 14px;border:1.5px solid #e5e7eb;border-radius:10px;font-size:0.85rem;font-family:inherit;outline:none;background:white;box-sizing:border-box;"
                                onfocus="this.style.borderColor='#6366f1'" onblur="this.style.borderColor='#e5e7eb'">
                                <option value="">-- Pilih --</option>
                                <option value="X">X</option>
                                <option value="XI">XI</option>
                                <option value="XII">XII</option>
                            </select>
                        </div>
                        <div>
                            <label
                                style="display:block;font-size:0.75rem;font-weight:700;color:#374151;margin-bottom:6px;">Jurusan</label>
                            <input type="text" name="jurusan" placeholder="Contoh: RPL"
                                style="width:100%;padding:10px 14px;border:1.5px solid #e5e7eb;border-radius:10px;font-size:0.85rem;font-family:inherit;outline:none;box-sizing:border-box;"
                                onfocus="this.style.borderColor='#6366f1'" onblur="this.style.borderColor='#e5e7eb'">
                        </div>
                    </div>
                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;margin-bottom:14px;">
                        <div>
                            <label
                                style="display:block;font-size:0.75rem;font-weight:700;color:#374151;margin-bottom:6px;">Tahun
                                Ajaran</label>
                            <input type="number" name="tahun_ajaran" placeholder="Contoh: 2025" min="2000"
                                max="2099"
                                style="width:100%;padding:10px 14px;border:1.5px solid #e5e7eb;border-radius:10px;font-size:0.85rem;font-family:inherit;outline:none;box-sizing:border-box;"
                                onfocus="this.style.borderColor='#6366f1'" onblur="this.style.borderColor='#e5e7eb'">
                        </div>
                        <div>
                            <label
                                style="display:block;font-size:0.75rem;font-weight:700;color:#374151;margin-bottom:6px;">Semester</label>
                            <select name="semester"
                                style="width:100%;padding:10px 14px;border:1.5px solid #e5e7eb;border-radius:10px;font-size:0.85rem;font-family:inherit;outline:none;background:white;box-sizing:border-box;"
                                onfocus="this.style.borderColor='#6366f1'" onblur="this.style.borderColor='#e5e7eb'">
                                <option value="ganjil">Ganjil</option>
                                <option value="genap">Genap</option>
                            </select>
                        </div>
                    </div>
                    <div style="margin-bottom:20px;">
                        <label
                            style="display:block;font-size:0.75rem;font-weight:700;color:#374151;margin-bottom:6px;">Wali
                            Kelas</label>
                        <select name="wali_kelas_id"
                            style="width:100%;padding:10px 14px;border:1.5px solid #e5e7eb;border-radius:10px;font-size:0.85rem;font-family:inherit;outline:none;background:white;box-sizing:border-box;"
                            onfocus="this.style.borderColor='#6366f1'" onblur="this.style.borderColor='#e5e7eb'">
                            <option value="">-- Tanpa Wali Kelas --</option>
                            <?php $__currentLoopData = $guru; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $g): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($g->id); ?>"><?php echo e($g->nama); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>
                    <div
                        style="display:flex;justify-content:flex-end;gap:10px;padding-top:16px;border-top:1px solid #f3f4f6;">
                        <button type="button" onclick="tutupModalKelas()"
                            style="padding:9px 20px;border-radius:10px;border:1.5px solid #e5e7eb;background:white;font-size:0.82rem;font-weight:700;color:#6b7280;cursor:pointer;font-family:inherit;">
                            Batal
                        </button>
                        <button type="submit"
                            style="padding:9px 22px;border-radius:10px;border:none;background:linear-gradient(135deg,#8b5cf6,#6366f1);font-size:0.82rem;font-weight:700;color:white;cursor:pointer;font-family:inherit;display:inline-flex;align-items:center;gap:7px;">
                            <svg width="15" height="15" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                            </svg>
                            Simpan Kelas
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        // ── Modal Import ──
        function tutupModal() {
            document.getElementById('modalImport').classList.remove('open');
            document.getElementById('fileImport').value = '';
            document.getElementById('uploadText').textContent = 'Klik atau drag & drop file di sini';
            document.getElementById('uploadText').style.color = '#6366f1';
            document.getElementById('uploadIcon').style.stroke = '#6366f1';
            const btn = document.getElementById('btnImport');
            btn.style.opacity = '0.4';
            btn.style.pointerEvents = 'none';
            btn.disabled = true;
        }

        function showFileName(input) {
            if (input.files && input.files[0]) {
                document.getElementById('uploadText').textContent = '✅ ' + input.files[0].name;
                document.getElementById('uploadText').style.color = '#059669';
                document.getElementById('uploadIcon').style.stroke = '#059669';
                const btn = document.getElementById('btnImport');
                btn.style.opacity = '1';
                btn.style.pointerEvents = 'auto';
                btn.disabled = false;
            }
        }

        function handleDrop(e) {
            e.preventDefault();
            e.stopPropagation();
            document.getElementById('dropZone').style.background = '#f9fafb';
            document.getElementById('dropZone').style.borderColor = '#c7d2fe';
            const files = e.dataTransfer.files;
            if (!files || files.length === 0) return;
            const file = files[0];
            if (!file.name.endsWith('.xlsx') && !file.name.endsWith('.xls')) {
                alert('File harus berformat .xlsx atau .xls');
                return;
            }
            const input = document.getElementById('fileImport');
            try {
                const dt = new DataTransfer();
                dt.items.add(file);
                input.files = dt.files;
            } catch (err) {
                console.error(err);
            }
            document.getElementById('uploadText').textContent = '✅ ' + file.name;
            document.getElementById('uploadText').style.color = '#059669';
            document.getElementById('uploadIcon').style.stroke = '#059669';
            const btn = document.getElementById('btnImport');
            btn.style.opacity = '1';
            btn.style.pointerEvents = 'auto';
            btn.disabled = false;
        }

        // ── Modal Tambah Kelas ──
        function tutupModalKelas() {
            document.getElementById('modalTambahKelas').classList.remove('open');
        }

        // ── Modal Luluskan ──
        function bukaModalLuluskan(siswaId, namaSiswa) {
            document.getElementById('formLuluskan').action = '/siswa/' + siswaId + '/luluskan';
            document.getElementById('modalLuluskanNama').textContent = namaSiswa;
            document.getElementById('modalLuluskan').classList.add('open');
        }

        function tutupModalLuluskan() {
            document.getElementById('modalLuluskan').classList.remove('open');
        }

        // ── Search ──
        function cariSiswa() {
            const q = document.getElementById('searchSiswa').value.toLowerCase();
            document.querySelectorAll('#tableSiswa tr').forEach(row => {
                row.style.display = row.textContent.toLowerCase().includes(q) ? '' : 'none';
            });
        }
    </script>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\siakad\resources\views/datasiswa.blade.php ENDPATH**/ ?>