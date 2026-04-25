

<?php $__env->startSection('title', 'Raport Guru'); ?>

<?php $__env->startSection('content'); ?>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');

        .rg-wrap {
            font-family: 'Plus Jakarta Sans', sans-serif;
            min-height: 100vh;
            background: #f0f4ff;
            padding: 28px 24px 48px;
        }

        /* ── Header ── */
        .rg-header {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 28px;
        }

        .rg-header-left p {
            font-size: 0.75rem;
            font-weight: 700;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            color: #6366f1;
            margin-bottom: 4px;
        }

        .rg-header-left h1 {
            font-size: 2rem;
            font-weight: 800;
            color: #1e1b4b;
            line-height: 1.15;
        }

        .rg-header-left .underline-bar {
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
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 18px;
            margin-bottom: 24px;
        }

        .stat-card {
            background: white;
            border-radius: 16px;
            padding: 22px 22px 18px;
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

        .stat-icon {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 14px;
        }

        .stat-card.indigo .stat-icon {
            background: #eef2ff;
            color: #6366f1;
        }

        .stat-card.blue .stat-icon {
            background: #eff6ff;
            color: #3b82f6;
        }

        .stat-card.emerald .stat-icon {
            background: #ecfdf5;
            color: #10b981;
        }

        .stat-label {
            font-size: 0.73rem;
            font-weight: 700;
            letter-spacing: 0.07em;
            text-transform: uppercase;
            color: #9ca3af;
            margin-bottom: 4px;
        }

        .stat-value {
            font-size: 2.1rem;
            font-weight: 800;
            color: #111827;
            line-height: 1;
        }

        .stat-sub {
            font-size: 0.75rem;
            color: #6b7280;
            margin-top: 6px;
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
            padding: 18px 22px 14px;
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
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
            padding: 16px 22px;
        }

        .filter-label {
            font-size: 0.72rem;
            font-weight: 700;
            color: #9ca3af;
            text-transform: uppercase;
            letter-spacing: .06em;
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

        /* ── Accordion ── */
        .acc-kelas {
            border: 1.5px solid #e0e7ff;
            border-radius: 16px;
            overflow: hidden;
            margin-bottom: 12px;
            background: white;
            box-shadow: 0 2px 8px rgba(99, 102, 241, .04);
        }

        .acc-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 14px 20px;
            cursor: pointer;
            transition: background .15s;
            user-select: none;
            background: white;
        }

        .acc-head:hover {
            background: #eef2ff;
        }

        .acc-head.open {
            background: linear-gradient(135deg, #1e1b4b, #312e81);
        }

        .acc-head.open .acc-kelas-name {
            color: white;
        }

        .acc-head.open .acc-kelas-sub {
            color: rgba(255, 255, 255, .5);
        }

        .acc-head.open .acc-kelas-badge {
            background: rgba(255, 255, 255, .15);
            color: white;
        }

        .acc-head.open .chevron {
            stroke: white;
            transform: rotate(180deg);
        }

        .acc-head.open .acc-icon {
            background: rgba(255, 255, 255, .12);
            color: white;
        }

        .acc-left {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .acc-icon {
            width: 40px;
            height: 40px;
            border-radius: 12px;
            background: #eef2ff;
            color: #6366f1;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .acc-icon svg {
            width: 18px;
            height: 18px;
            stroke: currentColor;
            fill: none;
            stroke-width: 2;
        }

        .acc-kelas-name {
            font-size: 0.95rem;
            font-weight: 800;
            color: #1e1b4b;
        }

        .acc-kelas-sub {
            font-size: 0.72rem;
            color: #9ca3af;
            margin-top: 2px;
        }

        .acc-right {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .acc-kelas-badge {
            font-size: 0.68rem;
            font-weight: 700;
            padding: 3px 10px;
            border-radius: 20px;
            background: #eef2ff;
            color: #6366f1;
        }

        .chevron {
            width: 16px;
            height: 16px;
            stroke: #9ca3af;
            fill: none;
            stroke-width: 2.5;
            transition: transform .2s, stroke .2s;
        }

        .acc-body {
            display: none;
            border-top: 1px solid #f3f4f6;
        }

        .acc-body.open {
            display: block;
        }

        /* ── Pembelajaran Row ── */
        .pem-row {
            display: flex;
            align-items: center;
            gap: 16px;
            padding: 14px 20px;
            border-bottom: 1px solid #f9fafb;
            transition: background .15s;
        }

        .pem-row:last-child {
            border-bottom: none;
        }

        .pem-row:hover {
            background: #f9fafb;
        }

        .mapel-icon {
            width: 40px;
            height: 40px;
            border-radius: 12px;
            flex-shrink: 0;
            background: linear-gradient(135deg, #6366f1, #3b82f6);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.75rem;
            font-weight: 800;
            color: white;
            box-shadow: 0 3px 8px rgba(99, 102, 241, .25);
        }

        .pem-info {
            flex: 1;
            min-width: 0;
        }

        .pem-mapel {
            font-size: 0.88rem;
            font-weight: 700;
            color: #1e1b4b;
        }

        .pem-guru {
            font-size: 0.72rem;
            color: #9ca3af;
            margin-top: 3px;
            display: flex;
            align-items: center;
            gap: 4px;
        }

        .pem-guru svg {
            width: 11px;
            height: 11px;
            stroke: currentColor;
            fill: none;
            stroke-width: 2;
            flex-shrink: 0;
        }

        .pem-meta {
            display: flex;
            gap: 6px;
            align-items: center;
            flex-wrap: wrap;
        }

        .badge {
            display: inline-flex;
            align-items: center;
            padding: 3px 10px;
            border-radius: 20px;
            font-size: 0.7rem;
            font-weight: 600;
        }

        .badge-sem-ganjil {
            background: #eff6ff;
            color: #1d4ed8;
        }

        .badge-sem-genap {
            background: #ecfdf5;
            color: #065f46;
        }

        .badge-siswa {
            background: #f3f4f6;
            color: #4b5563;
            border: 1px solid #e5e7eb;
        }

        .btn-input {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 7px 14px;
            border-radius: 8px;
            font-size: 0.75rem;
            font-weight: 700;
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: linear-gradient(135deg, #6366f1, #3b82f6);
            color: white;
            text-decoration: none;
            white-space: nowrap;
            box-shadow: 0 2px 8px rgba(99, 102, 241, .3);
            transition: all .2s;
            flex-shrink: 0;
        }

        .btn-input:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 14px rgba(99, 102, 241, .4);
        }

        .btn-input svg {
            width: 13px;
            height: 13px;
            stroke: currentColor;
            fill: none;
            stroke-width: 2;
        }

        /* ── Empty State ── */
        .empty-state {
            text-align: center;
            padding: 56px 20px;
            color: #9ca3af;
        }

        .empty-state svg {
            display: block;
            margin: 0 auto 12px;
            opacity: .4;
        }

        .empty-state p {
            font-size: 0.83rem;
        }

        .empty-state a {
            color: #6366f1;
            font-weight: 700;
            text-decoration: none;
        }

        .empty-state a:hover {
            text-decoration: underline;
        }
    </style>

    <div class="rg-wrap">

        
        <div class="rg-header">
            <div class="rg-header-left">
                <p>Sistem Informasi Akademik</p>
                <h1>Raport Guru</h1>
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

        
        <?php
            $totalKelasCount = $pembelajaranList->unique('kelas_id')->count();
            $totalMapelCount = $pembelajaranList->unique('mata_pelajaran_id')->count();
            $totalPemCount = $pembelajaranList->count();
        ?>
        <div class="stat-grid">
            <div class="stat-card indigo">
                <div class="stat-icon">
                    <svg width="22" height="22" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-width="2"
                            d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                    </svg>
                </div>
                <div class="stat-label">Total Kelas</div>
                <div class="stat-value"><?php echo e($totalKelasCount); ?></div>
                <div class="stat-sub">Kelas dengan pembelajaran</div>
            </div>
            <div class="stat-card blue">
                <div class="stat-icon">
                    <svg width="22" height="22" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-width="2"
                            d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                    </svg>
                </div>
                <div class="stat-label">Mata Pelajaran</div>
                <div class="stat-value"><?php echo e($totalMapelCount); ?></div>
                <div class="stat-sub">Mapel aktif</div>
            </div>
            <div class="stat-card emerald">
                <div class="stat-icon">
                    <svg width="22" height="22" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-width="2"
                            d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                    </svg>
                </div>
                <div class="stat-label">Total Pembelajaran</div>
                <div class="stat-value"><?php echo e($totalPemCount); ?></div>
                <div class="stat-sub">Data pembelajaran tercatat</div>
            </div>
        </div>

        
        <div class="panel">
            <div class="panel-head">
                <div class="panel-title">
                    <div class="panel-title-dot"></div>
                    Filter Pembelajaran
                </div>
            </div>
            <form method="GET" action="<?php echo e(route('raport.guru.index')); ?>">
                <div class="filter-bar">
                    <span class="filter-label">Filter:</span>
                    <?php if(count($kelasList) > 1): ?>
                        <select class="filter-sel" name="kelas_id">
                            <option value="">Semua Kelas</option>
                            <?php $__currentLoopData = $kelasList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($k->id); ?>" <?php echo e(request('kelas_id') == $k->id ? 'selected' : ''); ?>>
                                    <?php echo e($k->nama_kelas); ?>

                                </option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    <?php else: ?>
                        <span
                            style="padding:8px 12px;background:#eef2ff;border-radius:10px;font-size:.8rem;font-weight:700;color:#4338ca;">
                            <?php echo e($kelasList->first()->nama_kelas ?? ''); ?>

                        </span>
                        <input type="hidden" name="kelas_id" value="<?php echo e($kelasList->first()->id ?? ''); ?>">
                    <?php endif; ?>
                    </select>
                    <select class="filter-sel" name="semester">
                        <option value="">Semua Semester</option>
                        <option value="ganjil" <?php echo e(request('semester') == 'ganjil' ? 'selected' : ''); ?>>Ganjil</option>
                        <option value="genap" <?php echo e(request('semester') == 'genap' ? 'selected' : ''); ?>>Genap</option>
                    </select>
                    <button type="submit" class="btn btn-primary">
                        <svg viewBox="0 0 24 24">
                            <circle cx="11" cy="11" r="8" />
                            <path d="M21 21l-4.35-4.35" />
                        </svg>
                        Tampilkan
                    </button>
                    <?php if(request('kelas_id') || request('semester')): ?>
                        <a href="<?php echo e(route('raport.guru.index')); ?>" class="btn btn-ghost">
                            <svg viewBox="0 0 24 24">
                                <path d="M18 6L6 18M6 6l12 12" />
                            </svg>
                            Reset
                        </a>
                    <?php endif; ?>
                </div>
            </form>
        </div>

        
        <?php
            $grouped = $pembelajaranList->groupBy(fn($p) => $p->kelas->nama_kelas ?? 'Lainnya');
        ?>

        <?php if($grouped->isEmpty()): ?>
            <div class="panel">
                <div class="empty-state">
                    <svg width="48" height="48" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                        stroke-width="1.25">
                        <path
                            d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    <p>Belum ada data pembelajaran. Tambahkan di menu <a
                            href="<?php echo e(route('pembelajaran.index')); ?>">Pembelajaran</a>.</p>
                </div>
            </div>
        <?php else: ?>
            <div style="display:flex;align-items:center;gap:10px;margin-bottom:14px;">
                <div style="width:4px;height:22px;background:linear-gradient(180deg,#6366f1,#3b82f6);border-radius:4px;">
                </div>
                <h2 style="font-size:1rem;font-weight:800;color:#1e1b4b;margin:0;">Daftar Pembelajaran</h2>
                <span style="font-size:0.72rem;color:#9ca3af;font-weight:500;"><?php echo e($grouped->count()); ?> kelas
                    ditemukan</span>
            </div>

            <?php $__currentLoopData = $grouped; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $namaKelas => $items): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php $kelas = $items->first()->kelas; ?>
                <div class="acc-kelas">
                    <div class="acc-head <?php echo e($loop->first ? 'open' : ''); ?>" onclick="toggleAcc(this)">
                        <div class="acc-left">
                            <div class="acc-icon">
                                <svg viewBox="0 0 24 24">
                                    <path
                                        d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                                </svg>
                            </div>
                            <div>
                                <div class="acc-kelas-name"><?php echo e($namaKelas); ?></div>
                                <div class="acc-kelas-sub">
                                    <?php echo e($kelas->jurusan ?? ''); ?>

                                    <?php if($kelas->tahun_ajaran ?? false): ?>
                                        &middot; <?php echo e($kelas->tahun_ajaran); ?>

                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                        <div class="acc-right">
                            <span class="acc-kelas-badge"><?php echo e($items->count()); ?> Mata Pelajaran</span>
                            <svg class="chevron" viewBox="0 0 24 24"
                                style="<?php echo e($loop->first ? 'transform:rotate(180deg);stroke:white' : ''); ?>">
                                <polyline points="6 9 12 15 18 9" />
                            </svg>
                        </div>
                    </div>
                    <div class="acc-body <?php echo e($loop->first ? 'open' : ''); ?>">
                        <?php $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <?php
                                $namaMapel = $p->mataPelajaran->nama_mapel ?? '-';
                                $inisial = strtoupper(substr($namaMapel, 0, 2));
                                $jmlSiswa = \App\Models\Siswa::whereHas(
                                    'kelas',
                                    fn($q) => $q->where('kelas.id', $p->kelas_id),
                                )->count();
                            ?>
                            <div class="pem-row">
                                <div class="mapel-icon"><?php echo e($inisial); ?></div>
                                <div class="pem-info">
                                    <div class="pem-mapel"><?php echo e($namaMapel); ?></div>
                                    <div class="pem-guru">
                                        <svg viewBox="0 0 24 24">
                                            <path d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                        </svg>
                                        <?php echo e($p->guru->nama ?? 'Belum ada guru'); ?>

                                    </div>
                                </div>
                                <div class="pem-meta">
                                    <span
                                        class="badge <?php echo e($p->semester === 'genap' ? 'badge-sem-genap' : 'badge-sem-ganjil'); ?>">
                                        <?php echo e(ucfirst($p->semester)); ?>

                                    </span>
                                    <span class="badge badge-siswa"><?php echo e($jmlSiswa); ?> Siswa</span>
                                </div>
                                
                                <?php if(!auth()->user()->hasRole('wali_murid')): ?>
                                    <a href="<?php echo e(route('raport.guru.input', $p->id)); ?>" class="btn-input">
                                        <svg viewBox="0 0 24 24">
                                            <path d="M11 4H4a2 2 0 00-2 2v14a2 2 0 002 2h14a2 2 0 002-2v-7" />
                                            <path d="M18.5 2.5a2.121 2.121 0 013 3L12 15l-4 1 1-4 9.5-9.5z" />
                                        </svg>
                                        Input Nilai
                                    </a>
                                <?php else: ?>
                                    <a href="<?php echo e(route('raport.guru.input', $p->id)); ?>" class="btn-input"
                                        style="background: linear-gradient(135deg, #10b981, #34d399);">
                                        <svg viewBox="0 0 24 24"
                                            style="width:13px;height:13px;stroke:white;fill:none;stroke-width:2">
                                            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z" />
                                            <circle cx="12" cy="12" r="3" />
                                        </svg>
                                        Lihat Nilai
                                    </a>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        <?php endif; ?>

    </div>

    <script>
        function toggleAcc(head) {
            const body = head.nextElementSibling;
            const isOpen = head.classList.contains('open');
            const chevron = head.querySelector('.chevron');
            head.classList.toggle('open', !isOpen);
            body.classList.toggle('open', !isOpen);
            chevron.style.transform = !isOpen ? 'rotate(180deg)' : '';
            chevron.style.stroke = !isOpen ? 'white' : '#9ca3af';
        }
    </script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('Layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\siakad\resources\views/raportguru.blade.php ENDPATH**/ ?>