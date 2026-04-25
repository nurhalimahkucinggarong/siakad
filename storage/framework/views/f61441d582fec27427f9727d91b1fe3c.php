

<?php $__env->startSection('title', 'Rekapitulasi'); ?>

<?php $__env->startSection('content'); ?>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=JetBrains+Mono:wght@400;500;600&display=swap');

        .rekap-wrap {
            font-family: 'Plus Jakarta Sans', sans-serif;
            min-height: 100vh;
            background: #f0f4ff;
            padding: 28px 24px 48px;
        }

        .rekap-toolbar {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
            margin-bottom: 24px;
        }

        .search-wrap {
            flex: 1;
            min-width: 200px;
            position: relative;
        }

        .search-wrap svg {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            width: 16px;
            height: 16px;
            color: #9ca3af;
            pointer-events: none;
        }

        .search-input {
            font-family: inherit;
            width: 100%;
            padding: 9px 14px 9px 38px;
            border: 1.5px solid #e5e7eb;
            border-radius: 10px;
            font-size: .82rem;
            color: #111827;
            background: white;
            outline: none;
            transition: border-color .15s, box-shadow .15s;
        }

        .search-input:focus {
            border-color: #6366f1;
            box-shadow: 0 0 0 3px rgba(99, 102, 241, .1);
        }

        .filter-select {
            font-family: inherit;
            padding: 9px 32px 9px 14px;
            border: 1.5px solid #e5e7eb;
            border-radius: 10px;
            font-size: .82rem;
            font-weight: 600;
            color: #374151;
            background: white url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24' fill='none' stroke='%239ca3af' stroke-width='2.5'%3E%3Cpath d='M6 9l6 6 6-6'/%3E%3C/svg%3E") no-repeat right 10px center;
            appearance: none;
            -webkit-appearance: none;
            cursor: pointer;
            outline: none;
            transition: border-color .15s, box-shadow .15s;
        }

        .filter-select:focus {
            border-color: #6366f1;
            box-shadow: 0 0 0 3px rgba(99, 102, 241, .1);
        }

        .filter-btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: #6366f1;
            color: white;
            font-family: inherit;
            font-size: .82rem;
            font-weight: 700;
            padding: 9px 18px;
            border-radius: 10px;
            border: none;
            cursor: pointer;
            transition: background .2s, transform .15s;
            text-decoration: none;
        }

        .filter-btn:hover {
            background: #4f46e5;
            transform: translateY(-1px);
        }

        .rekap-grid-3 {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 18px;
            margin-bottom: 18px;
        }

        /* Grid Row 1 khusus wali_kelas: 2 card melebar */
        .rekap-grid-2col {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 18px;
            margin-bottom: 18px;
        }

        .rekap-grid-2 {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 18px;
            margin-bottom: 18px;
        }

        @media(max-width:900px) {

            .rekap-grid-3,
            .rekap-grid-2col,
            .rekap-grid-2 {
                grid-template-columns: 1fr;
            }
        }

        .rekap-card {
            background: white;
            border-radius: 20px;
            border: 1px solid #e5e7eb;
            box-shadow: 0 2px 8px rgba(0, 0, 0, .05);
            padding: 26px;
            position: relative;
            overflow: hidden;
            transition: transform .2s, box-shadow .2s;
            text-decoration: none;
            display: block;
        }

        .rekap-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 32px rgba(0, 0, 0, .10);
        }

        .rekap-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
        }

        .rekap-card.indigo::before {
            background: linear-gradient(90deg, #6366f1, #818cf8);
        }

        .rekap-card.blue::before {
            background: linear-gradient(90deg, #3b82f6, #60a5fa);
        }

        .rekap-card.amber::before {
            background: linear-gradient(90deg, #f59e0b, #fbbf24);
        }

        .rekap-card.rose::before {
            background: linear-gradient(90deg, #f43f5e, #fb7185);
        }

        .rekap-card.sky::before {
            background: linear-gradient(90deg, #0ea5e9, #38bdf8);
        }

        .rekap-card.violet::before {
            background: linear-gradient(90deg, #7c3aed, #a78bfa);
        }

        .rekap-card-icon {
            width: 48px;
            height: 48px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 16px;
        }

        .rekap-card.indigo .rekap-card-icon {
            background: #eef2ff;
            color: #6366f1;
        }

        .rekap-card.blue .rekap-card-icon {
            background: #eff6ff;
            color: #3b82f6;
        }

        .rekap-card.amber .rekap-card-icon {
            background: #fffbeb;
            color: #f59e0b;
        }

        .rekap-card.rose .rekap-card-icon {
            background: #fff1f2;
            color: #f43f5e;
        }

        .rekap-card.sky .rekap-card-icon {
            background: #e0f2fe;
            color: #0ea5e9;
        }

        .rekap-card.violet .rekap-card-icon {
            background: #ede9fe;
            color: #7c3aed;
        }

        .rekap-card-badge {
            position: absolute;
            top: 20px;
            right: 20px;
            display: inline-flex;
            align-items: center;
            gap: 4px;
            font-size: .7rem;
            font-weight: 700;
            padding: 4px 10px;
            border-radius: 20px;
        }

        .rekap-card.indigo .rekap-card-badge {
            background: #eef2ff;
            color: #6366f1;
        }

        .rekap-card.blue .rekap-card-badge {
            background: #eff6ff;
            color: #3b82f6;
        }

        .rekap-card.sky .rekap-card-badge {
            background: #e0f2fe;
            color: #0ea5e9;
        }

        .rekap-card.violet .rekap-card-badge {
            background: #ede9fe;
            color: #7c3aed;
        }

        .rekap-card-label {
            font-size: .7rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .08em;
            color: #9ca3af;
            margin-bottom: 5px;
        }

        .rekap-card-title {
            font-size: 1rem;
            font-weight: 800;
            color: #1e1b4b;
            margin-bottom: 4px;
        }

        .rekap-card-value {
            font-size: 2.4rem;
            font-weight: 800;
            color: #111827;
            line-height: 1;
            margin-bottom: 5px;
        }

        .rekap-card-sub {
            font-size: .74rem;
            color: #9ca3af;
            font-weight: 500;
        }

        .prog-wrap {
            margin-top: 14px;
        }

        .prog-lbl {
            display: flex;
            justify-content: space-between;
            font-size: .74rem;
            font-weight: 600;
            color: #6b7280;
            margin-bottom: 5px;
        }

        .prog-bg {
            background: #f3f4f6;
            border-radius: 99px;
            height: 9px;
            overflow: hidden;
            margin-bottom: 8px;
        }

        .prog-fill {
            height: 9px;
            border-radius: 99px;
            transition: width .6s ease;
        }

        .mini-stats {
            display: flex;
            gap: 14px;
            margin-top: 16px;
            flex-wrap: wrap;
        }

        .mini-stat {
            display: flex;
            align-items: center;
            gap: 5px;
            font-size: .76rem;
            font-weight: 600;
            color: #6b7280;
        }

        .mini-dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            flex-shrink: 0;
        }

        .mini-val {
            font-weight: 800;
            color: #111827;
        }

        .section-head {
            display: flex;
            align-items: center;
            gap: 10px;
            margin: 28px 0 16px;
        }

        .section-bar {
            width: 4px;
            height: 20px;
            background: linear-gradient(180deg, #6366f1, #3b82f6);
            border-radius: 4px;
        }

        .section-title {
            font-size: .9rem;
            font-weight: 800;
            color: #1e1b4b;
            margin: 0;
        }

        .section-sub {
            font-size: .68rem;
            color: #9ca3af;
            font-weight: 500;
        }

        .rekap-table-wrap {
            background: white;
            border: 1px solid #e5e7eb;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(0, 0, 0, .04);
        }

        .rekap-table {
            width: 100%;
            border-collapse: collapse;
        }

        .rekap-table th {
            font-size: .65rem;
            font-weight: 700;
            letter-spacing: .06em;
            text-transform: uppercase;
            color: #9ca3af;
            padding: 11px 18px;
            text-align: left;
            background: #f9fafb;
            border-bottom: 1px solid #f1f5f9;
            white-space: nowrap;
        }

        .rekap-table td {
            padding: 13px 18px;
            font-size: .82rem;
            color: #374151;
            border-bottom: 1px solid #f9fafb;
            vertical-align: middle;
        }

        .rekap-table tbody tr:last-child td {
            border-bottom: none;
        }

        .rekap-table tbody tr:hover td {
            background: #f9fafb;
        }

        .kelas-badge {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: .72rem;
            font-weight: 700;
            background: #eef2ff;
            color: #4338ca;
        }

        .jp-bar-bg {
            background: #e0f2fe;
            border-radius: 4px;
            height: 6px;
            overflow: hidden;
            margin-top: 4px;
        }

        .jp-bar-fill {
            height: 6px;
            border-radius: 4px;
            background: linear-gradient(90deg, #0ea5e9, #38bdf8);
            transition: width .5s;
        }

        .readonly-banner {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 12px 16px;
            background: #eef2ff;
            border: 1px solid #c7d2fe;
            border-radius: 12px;
            margin-bottom: 20px;
            font-size: .82rem;
            font-weight: 600;
            color: #4338ca;
        }
    </style>

    <div class="rekap-wrap">

        
        <div style="margin-bottom:20px">
            <p
                style="font-size:.72rem;font-weight:700;letter-spacing:.12em;text-transform:uppercase;color:#6366f1;margin-bottom:4px">
                Sistem Informasi Akademik
            </p>
            <h1 style="font-size:1.9rem;font-weight:800;color:#1e1b4b;line-height:1.15">Rekapitulasi</h1>
            <div
                style="width:44px;height:4px;background:linear-gradient(90deg,#6366f1,#3b82f6);border-radius:4px;margin-top:8px">
            </div>
            <p style="font-size:.8rem;color:#6b7280;margin-top:6px">
                Tahun Ajaran <strong style="color:#1e1b4b"><?php echo e($tahun); ?>/<?php echo e($tahun + 1); ?></strong>
                &mdash; Semester <strong style="color:#1e1b4b"><?php echo e(ucfirst($semester)); ?></strong>
            </p>
        </div>

        
        <?php if(auth()->user()->hasRole('kepala_sekolah')): ?>
            <div class="readonly-banner">
                <svg style="width:16px;height:16px;stroke:currentColor;fill:none;stroke-width:2;flex-shrink:0"
                    viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                Anda masuk sebagai <strong>&nbsp;Kepala Sekolah&nbsp;</strong> — menampilkan seluruh data rekapitulasi
                sekolah.
            </div>
        <?php endif; ?>

        
        <form method="GET" action="<?php echo e(route('rekapitulasi.index')); ?>" class="rekap-toolbar">

            <select name="tahun" class="filter-select">
                <?php $currentYear = date('Y'); ?>
                <?php for($y = $currentYear; $y >= $currentYear - 5; $y--): ?>
                    <option value="<?php echo e($y); ?>" <?php echo e($tahun == $y ? 'selected' : ''); ?>>
                        <?php echo e($y); ?>/<?php echo e($y + 1); ?>

                    </option>
                <?php endfor; ?>
            </select>

            <select name="semester" class="filter-select">
                <option value="ganjil" <?php echo e($semester == 'ganjil' ? 'selected' : ''); ?>>Semester Ganjil</option>
                <option value="genap" <?php echo e($semester == 'genap' ? 'selected' : ''); ?>>Semester Genap</option>
            </select>

            <button type="submit" class="filter-btn">
                <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                    stroke-width="2.5">
                    <path
                        d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2a1 1 0 01-.293.707L13 13.414V19a1 1 0 01-.553.894l-4 2A1 1 0 017 21v-7.586L3.293 6.707A1 1 0 013 6V4z" />
                </svg>
                Terapkan
            </button>



        </form>

        

        
        <?php if (\Illuminate\Support\Facades\Blade::check('hasanyrole', 'admin|kepala_sekolah')): ?>
            <div class="rekap-grid-3">
                <a href="<?php echo e(route('siswa.index')); ?>" class="rekap-card indigo">
                    <div class="rekap-card-badge">→ Lihat Data</div>
                    <div class="rekap-card-icon">
                        <svg width="26" height="26" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                            stroke-width="2">
                            <path
                                d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                    </div>
                    <div class="rekap-card-label">Total Terdaftar</div>
                    <div class="rekap-card-title">Data Siswa</div>
                    <div class="rekap-card-value"><?php echo e($totalSiswa ?? 0); ?></div>
                    <div class="rekap-card-sub"><?php echo e($totalSiswaLaki ?? 0); ?> L &nbsp;·&nbsp; <?php echo e($totalSiswaPerempuan ?? 0); ?> P
                    </div>
                </a>
                <a href="<?php echo e(route('guru.index')); ?>" class="rekap-card blue">
                    <div class="rekap-card-badge">→ Lihat Data</div>
                    <div class="rekap-card-icon">
                        <svg width="26" height="26" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                            stroke-width="2">
                            <path d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                        </svg>
                    </div>
                    <div class="rekap-card-label">Total Terdaftar</div>
                    <div class="rekap-card-title">Data Guru</div>
                    <div class="rekap-card-value"><?php echo e($totalGuru ?? 0); ?></div>
                    <div class="rekap-card-sub">Tenaga pengajar aktif</div>
                </a>
                <a href="<?php echo e(route('pembelajaran.index')); ?>" class="rekap-card violet">
                    <div class="rekap-card-badge">→ Lihat Data</div>
                    <div class="rekap-card-icon">
                        <svg width="26" height="26" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                            stroke-width="2">
                            <path
                                d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13" />
                        </svg>
                    </div>
                    <div class="rekap-card-label">Semester <?php echo e(ucfirst($semester)); ?></div>
                    <div class="rekap-card-title">Pembelajaran</div>
                    <div class="rekap-card-value"><?php echo e($totalPembelajaran ?? 0); ?></div>
                    <div class="rekap-card-sub">Total data pembelajaran terdaftar</div>
                </a>
            </div>
        <?php endif; ?>

        
        <?php if (\Illuminate\Support\Facades\Blade::check('hasrole', 'wali_kelas')): ?>
            <div class="rekap-grid-2">
                <a href="<?php echo e(route('siswa.index')); ?>" class="rekap-card indigo">
                    <div class="rekap-card-badge">→ Lihat Data</div>
                    <div class="rekap-card-icon">
                        <svg width="26" height="26" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                            stroke-width="2">
                            <path
                                d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                    </div>
                    <div class="rekap-card-label">Total Terdaftar</div>
                    <div class="rekap-card-title">Data Siswa</div>
                    <div class="rekap-card-value"><?php echo e($totalSiswa ?? 0); ?></div>
                    <div class="rekap-card-sub"><?php echo e($totalSiswaLaki ?? 0); ?> L &nbsp;·&nbsp; <?php echo e($totalSiswaPerempuan ?? 0); ?> P
                    </div>
                    <?php
                        $totalS = ($totalSiswaLaki ?? 0) + ($totalSiswaPerempuan ?? 0);
                        $pctL = $totalS > 0 ? round((($totalSiswaLaki ?? 0) / $totalS) * 100) : 0;
                        $pctP = 100 - $pctL;
                    ?>
                    <div class="prog-wrap">
                        <div class="prog-lbl">
                            <span>Laki-laki</span>
                            <span style="color:#6366f1;font-weight:800"><?php echo e($pctL); ?>%</span>
                        </div>
                        <div class="prog-bg">
                            <div class="prog-fill"
                                style="width:<?php echo e($pctL); ?>%;background:linear-gradient(90deg,#6366f1,#818cf8)"></div>
                        </div>
                        <div class="prog-lbl">
                            <span>Perempuan</span>
                            <span style="color:#ec4899;font-weight:800"><?php echo e($pctP); ?>%</span>
                        </div>
                        <div class="prog-bg">
                            <div class="prog-fill"
                                style="width:<?php echo e($pctP); ?>%;background:linear-gradient(90deg,#ec4899,#f9a8d4)"></div>
                        </div>
                    </div>
                </a>
                <a href="<?php echo e(route('pembelajaran.index')); ?>" class="rekap-card violet">
                    <div class="rekap-card-badge">→ Lihat Data</div>
                    <div class="rekap-card-icon">
                        <svg width="26" height="26" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                            stroke-width="2">
                            <path
                                d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13" />
                        </svg>
                    </div>
                    <div class="rekap-card-label">Semester <?php echo e(ucfirst($semester)); ?></div>
                    <div class="rekap-card-title">Pembelajaran</div>
                    <div class="rekap-card-value"><?php echo e($totalPembelajaran ?? 0); ?></div>
                    <div class="rekap-card-sub">Total data pembelajaran terdaftar</div>
                    <div class="mini-stats" style="margin-top:20px">
                        <div class="mini-stat">
                            <div class="mini-dot" style="background:#7c3aed"></div>
                            Kelas <span class="mini-val" style="margin-left:4px"><?php echo e($kelasList->count()); ?></span>
                        </div>
                        <div class="mini-stat">
                            <div class="mini-dot" style="background:#0ea5e9"></div>
                            Slot Terisi <span class="mini-val" style="margin-left:4px"><?php echo e($totalSlotTerisi ?? 0); ?></span>
                        </div>
                        <div class="mini-stat">
                            <div class="mini-dot" style="background:#10b981"></div>
                            Jadwal <span class="mini-val" style="margin-left:4px"><?php echo e($pctJadwal ?? 0); ?>%</span>
                        </div>
                    </div>
                </a>
            </div>
        <?php endif; ?>

        
        <?php if (\Illuminate\Support\Facades\Blade::check('hasanyrole', 'admin|wali_kelas|kepala_sekolah')): ?>
            <div class="rekap-grid-2">

                <a href="<?php echo e(route('jadwal-kelas.index')); ?>" class="rekap-card sky">
                    <div class="rekap-card-badge">→ Lihat Jadwal</div>
                    <div class="rekap-card-icon">
                        <svg width="26" height="26" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                            stroke-width="2">
                            <rect x="3" y="4" width="18" height="18" rx="2" />
                            <line x1="16" y1="2" x2="16" y2="6" />
                            <line x1="8" y1="2" x2="8" y2="6" />
                            <line x1="3" y1="10" x2="21" y2="10" />
                        </svg>
                    </div>
                    <div class="rekap-card-label">Slot Jadwal</div>
                    <div class="rekap-card-title">Jadwal Kelas</div>
                    <div class="rekap-card-value"><?php echo e($totalSlotTerisi ?? 0); ?></div>
                    <div class="rekap-card-sub"><?php echo e($totalSlotMax ?? 0); ?> slot total &nbsp;·&nbsp; <?php echo e($pctJadwal ?? 0); ?>%
                        terisi</div>
                    <div class="prog-wrap">
                        <div class="prog-lbl">
                            <span>Tingkat Pengisian</span>
                            <span style="color:#0ea5e9;font-weight:800"><?php echo e($pctJadwal ?? 0); ?>%</span>
                        </div>
                        <div class="prog-bg">
                            <div class="prog-fill"
                                style="width:<?php echo e($pctJadwal ?? 0); ?>%;background:linear-gradient(90deg,#0ea5e9,#38bdf8)"></div>
                        </div>
                    </div>
                </a>

                
                <div class="rekap-card rose">
                    <div class="rekap-card-icon">
                        <svg width="26" height="26" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                            stroke-width="2">
                            <path
                                d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                    </div>
                    <div class="rekap-card-label">Semester Ini</div>
                    <div class="rekap-card-title">Rata-rata Nilai Raport</div>
                    <div class="rekap-card-value"><?php echo e($rataNilai ?? 0); ?></div>
                    <div class="prog-wrap">
                        <div class="prog-lbl">
                            <span>Rata-rata Kelas</span>
                            <span style="color:#f43f5e;font-weight:800"><?php echo e($rataNilai ?? 0); ?>/100</span>
                        </div>
                        <div class="prog-bg">
                            <div class="prog-fill"
                                style="width:<?php echo e($rataNilai ?? 0); ?>%;background:linear-gradient(90deg,#f43f5e,#fb7185)"></div>
                        </div>
                        <div class="prog-lbl">
                            <span>Di atas KKM</span>
                            <span style="color:#10b981;font-weight:800"><?php echo e($persenLulusKkm ?? 0); ?>%</span>
                        </div>
                        <div class="prog-bg">
                            <div class="prog-fill"
                                style="width:<?php echo e($persenLulusKkm ?? 0); ?>%;background:linear-gradient(90deg,#10b981,#34d399)">
                            </div>
                        </div>
                    </div>
                    <div class="mini-stats">
                        <div class="mini-stat">
                            <div class="mini-dot" style="background:#10b981"></div>Lulus KKM <span class="mini-val"
                                style="margin-left:4px"><?php echo e($lulusKkm ?? 0); ?></span>
                        </div>
                        <div class="mini-stat">
                            <div class="mini-dot" style="background:#ef4444"></div>Tidak Lulus <span class="mini-val"
                                style="margin-left:4px"><?php echo e($tidakLulusKkm ?? 0); ?></span>
                        </div>
                        <div class="mini-stat">
                            <div class="mini-dot" style="background:#6366f1"></div>Mapel <span class="mini-val"
                                style="margin-left:4px"><?php echo e($totalMapel ?? 0); ?></span>
                        </div>
                    </div>
                </div>

            </div>
        <?php endif; ?>

        
        <?php if (\Illuminate\Support\Facades\Blade::check('hasanyrole', 'admin|wali_kelas|kepala_sekolah')): ?>
            <div class="rekap-card amber" style="margin-bottom:18px">
                <div class="rekap-card-icon">
                    <svg width="26" height="26" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                        stroke-width="2">
                        <path
                            d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                    </svg>
                </div>
                <div class="rekap-card-label">Bulan Ini</div>
                <div class="rekap-card-title">Rata-rata Kehadiran</div>
                <div class="rekap-card-value"><?php echo e($rataKehadiran ?? 0); ?>%</div>
                <div class="prog-wrap">
                    <div class="prog-lbl">
                        <span>Siswa</span>
                        <span style="color:#f59e0b;font-weight:800"><?php echo e($kehadiranSiswa ?? 0); ?>%</span>
                    </div>
                    <div class="prog-bg">
                        <div class="prog-fill"
                            style="width:<?php echo e($kehadiranSiswa ?? 0); ?>%;background:linear-gradient(90deg,#f59e0b,#fbbf24)">
                        </div>
                    </div>
                    <div class="prog-lbl">
                        <span>Guru</span>
                        <span style="color:#d97706;font-weight:800"><?php echo e($kehadiranGuru ?? 0); ?>%</span>
                    </div>
                    <div class="prog-bg">
                        <div class="prog-fill"
                            style="width:<?php echo e($kehadiranGuru ?? 0); ?>%;background:linear-gradient(90deg,#d97706,#f59e0b)">
                        </div>
                    </div>
                </div>
                <div class="mini-stats">
                    <div class="mini-stat">
                        <div class="mini-dot" style="background:#10b981"></div>Hadir <span class="mini-val"
                            style="margin-left:4px"><?php echo e($totalHadir ?? 0); ?></span>
                    </div>
                    <div class="mini-stat">
                        <div class="mini-dot" style="background:#f59e0b"></div>Sakit <span class="mini-val"
                            style="margin-left:4px"><?php echo e($totalSakit ?? 0); ?></span>
                    </div>
                    <div class="mini-stat">
                        <div class="mini-dot" style="background:#6366f1"></div>Izin <span class="mini-val"
                            style="margin-left:4px"><?php echo e($totalIzin ?? 0); ?></span>
                    </div>
                    <div class="mini-stat">
                        <div class="mini-dot" style="background:#ef4444"></div>Alpha <span class="mini-val"
                            style="margin-left:4px"><?php echo e($totalAlpha ?? 0); ?></span>
                    </div>
                </div>
            </div>
        <?php endif; ?>

        
        <?php if (\Illuminate\Support\Facades\Blade::check('hasanyrole', 'admin|wali_kelas|kepala_sekolah')): ?>
            <div class="section-head">
                <div class="section-bar"></div>
                <h2 class="section-title">Rekap Detail per Kelas</h2>
                <span class="section-sub">Semester <?php echo e(ucfirst($semester)); ?> <?php echo e($tahun); ?>/<?php echo e($tahun + 1); ?></span>
            </div>

            <div class="rekap-table-wrap" id="rekapTableWrap">
                <table class="rekap-table" id="rekapTable">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Kelas</th>
                            <th>Jumlah Siswa</th>
                            <th>Mata Pelajaran</th>
                            <th style="min-width:180px">Jadwal Terisi</th>
                            <th>% Jadwal</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__empty_1 = true; $__currentLoopData = $rekapPerKelas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $r): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr>
                                <td style="font-weight:700;color:#9ca3af"><?php echo e($loop->iteration); ?></td>
                                <td>
                                    <span class="kelas-badge">
                                        <svg width="10" height="10" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24" stroke-width="2">
                                            <path d="M3 9l9-7 9 7v11a2 2 0 01-2 2H5a2 2 0 01-2-2z" />
                                        </svg>
                                        <?php echo e($r['kelas']->nama_kelas); ?>

                                    </span>
                                </td>
                                <td>
                                    <span style="font-weight:700;color:#1e1b4b"><?php echo e($r['siswa']); ?></span>
                                    <span style="font-size:.7rem;color:#9ca3af"> siswa</span>
                                </td>
                                <td>
                                    <span style="font-weight:700;color:#7c3aed"><?php echo e($r['mapel']); ?></span>
                                    <span style="font-size:.7rem;color:#9ca3af"> mapel</span>
                                </td>
                                <td>
                                    <div style="display:flex;align-items:center;gap:8px">
                                        <div style="flex:1">
                                            <div style="display:flex;justify-content:space-between;margin-bottom:3px">
                                                <span
                                                    style="font-size:.7rem;color:#6b7280"><?php echo e($r['slot_terisi']); ?>/<?php echo e($r['slot_max']); ?>

                                                    slot</span>
                                            </div>
                                            <div class="jp-bar-bg">
                                                <div class="jp-bar-fill" style="width:<?php echo e($r['pct']); ?>%"></div>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <?php
                                        $pctColor =
                                            $r['pct'] >= 80 ? '#10b981' : ($r['pct'] >= 50 ? '#f59e0b' : '#ef4444');
                                        $pctBg =
                                            $r['pct'] >= 80 ? '#ecfdf5' : ($r['pct'] >= 50 ? '#fffbeb' : '#fff1f2');
                                    ?>
                                    <span
                                        style="background:<?php echo e($pctBg); ?>;color:<?php echo e($pctColor); ?>;font-weight:800;font-size:.78rem;padding:3px 10px;border-radius:20px">
                                        <?php echo e($r['pct']); ?>%
                                    </span>
                                </td>
                                <td>
                                    <a href="<?php echo e(route('jadwal-kelas.index')); ?>#kelas-<?php echo e($r['kelas']->id); ?>"
                                        style="font-size:.75rem;font-weight:600;color:#6366f1;text-decoration:none;display:inline-flex;align-items:center;gap:3px">
                                        Jadwal →
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="7" style="text-align:center;padding:40px;color:#9ca3af">
                                    Belum ada data kelas untuk periode ini.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>

                <div
                    style="padding:12px 18px;background:#f8faff;border-top:1px solid #f1f5f9;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:8px">
                    <span style="font-size:.72rem;color:#9ca3af">
                        Total <strong style="color:#1e1b4b"><?php echo e($kelasList->count()); ?></strong> kelas &nbsp;·&nbsp;
                        <strong style="color:#7c3aed"><?php echo e($totalPembelajaran); ?></strong> pembelajaran &nbsp;·&nbsp;
                        <strong style="color:#0ea5e9"><?php echo e($totalSlotTerisi); ?>/<?php echo e($totalSlotMax); ?></strong> slot jadwal terisi
                    </span>
                    <a href="<?php echo e(route('jadwal-kelas.index')); ?>"
                        style="font-size:.75rem;font-weight:700;color:#6366f1;text-decoration:none;background:#eef2ff;padding:5px 12px;border-radius:8px">
                        Kelola Jadwal →
                    </a>
                </div>
            </div>
        <?php endif; ?>

        
        <?php if (\Illuminate\Support\Facades\Blade::check('hasanyrole', 'guru')): ?>
            <div
                style="background:white;border-radius:20px;border:1px solid #e5e7eb;padding:40px;text-align:center;box-shadow:0 2px 8px rgba(0,0,0,.05)">
                <div
                    style="width:56px;height:56px;border-radius:16px;background:#eef2ff;display:flex;align-items:center;justify-content:center;margin:0 auto 16px">
                    <svg width="28" height="28" fill="none" stroke="#6366f1" viewBox="0 0 24 24"
                        stroke-width="2">
                        <path
                            d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                    </svg>
                </div>
                <p style="font-size:1rem;font-weight:800;color:#1e1b4b;margin-bottom:6px">Rekapitulasi Pembelajaran</p>
                <p style="font-size:.82rem;color:#6b7280;margin-bottom:20px">
                    Semester <strong style="color:#1e1b4b"><?php echo e(ucfirst($semester)); ?></strong>
                    &mdash; Tahun Ajaran <strong style="color:#1e1b4b"><?php echo e($tahun); ?>/<?php echo e($tahun + 1); ?></strong>
                </p>
                <div style="display:flex;justify-content:center;gap:32px;flex-wrap:wrap">
                    <div style="text-align:center">
                        <div style="font-size:2rem;font-weight:800;color:#6366f1"><?php echo e($totalPembelajaran ?? 0); ?></div>
                        <div
                            style="font-size:.72rem;color:#9ca3af;font-weight:600;text-transform:uppercase;letter-spacing:.06em">
                            Pembelajaran</div>
                    </div>
                    <div style="text-align:center">
                        <div style="font-size:2rem;font-weight:800;color:#10b981"><?php echo e($kehadiranSiswa ?? 0); ?>%</div>
                        <div
                            style="font-size:.72rem;color:#9ca3af;font-weight:600;text-transform:uppercase;letter-spacing:.06em">
                            Kehadiran Siswa</div>
                    </div>
                    <div style="text-align:center">
                        <div style="font-size:2rem;font-weight:800;color:#f43f5e"><?php echo e($rataNilai ?? 0); ?></div>
                        <div
                            style="font-size:.72rem;color:#9ca3af;font-weight:600;text-transform:uppercase;letter-spacing:.06em">
                            Rata Nilai</div>
                    </div>
                </div>
                <div style="margin-top:24px">
                    <a href="<?php echo e(route('raport.guru.index')); ?>"
                        style="display:inline-flex;align-items:center;gap:6px;background:linear-gradient(135deg,#6366f1,#3b82f6);color:white;padding:9px 20px;border-radius:10px;font-size:.82rem;font-weight:700;text-decoration:none">
                        Lihat Nilai Saya →
                    </a>
                </div>
            </div>
        <?php endif; ?>

    </div>

    <script>
        const srEl = document.getElementById('searchRekap');
        if (srEl) {
            srEl.addEventListener('input', function() {
                const q = this.value.toLowerCase();
                document.querySelectorAll('#rekapTable tbody tr').forEach(tr => {
                    tr.style.display = tr.textContent.toLowerCase().includes(q) ? '' : 'none';
                });
            });
        }
    </script>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('Layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\siakad\resources\views/rekapitulasi.blade.php ENDPATH**/ ?>