

<?php $__env->startSection('title', 'Raport Wali Kelas'); ?>

<?php $__env->startSection('content'); ?>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');

        .rwk-wrap {
            font-family: 'Plus Jakarta Sans', sans-serif;
            min-height: 100vh;
            background: #f0f4ff;
            padding: 28px 24px 48px;
        }

        /* ── Header ── */
        .rwk-header {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 28px;
        }

        .rwk-header-left p {
            font-size: 0.75rem;
            font-weight: 700;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            color: #6366f1;
            margin-bottom: 4px;
        }

        .rwk-header-left h1 {
            font-size: 2rem;
            font-weight: 800;
            color: #1e1b4b;
            line-height: 1.15;
        }

        .rwk-header-left .underline-bar {
            width: 48px;
            height: 4px;
            background: linear-gradient(90deg, #6366f1, #3b82f6);
            border-radius: 4px;
            margin-top: 8px;
        }

        /* ── Alert ── */
        .alert-success {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 12px 16px;
            background: #ecfdf5;
            border: 1px solid #6ee7b7;
            border-radius: 12px;
            margin-bottom: 20px;
            font-size: 0.82rem;
            font-weight: 600;
            color: #065f46;
        }

        /* ── Stat Cards ── */
        .stat-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(160px, 1fr));
            gap: 16px;
            margin-bottom: 24px;
        }

        .stat-card {
            background: white;
            border-radius: 16px;
            padding: 20px 20px 16px;
            border: 1px solid #e5e7eb;
            box-shadow: 0 2px 8px rgba(0, 0, 0, .05);
            position: relative;
            overflow: hidden;
            transition: transform .2s, box-shadow .2s;
        }

        .stat-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 24px rgba(0, 0, 0, .09);
        }

        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
        }

        .stat-card.indigo::before {
            background: linear-gradient(90deg, #6366f1, #818cf8);
        }

        .stat-card.blue::before {
            background: linear-gradient(90deg, #3b82f6, #60a5fa);
        }

        .stat-card.emerald::before {
            background: linear-gradient(90deg, #10b981, #34d399);
        }

        .stat-card.rose::before {
            background: linear-gradient(90deg, #f43f5e, #fb7185);
        }

        .stat-card.amber::before {
            background: linear-gradient(90deg, #f59e0b, #fbbf24);
        }

        .stat-card.violet::before {
            background: linear-gradient(90deg, #7c3aed, #a78bfa);
        }

        .stat-icon {
            width: 40px;
            height: 40px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 12px;
        }

        .stat-card.indigo .stat-icon {
            background: #eef2ff;
            color: #6366f1;
        }

        .stat-card.blue .stat-icon {
            background: #eff6ff;
            color: #3b82f6;
        }

        .stat-card.emerald.stat-icon {
            background: #ecfdf5;
            color: #10b981;
        }

        .stat-card.rose .stat-icon {
            background: #fff1f2;
            color: #f43f5e;
        }

        .stat-card.amber .stat-icon {
            background: #fffbeb;
            color: #f59e0b;
        }

        .stat-card.violet .stat-icon {
            background: #f5f3ff;
            color: #7c3aed;
        }

        .stat-label {
            font-size: 0.7rem;
            font-weight: 700;
            letter-spacing: 0.07em;
            text-transform: uppercase;
            color: #9ca3af;
            margin-bottom: 4px;
        }

        .stat-value {
            font-size: 1.9rem;
            font-weight: 800;
            color: #111827;
            line-height: 1;
        }

        .stat-value.teal {
            color: #0d9488;
        }

        .stat-value.blue {
            color: #2563eb;
        }

        .stat-value.green {
            color: #059669;
        }

        .stat-value.red {
            color: #dc2626;
        }

        .stat-value.amber {
            color: #d97706;
        }

        .stat-sub {
            font-size: 0.72rem;
            color: #6b7280;
            margin-top: 5px;
        }

        /* ── Panel ── */
        .panel {
            background: white;
            border-radius: 16px;
            border: 1px solid #e5e7eb;
            box-shadow: 0 2px 8px rgba(0, 0, 0, .05);
            overflow: hidden;
            margin-bottom: 20px;
        }

        .panel-head {
            padding: 16px 22px 13px;
            border-bottom: 1px solid #f3f4f6;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 10px;
        }

        .panel-title {
            font-size: 0.9rem;
            font-weight: 700;
            color: #1e1b4b;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .panel-title-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: linear-gradient(135deg, #6366f1, #3b82f6);
        }

        /* ── Filter ── */
        .filter-bar {
            display: flex;
            align-items: flex-end;
            gap: 12px;
            flex-wrap: wrap;
            padding: 16px 22px;
        }

        .fb-group {
            display: flex;
            flex-direction: column;
            gap: 5px;
            flex: 1;
            min-width: 150px;
        }

        .filter-label {
            font-size: 0.68rem;
            font-weight: 700;
            color: #9ca3af;
            text-transform: uppercase;
            letter-spacing: .07em;
        }

        .filter-sel {
            padding: 8px 12px;
            border: 1.5px solid #e0e7ff;
            border-radius: 10px;
            font-size: 0.82rem;
            font-family: 'Plus Jakarta Sans', sans-serif;
            color: #1e1b4b;
            background: #f9fafb;
            outline: none;
            cursor: pointer;
            transition: border-color .2s;
            width: 100%;
        }

        .filter-sel:focus {
            border-color: #6366f1;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 9px 18px;
            border-radius: 10px;
            font-size: 0.8rem;
            font-weight: 700;
            font-family: 'Plus Jakarta Sans', sans-serif;
            cursor: pointer;
            border: none;
            transition: all .2s;
            text-decoration: none;
        }

        .btn svg {
            width: 14px;
            height: 14px;
            stroke: currentColor;
            fill: none;
            stroke-width: 2;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .btn-primary {
            background: linear-gradient(135deg, #6366f1, #3b82f6);
            color: white;
            box-shadow: 0 4px 12px rgba(99, 102, 241, .3);
        }

        .btn-primary:hover {
            transform: translateY(-1px);
            box-shadow: 0 6px 18px rgba(99, 102, 241, .4);
        }

        .btn-ghost {
            background: white;
            color: #6b7280;
            border: 1.5px solid #e5e7eb;
        }

        .btn-ghost:hover {
            background: #f9fafb;
        }

        .btn-emerald {
            background: linear-gradient(135deg, #10b981, #059669);
            color: white;
            box-shadow: 0 4px 12px rgba(16, 185, 129, .25);
        }

        .btn-emerald:hover {
            transform: translateY(-1px);
            box-shadow: 0 6px 18px rgba(16, 185, 129, .35);
        }

        /* ── Progress bar ── */
        .progress-panel {
            background: white;
            border-radius: 16px;
            border: 1px solid #e5e7eb;
            box-shadow: 0 2px 8px rgba(0, 0, 0, .05);
            padding: 16px 22px;
            margin-bottom: 20px;
        }

        .progress-top {
            display: flex;
            justify-content: space-between;
            margin-bottom: 8px;
            font-size: 0.78rem;
        }

        .progress-top span {
            font-weight: 600;
            color: #6b7280;
        }

        .progress-top strong {
            font-weight: 800;
            color: #6366f1;
        }

        .progress-wrap {
            height: 7px;
            background: #e0e7ff;
            border-radius: 99px;
            overflow: hidden;
        }

        .progress-bar {
            height: 100%;
            border-radius: 99px;
            background: linear-gradient(90deg, #6366f1, #3b82f6);
            transition: width .4s;
        }

        /* ── Action bar ── */
        .action-bar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 14px;
        }

        .action-bar-left {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .section-indicator {
            width: 4px;
            height: 22px;
            background: linear-gradient(180deg, #6366f1, #3b82f6);
            border-radius: 4px;
        }

        .section-title {
            font-size: 1rem;
            font-weight: 800;
            color: #1e1b4b;
            margin: 0;
        }

        .section-count {
            font-size: 0.72rem;
            color: #9ca3af;
            font-weight: 500;
        }

        /* ── Table ── */
        .tbl-wrap {
            background: white;
            border-radius: 16px;
            border: 1px solid #e5e7eb;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(0, 0, 0, .05);
        }

        .tbl-head-bar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 16px 22px 13px;
            border-bottom: 1px solid #f3f4f6;
        }

        .tbl-head-title {
            font-size: 0.9rem;
            font-weight: 700;
            color: #1e1b4b;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .tbl-note {
            font-size: 0.72rem;
            color: #9ca3af;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        thead tr {
            background: #f9fafb;
        }

        th {
            font-size: 0.65rem;
            font-weight: 700;
            letter-spacing: .08em;
            text-transform: uppercase;
            color: #9ca3af;
            padding: 10px 14px;
            text-align: left;
            border-bottom: 1px solid #f3f4f6;
            white-space: nowrap;
        }

        td {
            padding: 11px 14px;
            font-size: 0.82rem;
            color: #374151;
            border-bottom: 1px solid #f9fafb;
            vertical-align: middle;
        }

        tbody tr:last-child td {
            border-bottom: none;
        }

        tbody tr:hover td {
            background: #f9fafb;
        }

        .siswa-nama {
            font-weight: 700;
            color: #1e1b4b;
        }

        .siswa-nis {
            font-size: 0.7rem;
            color: #9ca3af;
            margin-top: 2px;
        }

        /* ── Badge ── */
        .badge {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 3px 10px;
            border-radius: 20px;
            font-size: 0.68rem;
            font-weight: 700;
        }

        .badge-naik {
            background: #d1fae5;
            color: #065f46;
        }

        .badge-tinggal {
            background: #fee2e2;
            color: #991b1b;
        }

        .badge-pending {
            background: #fef9c3;
            color: #92400e;
        }

        .badge-lengkap {
            background: #dbeafe;
            color: #1e40af;
        }

        .badge-partial {
            background: #fff7ed;
            color: #9a3412;
        }

        .badge-empty {
            background: #f3f4f6;
            color: #9ca3af;
            border: 1px solid #e5e7eb;
        }

        .nilai-chip {
            font-size: 1rem;
            font-weight: 800;
            text-align: center;
        }

        .chip-good {
            color: #0d9488;
        }

        .chip-mid {
            color: #d97706;
        }

        .chip-bad {
            color: #dc2626;
        }

        .chip-na {
            color: #9ca3af;
            font-size: .75rem;
            font-weight: 500;
        }

        /* Alpha warning */
        .alpha-warn {
            display: inline-flex;
            align-items: center;
            gap: 4px;
        }

        .alpha-warn .dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: #f43f5e;
            display: inline-block;
            animation: pulse 1.5s infinite;
        }

        @keyframes pulse {

            0%,
            100% {
                opacity: 1
            }

            50% {
                opacity: .4
            }
        }

        /* ── Aksi buttons ── */
        .btn-isi {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 5px 12px;
            border-radius: 8px;
            font-size: .73rem;
            font-weight: 700;
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: linear-gradient(135deg, #6366f1, #3b82f6);
            color: white;
            text-decoration: none;
            box-shadow: 0 2px 8px rgba(99, 102, 241, .25);
            transition: all .2s;
        }

        .btn-isi:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 14px rgba(99, 102, 241, .4);
        }

        .btn-isi svg {
            width: 11px;
            height: 11px;
            stroke: currentColor;
            fill: none;
            stroke-width: 2.5;
        }

        .btn-cetak-sm {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 5px 10px;
            border-radius: 8px;
            font-size: .73rem;
            font-weight: 700;
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: white;
            color: #6b7280;
            text-decoration: none;
            border: 1.5px solid #e5e7eb;
            transition: all .2s;
        }

        .btn-cetak-sm:hover {
            background: #f9fafb;
        }

        .btn-cetak-sm svg {
            width: 11px;
            height: 11px;
            stroke: currentColor;
            fill: none;
            stroke-width: 2;
        }

        /* ── No kelas state ── */
        .no-kelas-state {
            background: white;
            border: 1px solid #e5e7eb;
            border-radius: 16px;
            padding: 72px 24px;
            text-align: center;
            box-shadow: 0 2px 8px rgba(0, 0, 0, .05);
        }

        .no-kelas-state svg {
            display: block;
            margin: 0 auto 16px;
            color: #c7d2fe;
            opacity: .7;
        }

        .no-kelas-title {
            font-size: 1.15rem;
            font-weight: 800;
            color: #1e1b4b;
            margin-bottom: 8px;
        }

        .no-kelas-sub {
            font-size: .82rem;
            color: #9ca3af;
            max-width: 340px;
            margin: 0 auto;
        }

        /* ── Table footer ── */
        .tbl-footer {
            padding: 10px 20px;
            border-top: 1px solid #f3f4f6;
            background: #f9fafb;
            font-size: .72rem;
            color: #9ca3af;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 8px;
        }

        .tbl-footer strong {
            color: #374151;
        }
    </style>

    <div class="rwk-wrap">

        
        <div class="rwk-header">
            <div class="rwk-header-left">
                <p>Sistem Informasi Akademik</p>
                <h1>Raport Wali Kelas</h1>
                <div class="underline-bar"></div>
            </div>
        </div>

        
        <?php if(session('success')): ?>
            <div class="alert-success">
                <svg style="width:16px;height:16px;stroke:currentColor;fill:none;stroke-width:2;flex-shrink:0;"
                    viewBox="0 0 24 24">
                    <path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <?php echo e(session('success')); ?>

            </div>
        <?php endif; ?>

        
        <div class="panel">
            <div class="panel-head">
                <div class="panel-title">
                    <div class="panel-title-dot"></div>
                    Filter Kelas &amp; Periode
                </div>
            </div>
            <form method="GET" action="<?php echo e(route('raport-wali-kelas.index')); ?>">
                <div class="filter-bar">

                    
                    <?php if (! ($isWaliMurid ?? false)): ?>
                        <div class="fb-group" style="flex:2;min-width:200px;">
                            <label class="filter-label">Kelas</label>

                            <?php if($kelasSaya): ?>
                                <span
                                    style="padding:8px 12px;background:#eef2ff;border-radius:10px;font-size:.8rem;font-weight:700;color:#4338ca;">
                                    <?php echo e($kelasSaya->nama_kelas); ?>

                                </span>
                                <input type="hidden" name="kelas_id" value="<?php echo e($kelasSaya->id); ?>">
                            <?php elseif($kelasList->count() > 0): ?>
                                <select name="kelas_id" class="filter-sel">
                                    <option value="">— Pilih Kelas —</option>
                                    <?php $__currentLoopData = $kelasList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($k->id); ?>"
                                            <?php echo e(request('kelas_id') == $k->id ? 'selected' : ''); ?>>
                                            <?php echo e($k->nama_kelas); ?>

                                        </option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>
                            <?php endif; ?>
                        </div>
                    <?php else: ?>
                        <?php if($kelasAnak ?? null): ?>
                            <div class="fb-group" style="flex:2;min-width:200px;">
                                <label class="filter-label">Kelas</label>
                                <span
                                    style="padding:8px 12px;background:#eef2ff;border-radius:10px;font-size:.8rem;font-weight:700;color:#4338ca;">
                                    <?php echo e($kelasAnak->nama_kelas); ?>

                                </span>
                                <input type="hidden" name="kelas_id" value="<?php echo e($kelasAnak->id); ?>">
                            </div>
                        <?php endif; ?>
                    <?php endif; ?>

                    <div class="fb-group">
                        <label class="filter-label">Semester</label>
                        <select name="semester" class="filter-sel">
                            <option value="ganjil" <?php echo e(request('semester', 'ganjil') === 'ganjil' ? 'selected' : ''); ?>>Ganjil
                            </option>
                            <option value="genap" <?php echo e(request('semester') === 'genap' ? 'selected' : ''); ?>>Genap</option>
                        </select>
                    </div>

                    <div class="fb-group">
                        <label class="filter-label">Tahun Ajaran</label>
                        <select name="tahun_ajaran" class="filter-sel">
                            <?php $__currentLoopData = range(date('Y') - 2, date('Y') + 1); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $y): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($y); ?>"
                                    <?php echo e(request('tahun_ajaran', date('Y')) == $y ? 'selected' : ''); ?>>
                                    <?php echo e($y); ?>/<?php echo e($y + 1); ?>

                                </option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>

                    <button type="submit" class="btn btn-primary">
                        <svg viewBox="0 0 24 24">
                            <circle cx="11" cy="11" r="8" />
                            <path d="M21 21l-4.35-4.35" />
                        </svg>
                        <?php echo e($isWaliMurid ?? false ? 'Lihat Raport' : 'Tampilkan'); ?>

                    </button>

                </div>
            </form>
        </div>
        <?php if($isWaliMurid ?? false): ?>
            <div style="padding:0 22px 16px;">
                <div
                    style="background:#eef2ff;border-radius:10px;padding:10px 14px;font-size:.78rem;color:#4338ca;font-weight:600;display:flex;align-items:center;gap:8px;">
                    <svg style="width:14px;height:14px;stroke:currentColor;fill:none;stroke-width:2;flex-shrink:0;"
                        viewBox="0 0 24 24">
                        <circle cx="12" cy="12" r="10" />
                        <path d="M12 8v4M12 16h.01" />
                    </svg>
                    Pilih semester dan tahun ajaran untuk melihat raport anak Anda.
                </div>
            </div>
        <?php endif; ?>
        <?php if(!$kelasDipilih): ?>
            
            <div class="no-kelas-state">
                <svg width="52" height="52" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                    stroke-width="1.3">
                    <rect x="3" y="4" width="18" height="18" rx="2" />
                    <path d="M16 2v4M8 2v4M3 10h18" />
                </svg>
                <div class="no-kelas-title">Pilih Kelas &amp; Periode</div>
                <p class="no-kelas-sub">Gunakan filter di atas untuk memilih kelas, semester, dan tahun ajaran yang ingin
                    dilihat.</p>
            </div>
        <?php else: ?>
            
            <?php if(!empty($statKelas)): ?>
                <?php
                    $rata = $statKelas['rata_kelas'];
                    $rataClass = $rata >= 75 ? 'teal' : ($rata >= 60 ? 'amber' : 'red');
                ?>
                <div class="stat-grid">
                    <div class="stat-card indigo">
                        <div class="stat-icon">
                            <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-width="2"
                                    d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2M9 7a4 4 0 100 8 4 4 0 000-8zM23 21v-2a4 4 0 00-3-3.87M16 3.13a4 4 0 010 7.75" />
                            </svg>
                        </div>
                        <div class="stat-label">Total Siswa</div>
                        <div class="stat-value"><?php echo e($statKelas['total_siswa']); ?></div>
                        <div class="stat-sub">Terdaftar di kelas</div>
                    </div>
                    <div class="stat-card blue">
                        <div class="stat-icon">
                            <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-width="2"
                                    d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                            </svg>
                        </div>
                        <div class="stat-label">Mata Pelajaran</div>
                        <div class="stat-value"><?php echo e($statKelas['total_mapel']); ?></div>
                        <div class="stat-sub">Mapel aktif</div>
                    </div>
                    <div class="stat-card emerald">
                        <div class="stat-icon">
                            <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-width="2"
                                    d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                            </svg>
                        </div>
                        <div class="stat-label">Rata-rata Kelas</div>
                        <div class="stat-value <?php echo e($rataClass); ?>"><?php echo e($rata !== null ? number_format($rata, 1) : '—'); ?>

                        </div>
                        <div class="stat-sub">Nilai keseluruhan</div>
                    </div>
                    <div class="stat-card" style="--accent:#10b981;">
                        <div class="stat-icon" style="background:#ecfdf5;color:#10b981;">
                            <svg width="20" height="20" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <div class="stat-label"
                            style="background:linear-gradient(90deg,#10b981,#34d399);height:4px;position:absolute;top:0;left:0;right:0;border-radius:0;">
                        </div>
                        <div class="stat-label">Naik Kelas</div>
                        <div class="stat-value green"><?php echo e($statKelas['naik_kelas']); ?></div>
                        <div class="stat-sub">Siswa naik kelas</div>
                    </div>
                    <div class="stat-card rose">
                        <div class="stat-icon" style="background:#fff1f2;color:#f43f5e;">
                            <svg width="20" height="20" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-width="2"
                                    d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <div class="stat-label">Tinggal Kelas</div>
                        <div class="stat-value red"><?php echo e($statKelas['tinggal_kelas']); ?></div>
                        <div class="stat-sub">Siswa tinggal kelas</div>
                    </div>
                    <div class="stat-card amber">
                        <div class="stat-icon" style="background:#fffbeb;color:#f59e0b;">
                            <svg width="20" height="20" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-width="2"
                                    d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                            </svg>
                        </div>
                        <div class="stat-label">Nilai Lengkap</div>
                        <div class="stat-value amber"><?php echo e($statKelas['sudah_lengkap']); ?></div>
                        <div class="stat-sub">Sudah terisi semua</div>
                    </div>
                </div>

                
                <?php
                    $pct =
                        $statKelas['total_siswa'] > 0
                            ? round(($statKelas['sudah_lengkap'] / $statKelas['total_siswa']) * 100)
                            : 0;
                ?>
                <div class="progress-panel">
                    <div class="progress-top">
                        <span>Kelengkapan Nilai</span>
                        <strong><?php echo e($statKelas['sudah_lengkap']); ?>/<?php echo e($statKelas['total_siswa']); ?> siswa —
                            <?php echo e($pct); ?>%</strong>
                    </div>
                    <div class="progress-wrap">
                        <div class="progress-bar" style="width:<?php echo e($pct); ?>%;"></div>
                    </div>
                </div>
            <?php endif; ?>

            
            <div class="action-bar">
                <div class="action-bar-left">
                    <div class="section-indicator"></div>
                    <h2 class="section-title"><?php echo e($kelasDipilih->nama_kelas); ?></h2>
                    <span class="section-count">
                        Sem. <?php echo e(ucfirst(request('semester', 'ganjil'))); ?> ·
                        TA <?php echo e(request('tahun_ajaran', date('Y'))); ?>/<?php echo e(request('tahun_ajaran', date('Y')) + 1); ?>

                        <?php if($kelasDipilih->wali_kelas ?? false): ?>
                            · Wali: <?php echo e($kelasDipilih->wali_kelas); ?>

                        <?php endif; ?>
                    </span>
                </div>
                <?php if (\Illuminate\Support\Facades\Blade::check('hasanyrole', 'wali_kelas')): ?>
                    <a href="<?php echo e(route('raport-wali-kelas.cetak-semua')); ?>?kelas_id=<?php echo e(request('kelas_id')); ?>&semester=<?php echo e(request('semester', 'ganjil')); ?>&tahun_ajaran=<?php echo e(request('tahun_ajaran', date('Y'))); ?>"
                        target="_blank" class="btn btn-emerald">
                        <svg viewBox="0 0 24 24">
                            <polyline points="6 9 6 2 18 2 18 9" />
                            <path d="M6 18H4a2 2 0 01-2-2v-5a2 2 0 012-2h16a2 2 0 012 2v5a2 2 0 01-2 2h-2" />
                            <rect x="6" y="14" width="12" height="8" />
                        </svg>
                        Cetak Semua Rapor
                    </a>
                <?php endif; ?>
            </div>

            
            <div class="tbl-wrap">
                <div class="tbl-head-bar">
                    <div class="tbl-head-title">
                        <div class="panel-title-dot"></div>
                        Daftar Siswa
                    </div>
                    <?php if (\Illuminate\Support\Facades\Blade::check('hasanyrole', 'wali_kelas')): ?>
                        <span class="tbl-note">Klik nama siswa untuk mengisi catatan wali kelas</span>
                    <?php endif; ?>
                </div>

                <?php if($siswaRingkasan->isEmpty()): ?>
                    <div style="text-align:center;padding:64px 24px;color:#9ca3af;">
                        <svg width="48" height="48" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                            stroke-width="1.2" style="display:block;margin:0 auto 12px;opacity:.4;">
                            <path
                                d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2M9 7a4 4 0 100 8 4 4 0 000-8zM23 21v-2a4 4 0 00-3-3.87M16 3.13a4 4 0 010 7.75" />
                        </svg>
                        <p style="font-size:.85rem;">Tidak ada siswa di kelas ini</p>
                    </div>
                <?php else: ?>
                    <div style="overflow-x:auto;">
                        <table>
                            <thead>
                                <tr>
                                    <th style="width:32px;">#</th>
                                    <th>Nama Siswa</th>
                                    <th style="text-align:center;">Rata-rata</th>
                                    <th style="text-align:center;">Predikat</th>
                                    <th style="text-align:center;">Mapel Isi</th>
                                    <th style="text-align:center;">Hadir</th>
                                    <th style="text-align:center;">Alpha</th>
                                    <th style="text-align:center;">Status Naik</th>
                                    <th style="text-align:center;">Catatan</th>
                                    <?php if (\Illuminate\Support\Facades\Blade::check('hasanyrole', 'admin|kepala_sekolah|wali_kelas|wali_murid')): ?>
                                        <th style="text-align:center;">Aksi</th>
                                    <?php endif; ?>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $__currentLoopData = $siswaRingkasan; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $r): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <?php
                                        $siswa = $r['siswa'];
                                        $rata = $r['rata_rata'];
                                        $predVal = $r['predikat'] ?? '—';
                                        $mapelOk = $r['mapel_isi'] === $r['mapel_total'] && $r['mapel_total'] > 0;
                                        $nilaiClass =
                                            $rata === null
                                                ? 'chip-na'
                                                : ($rata >= 75
                                                    ? 'chip-good'
                                                    : ($rata >= 60
                                                        ? 'chip-mid'
                                                        : 'chip-bad'));
                                        $mapelBadge =
                                            $r['mapel_total'] === 0
                                                ? 'badge-empty'
                                                : ($mapelOk
                                                    ? 'badge-lengkap'
                                                    : 'badge-partial');
                                        $mapelLabel =
                                            $r['mapel_total'] === 0
                                                ? 'Belum ada'
                                                : ($mapelOk
                                                    ? 'Lengkap'
                                                    : "{$r['mapel_isi']}/{$r['mapel_total']}");
                                        $statusBadge = match ($r['status'] ?? 'pending') {
                                            'naik' => 'badge-naik',
                                            'tinggal' => 'badge-tinggal',
                                            default => 'badge-pending',
                                        };
                                        $statusLabel = match ($r['status'] ?? null) {
                                            'naik' => '✅ Naik',
                                            'tinggal' => '❌ Tinggal',
                                            default => '⏳ Pending',
                                        };
                                        $showUrl =
                                            route('raport-wali-kelas.show', $siswa->id) .
                                            '?semester=' .
                                            request('semester', 'ganjil') .
                                            '&tahun_ajaran=' .
                                            request('tahun_ajaran', date('Y'));
                                        $cetakUrl =
                                            route('raport-wali-kelas.cetak', $siswa->id) .
                                            '?semester=' .
                                            request('semester', 'ganjil') .
                                            '&tahun_ajaran=' .
                                            request('tahun_ajaran', date('Y'));

                                        $predStyle = match ($predVal) {
                                            'A' => 'background:#ccfbf1;color:#0f766e;',
                                            'A-' => 'background:#d1fae5;color:#065f46;',
                                            'B+' => 'background:#dbeafe;color:#1e40af;',
                                            'B' => 'background:#eff6ff;color:#1d4ed8;',
                                            'B-' => 'background:#ede9fe;color:#6d28d9;',
                                            'C+', 'C', 'C-' => 'background:#fef9c3;color:#854d0e;',
                                            'D' => 'background:#fee2e2;color:#991b1b;',
                                            default => 'background:#f3f4f6;color:#9ca3af;',
                                        };
                                    ?>
                                    <tr>
                                        <td style="color:#9ca3af;font-weight:700;font-size:.75rem;"><?php echo e($i + 1); ?>

                                        </td>
                                        <td>
                                            <?php if (\Illuminate\Support\Facades\Blade::check('hasanyrole', 'wali_kelas')): ?>
                                                <a href="<?php echo e($showUrl); ?>" style="text-decoration:none;">
                                                <?php endif; ?>
                                                <div class="siswa-nama"><?php echo e($siswa->nama_lengkap); ?></div>
                                                <div class="siswa-niss">NIS: <?php echo e($siswa->niss ?? '—'); ?></div>
                                            </a>
                                        </td>
                                        <td style="text-align:center;">
                                            <div class="nilai-chip <?php echo e($nilaiClass); ?>">
                                                <?php echo e($rata !== null ? number_format($rata, 1) : '—'); ?></div>
                                        </td>
                                        <td style="text-align:center;">
                                            <?php if($rata !== null): ?>
                                                <span
                                                    style="display:inline-block;padding:2px 9px;border-radius:6px;font-size:.7rem;font-weight:800;<?php echo e($predStyle); ?>"><?php echo e($predVal); ?></span>
                                            <?php else: ?>
                                                <span style="color:#9ca3af;font-size:.75rem;">—</span>
                                            <?php endif; ?>
                                        </td>
                                        <td style="text-align:center;"><span
                                                class="badge <?php echo e($mapelBadge); ?>"><?php echo e($mapelLabel); ?></span></td>
                                        <td style="text-align:center;font-weight:700;color:#059669;">
                                            <?php echo e($r['total_hadir']); ?></td>
                                        <td style="text-align:center;">
                                            <?php if($r['total_alpha'] > 3): ?>
                                                <span class="alpha-warn"><span class="dot"></span><span
                                                        style="font-weight:800;color:#f43f5e;"><?php echo e($r['total_alpha']); ?></span></span>
                                            <?php else: ?>
                                                <span
                                                    style="font-weight:600;color:<?php echo e($r['total_alpha'] > 0 ? '#d97706' : '#9ca3af'); ?>"><?php echo e($r['total_alpha']); ?></span>
                                            <?php endif; ?>
                                        </td>
                                        <td style="text-align:center;"><span
                                                class="badge <?php echo e($statusBadge); ?>"><?php echo e($statusLabel); ?></span></td>
                                        <td style="text-align:center;">
                                            <?php if($r['ada_catatan']): ?>
                                                <span class="badge badge-lengkap">
                                                    <svg style="width:10px;height:10px;stroke:currentColor;fill:none;stroke-width:2;"
                                                        viewBox="0 0 24 24">
                                                        <path d="M9 12l2 2 4-4" />
                                                        <circle cx="12" cy="12" r="10" />
                                                    </svg>
                                                    Ada
                                                </span>
                                            <?php else: ?>
                                                <span class="badge badge-empty">Belum</span>
                                            <?php endif; ?>
                                        </td>
                                        <td style="text-align:center;">
                                            <div style="display:flex;gap:6px;justify-content:center;">
                                                <?php if (\Illuminate\Support\Facades\Blade::check('hasanyrole', 'wali_kelas')): ?>
                                                    <a href="<?php echo e($showUrl); ?>" class="btn-isi">
                                                        <svg viewBox="0 0 24 24">
                                                            <path
                                                                d="M12 20h9M16.5 3.5a2.121 2.121 0 013 3L7 19l-4 1 1-4L16.5 3.5z" />
                                                        </svg>
                                                        Isi
                                                    </a>
                                                <?php endif; ?>
                                                <a href="<?php echo e($cetakUrl); ?>" target="_blank" class="btn-cetak-sm">
                                                    <svg viewBox="0 0 24 24">
                                                        <polyline points="6 9 6 2 18 2 18 9" />
                                                        <path
                                                            d="M6 18H4a2 2 0 01-2-2v-5a2 2 0 012-2h16a2 2 0 012 2v5a2 2 0 01-2 2h-2" />
                                                        <rect x="6" y="14" width="12" height="8" />
                                                    </svg>
                                                    Cetak
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </tbody>
                        </table>
                    </div>

                    <div class="tbl-footer">
                        <span>Total <strong><?php echo e($siswaRingkasan->count()); ?></strong> siswa terdaftar</span>
                        <span>
                            Nilai tertinggi: <strong
                                style="color:#0d9488;"><?php echo e($statKelas['nilai_max'] !== null ? number_format($statKelas['nilai_max'], 1) : '—'); ?></strong>
                            &nbsp;·&nbsp;
                            Nilai terendah: <strong
                                style="color:#dc2626;"><?php echo e($statKelas['nilai_min'] !== null ? number_format($statKelas['nilai_min'], 1) : '—'); ?></strong>
                        </span>
                    </div>
                <?php endif; ?>
            </div>

        <?php endif; ?>

    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\siakad\resources\views/raportwalikelas.blade.php ENDPATH**/ ?>