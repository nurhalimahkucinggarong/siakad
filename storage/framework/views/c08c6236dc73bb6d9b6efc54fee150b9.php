
<?php $__env->startSection('title', 'Isi Absensi'); ?>
<?php $__env->startSection('content'); ?>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=JetBrains+Mono:wght@500&display=swap');

        .abs-wrap {
            font-family: 'Plus Jakarta Sans', sans-serif;
            min-height: 100vh;
            background: #f0f4ff;
            padding: 28px 24px 48px;
        }

        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: .8rem;
            font-weight: 600;
            color: #6366f1;
            text-decoration: none;
            margin-bottom: 16px;
        }

        .back-link:hover {
            text-decoration: underline;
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
            margin-bottom: 20px;
        }

        /* Info card */
        .info-card {
            background: #fff;
            border: 1.5px solid #e0e7ff;
            border-radius: 16px;
            padding: 16px 20px;
            margin-bottom: 20px;
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            box-shadow: 0 2px 8px rgba(99, 102, 241, .07);
        }

        .info-item {
            display: flex;
            flex-direction: column;
            gap: 2px;
        }

        .info-label {
            font-size: .65rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .08em;
            color: #9ca3af;
        }

        .info-val {
            font-size: .88rem;
            font-weight: 700;
            color: #1e1b4b;
        }

        /* Pertemuan pills */
        .pertemuan-nav {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-bottom: 20px;
        }

        .pil {
            padding: 6px 14px;
            border-radius: 20px;
            font-size: .75rem;
            font-weight: 700;
            background: #fff;
            border: 1.5px solid #e0e7ff;
            color: #6366f1;
            text-decoration: none;
            transition: all .2s;
        }

        .pil:hover,
        .pil.active {
            background: linear-gradient(135deg, #6366f1, #3b82f6);
            color: #fff;
            border-color: transparent;
        }

        .pil-new {
            border-style: dashed;
            color: #10b981;
            border-color: #6ee7b7;
        }

        .pil-new:hover {
            background: #ecfdf5;
            color: #059669;
            border-color: #10b981;
        }

        /* Filter */
        .filter-card {
            background: #fff;
            border: 1px solid #e5e7eb;
            border-radius: 14px;
            padding: 14px 18px;
            margin-bottom: 18px;
            display: flex;
            flex-wrap: wrap;
            gap: 14px;
            align-items: flex-end;
        }

        .f-label {
            display: block;
            font-size: .68rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .07em;
            color: #9ca3af;
            margin-bottom: 5px;
        }

        .f-input {
            font-family: inherit;
            border: 1.5px solid #e5e7eb;
            border-radius: 10px;
            padding: 8px 14px;
            font-size: .82rem;
            color: #111827;
            background: #f9fafb;
            outline: none;
            transition: border-color .2s;
        }

        .f-input:focus {
            border-color: #6366f1;
            background: #fff;
        }

        /* Alert */
        .alert {
            padding: 12px 16px;
            border-radius: 12px;
            margin-bottom: 16px;
            font-size: .82rem;
            font-weight: 600;
        }

        .alert-green {
            background: #ecfdf5;
            border: 1px solid #6ee7b7;
            color: #065f46;
        }

        /* Table */
        .table-card {
            background: #fff;
            border-radius: 20px;
            border: 1px solid #e5e7eb;
            box-shadow: 0 2px 8px rgba(0, 0, 0, .05);
            overflow: hidden;
        }

        .table-head {
            padding: 16px 22px;
            border-bottom: 1px solid #f3f4f6;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 8px;
        }

        .table-title {
            font-size: .9rem;
            font-weight: 700;
            color: #1e1b4b;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: linear-gradient(135deg, #6366f1, #3b82f6);
            flex-shrink: 0;
        }

        .table-sub {
            font-size: .72rem;
            color: #9ca3af;
            margin-top: 3px;
        }

        .abs-table {
            width: 100%;
            border-collapse: collapse;
        }

        .abs-table th {
            padding: 10px 14px;
            font-size: .67rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .07em;
            color: #9ca3af;
            background: #f9fafb;
            border-bottom: 1px solid #f3f4f6;
            text-align: left;
            white-space: nowrap;
        }

        .abs-table td {
            padding: 10px 14px;
            border-bottom: 1px solid #f9fafb;
            font-size: .83rem;
            color: #374151;
            vertical-align: middle;
        }

        .abs-table tbody tr:hover td {
            background: #f5f3ff;
        }

        .abs-table tbody tr:last-child td {
            border-bottom: none;
        }

        .avatar {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-size: .7rem;
            font-weight: 700;
            flex-shrink: 0;
        }

        .nis-text {
            font-family: 'JetBrains Mono', monospace;
            font-size: .75rem;
            color: #6b7280;
        }

        .status-select {
            font-family: inherit;
            border: 1.5px solid #e5e7eb;
            border-radius: 8px;
            padding: 6px 10px;
            font-size: .78rem;
            font-weight: 600;
            outline: none;
            cursor: pointer;
            transition: border-color .15s;
            background: #f9fafb;
        }

        .ket-input {
            font-family: inherit;
            border: 1.5px solid #e5e7eb;
            border-radius: 8px;
            padding: 6px 10px;
            font-size: .78rem;
            width: 150px;
            outline: none;
            background: #f9fafb;
            transition: border-color .15s;
        }

        .ket-input:focus {
            border-color: #6366f1;
            background: #fff;
        }

        .btn-save {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            background: linear-gradient(135deg, #10b981, #059669);
            color: #fff;
            font-family: inherit;
            font-size: .82rem;
            font-weight: 700;
            padding: 10px 24px;
            border-radius: 12px;
            border: none;
            cursor: pointer;
            transition: opacity .2s, transform .2s;
        }

        .btn-save:hover {
            opacity: .88;
            transform: translateY(-1px);
        }
    </style>

    <div class="abs-wrap">
        <?php
            $canEdit = auth()->user()->hasRole('guru');
            $readOnly = !$canEdit;
        ?>
        <a href="<?php echo e(route('absensi.siswa.index')); ?>" class="back-link">
            ← Kembali ke Daftar Pembelajaran
        </a>

        <p class="abs-eyebrow">Absensi Siswa</p>
        <h1 class="abs-title"><?php echo e($pembelajaran->mataPelajaran->nama_mapel ?? '-'); ?></h1>
        <div class="abs-bar"></div>
        <?php if($readOnly): ?>
            <div
                style="display:flex;align-items:center;gap:10px;padding:12px 16px;
                background:#eef2ff;border:1px solid #c7d2fe;border-radius:12px;
                margin-bottom:16px;font-size:.82rem;font-weight:600;color:#4338ca;">
                ℹ️ Anda hanya dapat <strong>&nbsp;melihat&nbsp;</strong> data absensi.
            </div>
        <?php endif; ?>

        
        <div class="info-card">
            <div class="info-item">
                <span class="info-label">Kelas</span>
                <span class="info-val"><?php echo e($pembelajaran->kelas->nama_kelas ?? '-'); ?></span>
            </div>
            <div class="info-item">
                <span class="info-label">Mata Pelajaran</span>
                <span class="info-val"><?php echo e($pembelajaran->mataPelajaran->nama_mapel ?? '-'); ?></span>
            </div>
            <div class="info-item">
                <span class="info-label">Guru</span>
                <span class="info-val"><?php echo e($pembelajaran->guru->nama ?? '-'); ?></span>
            </div>
            <div class="info-item">
                <span class="info-label">Semester</span>
                <span class="info-val"><?php echo e(ucfirst($pembelajaran->semester ?? '-')); ?></span>
            </div>
            <div class="info-item">
                <span class="info-label">Tahun Ajaran</span>
                <span class="info-val"><?php echo e($pembelajaran->tahun_ajaran ?? '-'); ?></span>
            </div>
        </div>

        
        <?php if($pertemuanList->isNotEmpty()): ?>
            <div
                style="margin-bottom:8px;font-size:.72rem;font-weight:700;color:#9ca3af;text-transform:uppercase;letter-spacing:.08em">
                Pertemuan Tersimpan:</div>
            <div class="pertemuan-nav">
                <?php $__currentLoopData = $pertemuanList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pt): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <a href="<?php echo e(route('absensi.siswa.form', $pembelajaran->id)); ?>?pertemuan=<?php echo e($pt->pertemuan_ke); ?>&tanggal=<?php echo e($pt->tanggal); ?>"
                        class="pil <?php echo e($pertemuan == $pt->pertemuan_ke ? 'active' : ''); ?>">
                        P-<?php echo e($pt->pertemuan_ke); ?>

                        <span
                            style="opacity:.7;font-size:.65rem;margin-left:2px"><?php echo e(\Carbon\Carbon::parse($pt->tanggal)->format('d/m')); ?></span>
                    </a>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                <?php if(!$pertemuanList->pluck('pertemuan_ke')->contains($pertemuanBaru)): ?>
                    <a href="<?php echo e(route('absensi.siswa.form', $pembelajaran->id)); ?>?pertemuan=<?php echo e($pertemuanBaru); ?>"
                        class="pil pil-new <?php echo e($pertemuan == $pertemuanBaru ? 'active' : ''); ?>">
                        + P-<?php echo e($pertemuanBaru); ?> (Baru)
                    </a>
                <?php endif; ?>
            </div>
        <?php endif; ?>

        
        <?php if(session('success')): ?>
            <div class="alert alert-green">✅ <?php echo e(session('success')); ?></div>
        <?php endif; ?>

        
        <div class="filter-card">
            <div>
                <label class="f-label">Pertemuan Ke</label>
                <input type="number" id="inp_pertemuan" value="<?php echo e($pertemuan); ?>" min="1" class="f-input"
                    style="width:80px">
            </div>
            <div>
                <label class="f-label">Tanggal</label>
                <input type="date" id="inp_tanggal" value="<?php echo e($tanggal); ?>" class="f-input">
            </div>
            <button type="button" onclick="loadPertemuan()"
                style="padding:9px 18px;border-radius:10px;border:none;background:linear-gradient(135deg,#6366f1,#3b82f6);color:#fff;font-family:inherit;font-size:.82rem;font-weight:700;cursor:pointer">
                Tampilkan
            </button>
        </div>

        
        <div class="table-card">
            <div class="table-head">
                <div>
                    <div class="table-title">
                        <div class="dot"></div> Pertemuan ke-<?php echo e($pertemuan); ?>

                    </div>
                    <div class="table-sub">
                        <?php echo e(\Carbon\Carbon::parse($tanggal)->translatedFormat('l, d F Y')); ?>

                        &mdash; <?php echo e($siswas->count()); ?> siswa
                    </div>
                </div>
                <a href="<?php echo e(route('absensi.siswa.rekap', ['pembelajaran_id' => $pembelajaran->id])); ?>"
                    style="font-size:.78rem;font-weight:700;color:#6366f1;text-decoration:none">
                    Lihat Rekap →
                </a>
            </div>

            <form method="POST" action="<?php echo e(route('absensi.siswa.store')); ?>">
                <?php echo csrf_field(); ?>
                <input type="hidden" name="pembelajaran_id" value="<?php echo e($pembelajaran->id); ?>">
                <input type="hidden" name="pertemuan_ke" id="form_pertemuan" value="<?php echo e($pertemuan); ?>">
                <input type="hidden" name="tanggal" id="form_tanggal" value="<?php echo e($tanggal); ?>">

                <div style="overflow-x:auto">
                    <table class="abs-table">
                        <thead>
                            <tr>
                                <th style="width:36px">#</th>
                                <th>NIPD</th>
                                <th>NISN</th>
                                <th>Nama Siswa</th>
                                <th>Status Kehadiran</th>
                                <th>Keterangan</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__currentLoopData = $siswas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $siswa): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php $abs = $absensiExisting[$siswa->id] ?? null; ?>
                                <tr>
                                    <td style="color:#d1d5db;font-weight:700"><?php echo e($i + 1); ?></td>
                                    <td><span class="nis-text"><?php echo e($siswa->niss ?? '-'); ?></span></td>
                                    <td><span class="nis-text"><?php echo e($siswa->nisn ?? '-'); ?></span></td>
                                    <td>
                                        <input type="hidden" name="absensi[<?php echo e($i); ?>][siswa_id]"
                                            value="<?php echo e($siswa->id); ?>">
                                        <div style="display:flex;align-items:center;gap:10px">
                                            <div class="avatar"
                                                style="background:<?php echo e(['linear-gradient(135deg,#6366f1,#8b5cf6)', 'linear-gradient(135deg,#10b981,#0d9488)', 'linear-gradient(135deg,#f59e0b,#ea580c)', 'linear-gradient(135deg,#3b82f6,#0ea5e9)'][crc32($siswa->nama_lengkap) % 4]); ?>">
                                                <?php echo e(strtoupper(substr($siswa->nama_lengkap, 0, 2))); ?>

                                            </div>
                                            <span style="font-weight:600;color:#111827"><?php echo e($siswa->nama_lengkap); ?></span>
                                        </div>
                                    </td>
                                    <td>
                                        <select name="absensi[<?php echo e($i); ?>][status]" onchange="updateStatus(this)"
                                            class="status-select" <?php if($readOnly): ?> disabled <?php endif; ?>>
                                            <?php $__currentLoopData = ['Hadir', 'Sakit', 'Izin', 'Alpha', 'Dispensasi']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $st): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <option value="<?php echo e($st); ?>"
                                                    <?php echo e(($abs ? $abs->status : 'Hadir') === $st ? 'selected' : ''); ?>>
                                                    <?php echo e($st); ?>

                                                </option>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        </select>
                                    </td>
                                    <td>

                                        <input type="text" name="absensi[<?php echo e($i); ?>][keterangan]"
                                            value="<?php echo e($abs?->keterangan); ?>" placeholder="Opsional..." class="ket-input"
                                            <?php if($readOnly): ?> disabled <?php endif; ?>>

                                    </td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tbody>
                    </table>
                    </table>
                </div>

                <?php if($canEdit): ?>
                    <div style="display:flex;justify-content:flex-end;padding:16px 22px;border-top:1px solid #f3f4f6">
                        <button type="submit" class="btn-save">
                            <svg width="15" height="15" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                            </svg>
                            Simpan Pertemuan ke-<?php echo e($pertemuan); ?>

                        </button>
                    </div>
                <?php endif; ?>
            </form>
        </div>
        </form>
    </div>
    </div>

    <?php $__env->startPush('scripts'); ?>
        <script>
            const statusStyle = {
                Hadir: {
                    bg: '#ecfdf5',
                    color: '#059669',
                    border: '#6ee7b7'
                },
                Sakit: {
                    bg: '#fffbeb',
                    color: '#d97706',
                    border: '#fcd34d'
                },
                Izin: {
                    bg: '#eef2ff',
                    color: '#6366f1',
                    border: '#c7d2fe'
                },
                Alpha: {
                    bg: '#fef2f2',
                    color: '#dc2626',
                    border: '#fca5a5'
                },
                Dispensasi: {
                    bg: '#f0fdf4',
                    color: '#16a34a',
                    border: '#86efac'
                },
            };

            function updateStatus(s) {
                const st = statusStyle[s.value] || {};
                s.style.background = st.bg || '';
                s.style.color = st.color || '';
                s.style.borderColor = st.border || '';
            }
            document.querySelectorAll('.status-select').forEach(updateStatus);

            function loadPertemuan() {
                const p = document.getElementById('inp_pertemuan').value;
                const t = document.getElementById('inp_tanggal').value;
                window.location.href = '<?php echo e(route('absensi.siswa.form', $pembelajaran->id)); ?>?pertemuan=' + p + '&tanggal=' + t;
            }
        </script>
    <?php $__env->stopPush(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\siakad\resources\views/absensisiswaform.blade.php ENDPATH**/ ?>