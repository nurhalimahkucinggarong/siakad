

<?php $__env->startSection('title', 'Pengaturan Jam Per Hari'); ?>

<?php $__env->startSection('content'); ?>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=JetBrains+Mono:wght@400;500;600&display=swap');

        *,
        *::before,
        *::after {
            box-sizing: border-box
        }

        .pj-page {
            font-family: 'Plus Jakarta Sans', sans-serif;
            min-height: 100vh;
            background: #f0f4ff;
            padding: 28px
        }

        .pj-eyebrow {
            font-size: .68rem;
            font-weight: 700;
            letter-spacing: .14em;
            text-transform: uppercase;
            color: #6366f1;
            margin-bottom: 6px
        }

        .pj-title {
            font-size: 2rem;
            font-weight: 800;
            color: #1e1b4b;
            line-height: 1.1;
            margin-bottom: 8px
        }

        .pj-bar {
            width: 44px;
            height: 4px;
            background: linear-gradient(90deg, #6366f1, #3b82f6);
            border-radius: 4px;
            margin-bottom: 6px
        }

        .pj-meta {
            font-size: .82rem;
            color: #6b7280
        }

        .alert {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            padding: 13px 16px;
            border-radius: 12px;
            margin-bottom: 16px;
            font-size: .82rem;
            animation: fadeUp .25s ease both
        }

        .alert svg {
            width: 16px;
            height: 16px;
            flex-shrink: 0;
            margin-top: 1px;
            stroke: currentColor;
            fill: none;
            stroke-width: 2
        }

        .alert-green {
            background: #ecfdf5;
            border: 1px solid #a7f3d0;
            color: #065f46
        }

        .alert-red {
            background: #fff1f2;
            border: 1px solid #fecaca;
            color: #991b1b
        }

        @keyframes fadeUp {
            from {
                opacity: 0;
                transform: translateY(6px)
            }

            to {
                opacity: 1;
                transform: translateY(0)
            }
        }

        .pj-card {
            background: #fff;
            border: 1.5px solid #e0e7ff;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(99, 102, 241, .07);
            margin-bottom: 24px
        }

        .pj-card-hd {
            background: linear-gradient(135deg, #1e1b4b, #312e81);
            padding: 16px 22px;
            display: flex;
            align-items: center;
            justify-content: space-between
        }

        .pj-card-title {
            font-size: .95rem;
            font-weight: 800;
            color: #fff
        }

        .pj-card-sub {
            font-size: .72rem;
            color: rgba(255, 255, 255, .55);
            margin-top: 2px
        }

        .pj-card-body {
            padding: 20px 22px
        }

        /* Hari cards */
        .hari-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(130px, 1fr));
            gap: 12px
        }

        .hari-card {
            border: 2px solid #e0e7ff;
            border-radius: 14px;
            padding: 14px 16px;
            cursor: pointer;
            transition: all .2s;
            background: #fff;
            user-select: none
        }

        .hari-card.aktif {
            border-color: #6366f1;
            background: linear-gradient(135deg, #eef2ff, #eff6ff)
        }

        .hari-card.nonaktif {
            border-color: #e5e7eb;
            background: #f9fafb;
            opacity: .7
        }

        .hari-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(99, 102, 241, .15)
        }

        .hari-card input[type=checkbox] {
            display: none
        }

        .hari-check {
            width: 20px;
            height: 20px;
            border-radius: 6px;
            border: 2px solid #d1d5db;
            background: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 8px;
            transition: all .2s
        }

        .hari-card.aktif .hari-check {
            background: linear-gradient(135deg, #6366f1, #3b82f6);
            border-color: transparent
        }

        .hari-check svg {
            width: 11px;
            height: 11px;
            stroke: #fff;
            fill: none;
            stroke-width: 3;
            display: none
        }

        .hari-card.aktif .hari-check svg {
            display: block
        }

        .hari-nama {
            font-size: .88rem;
            font-weight: 700;
            color: #1e1b4b
        }

        .hari-card.nonaktif .hari-nama {
            color: #9ca3af
        }

        .hari-badge {
            margin-top: 4px;
            font-size: .65rem;
            font-weight: 700;
            padding: 2px 8px;
            border-radius: 10px;
            display: inline-block
        }

        .hari-badge-on {
            background: #dbeafe;
            color: #1d4ed8
        }

        .hari-badge-off {
            background: #f3f4f6;
            color: #9ca3af
        }

        /* Table */
        .pj-table {
            border-collapse: collapse;
            width: 100%;
            min-width: 600px
        }

        .pj-table th {
            padding: 10px 14px;
            font-size: .67rem;
            font-weight: 700;
            letter-spacing: .06em;
            text-transform: uppercase;
            color: #6b7280;
            background: #f9fafb;
            border-bottom: 1.5px solid #e5e7eb;
            text-align: center;
            white-space: nowrap
        }

        .pj-table th.th-jam {
            text-align: left;
            min-width: 220px
        }

        .pj-table td {
            border: 1px solid #f1f5f9;
            padding: 10px 14px;
            text-align: center;
            vertical-align: middle
        }

        .pj-table td.td-jam {
            background: #f8faff;
            border-right: 2px solid #e2e8f0;
            text-align: left
        }

        .pj-table td.td-aktif {
            background: #f0f9ff
        }

        .pj-table td.td-nonaktif {
            background: #fafafa
        }

        .toggle-wrap {
            display: flex;
            align-items: center;
            justify-content: center
        }

        .toggle-input {
            display: none
        }

        .toggle-label {
            width: 38px;
            height: 22px;
            border-radius: 11px;
            background: #e5e7eb;
            cursor: pointer;
            position: relative;
            transition: background .2s;
            display: inline-block
        }

        .toggle-label::after {
            content: '';
            position: absolute;
            top: 3px;
            left: 3px;
            width: 16px;
            height: 16px;
            border-radius: 50%;
            background: #fff;
            transition: transform .2s;
            box-shadow: 0 1px 3px rgba(0, 0, 0, .2)
        }

        .toggle-input:checked+.toggle-label {
            background: linear-gradient(135deg, #6366f1, #3b82f6)
        }

        .toggle-input:checked+.toggle-label::after {
            transform: translateX(16px)
        }

        /* Inline jam editor */
        .jam-display {
            display: flex;
            align-items: center;
            gap: 8px
        }

        .jam-texts {
            flex: 1
        }

        .jam-texts p {
            margin: 0
        }

        .btn-edit-jam {
            width: 26px;
            height: 26px;
            border-radius: 7px;
            background: #eef2ff;
            border: 1.5px solid #c7d2fe;
            color: #6366f1;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            transition: all .15s
        }

        .btn-edit-jam:hover {
            background: #e0e7ff;
            border-color: #6366f1
        }

        .btn-edit-jam svg {
            width: 13px;
            height: 13px;
            stroke: currentColor;
            fill: none;
            stroke-width: 2
        }

        .jam-edit-form {
            display: none;
            margin-top: 8px;
            padding: 10px 12px;
            background: #f0f4ff;
            border: 1.5px solid #c7d2fe;
            border-radius: 10px;
            gap: 8px;
            flex-direction: column
        }

        .jam-edit-form.show {
            display: flex
        }

        .jam-edit-row {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap
        }

        .time-label {
            font-size: .65rem;
            font-weight: 700;
            color: #6b7280;
            text-transform: uppercase;
            letter-spacing: .05em;
            min-width: 55px
        }

        .time-input {
            padding: 5px 10px;
            border: 1.5px solid #c7d2fe;
            border-radius: 8px;
            font-size: .8rem;
            font-family: 'JetBrains Mono', monospace;
            font-weight: 600;
            color: #1e1b4b;
            background: #fff;
            outline: none;
            transition: border-color .2s;
            width: 100px
        }

        .time-input:focus {
            border-color: #6366f1;
            box-shadow: 0 0 0 3px rgba(99, 102, 241, .12)
        }

        .btn-save-jam {
            padding: 5px 14px;
            border-radius: 8px;
            border: none;
            background: linear-gradient(135deg, #6366f1, #3b82f6);
            font-size: .75rem;
            font-weight: 700;
            font-family: inherit;
            color: #fff;
            cursor: pointer;
            white-space: nowrap;
            box-shadow: 0 2px 8px rgba(99, 102, 241, .25)
        }

        .btn-save-jam:disabled {
            opacity: .6;
            cursor: not-allowed
        }

        .btn-cancel-jam {
            padding: 5px 10px;
            border-radius: 8px;
            border: 1.5px solid #e0e7ff;
            background: #fff;
            font-size: .75rem;
            font-weight: 600;
            font-family: inherit;
            color: #6b7280;
            cursor: pointer
        }

        .btn-cancel-jam:hover {
            background: #f9fafb
        }

        .btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 9px 20px;
            border-radius: 10px;
            font-size: .8rem;
            font-weight: 700;
            font-family: inherit;
            cursor: pointer;
            border: none;
            transition: all .2s;
            text-decoration: none;
            white-space: nowrap
        }

        .btn svg {
            width: 14px;
            height: 14px;
            stroke: currentColor;
            fill: none;
            stroke-width: 2;
            stroke-linecap: round;
            stroke-linejoin: round
        }

        .btn-indigo {
            background: linear-gradient(135deg, #6366f1, #3b82f6);
            color: #fff;
            box-shadow: 0 4px 12px rgba(99, 102, 241, .3)
        }

        .btn-indigo:hover {
            transform: translateY(-1px);
            box-shadow: 0 6px 18px rgba(99, 102, 241, .4)
        }

        .btn-ghost {
            background: #fff;
            color: #374151;
            border: 1.5px solid #e5e7eb
        }

        .btn-ghost:hover {
            background: #f9fafb
        }

        .pj-toolbar {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 10px;
            margin-bottom: 20px
        }

        .info-banner {
            background: #eef2ff;
            border: 1px solid #c7d2fe;
            border-radius: 12px;
            padding: 12px 16px;
            font-size: .8rem;
            color: #4338ca;
            margin-bottom: 20px;
            display: flex;
            align-items: flex-start;
            gap: 8px
        }

        .info-banner svg {
            width: 16px;
            height: 16px;
            flex-shrink: 0;
            margin-top: 1px;
            stroke: currentColor;
            fill: none;
            stroke-width: 2
        }

        .stat-row {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-bottom: 20px
        }

        .stat-chip {
            background: #fff;
            border: 1.5px solid #e0e7ff;
            border-radius: 12px;
            padding: 10px 16px;
            display: flex;
            flex-direction: column;
            gap: 2px;
            min-width: 110px
        }

        .stat-chip-val {
            font-size: 1.3rem;
            font-weight: 800;
            color: #4338ca
        }

        .stat-chip-lbl {
            font-size: .68rem;
            color: #9ca3af;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: .05em
        }

        .table-wrap {
            overflow-x: auto
        }

        .select-all-row td {
            background: #f0f4ff;
            padding: 8px 14px
        }

        .btn-sm {
            padding: 4px 10px;
            border-radius: 7px;
            font-size: .7rem;
            font-weight: 700;
            font-family: inherit;
            cursor: pointer;
            border: 1.5px solid #c7d2fe;
            background: #eef2ff;
            color: #4338ca;
            transition: all .15s
        }

        .btn-sm:hover {
            background: #e0e7ff
        }

        .btn-sm.btn-sm-red {
            border-color: #fecaca;
            background: #fff1f2;
            color: #dc2626
        }

        .btn-sm.btn-sm-red:hover {
            background: #fee2e2
        }

        .section-label {
            font-size: .7rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .08em;
            color: #9ca3af;
            margin-bottom: 12px;
            display: block
        }

        #toast {
            position: fixed;
            bottom: 24px;
            right: 24px;
            z-index: 999;
            padding: 12px 20px;
            border-radius: 12px;
            font-size: .82rem;
            font-weight: 600;
            box-shadow: 0 8px 24px rgba(0, 0, 0, .12);
            display: none;
            align-items: center;
            gap: 8px;
            max-width: 320px
        }

        #toast.show {
            display: flex
        }

        #toast.toast-ok {
            background: #ecfdf5;
            border: 1px solid #a7f3d0;
            color: #065f46
        }

        #toast.toast-err {
            background: #fff1f2;
            border: 1px solid #fecaca;
            color: #991b1b
        }
    </style>

    <div class="pj-page">

        <div style="margin-bottom:20px">
            <p class="pj-eyebrow">Sistem Informasi Akademik</p>
            <h1 class="pj-title">Pengaturan Jam Per Hari</h1>
            <div class="pj-bar"></div>
            <p class="pj-meta">Kelola hari aktif, ubah waktu jam pelajaran, dan atur slot per hari</p>
        </div>

        <?php if(session('success')): ?>
            <div class="alert alert-green">
                <svg viewBox="0 0 24 24">
                    <path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <?php echo e(session('success')); ?>

            </div>
        <?php endif; ?>
        <?php if(session('error')): ?>
            <div class="alert alert-red">
                <svg viewBox="0 0 24 24">
                    <circle cx="12" cy="12" r="10" />
                    <line x1="12" y1="8" x2="12" y2="12" />
                    <line x1="12" y1="16" x2="12.01" y2="16" />
                </svg>
                <?php echo e(session('error')); ?>

            </div>
        <?php endif; ?>

        <div class="pj-toolbar">
            <a href="<?php echo e(route('jadwal-kelas.index')); ?>" class="btn btn-ghost">
                <svg viewBox="0 0 24 24">
                    <polyline points="15 18 9 12 15 6" />
                </svg>
                Kembali ke Jadwal
            </a>
        </div>

        
        <?php
            $totalJam = count($jamPelajarans);
            $totalHari = count($hariList);
            $totalSlot = $totalJam * $totalHari;
            $aktifCount = 0;
            foreach ($hariList as $h) {
                foreach ($jamPelajarans as $j) {
                    if ($settings[$h][$j->id] ?? true) {
                        $aktifCount++;
                    }
                }
            }
        ?>
        <div class="stat-row">
            <div class="stat-chip">
                <span class="stat-chip-val"><?php echo e($totalHari); ?></span>
                <span class="stat-chip-lbl">Hari Aktif</span>
            </div>
            <div class="stat-chip">
                <span class="stat-chip-val"><?php echo e($totalJam); ?></span>
                <span class="stat-chip-lbl">Total Jam</span>
            </div>
            <div class="stat-chip">
                <span class="stat-chip-val"><?php echo e($aktifCount); ?></span>
                <span class="stat-chip-lbl">Slot Aktif</span>
            </div>
            <div class="stat-chip">
                <span class="stat-chip-val"><?php echo e($totalSlot - $aktifCount); ?></span>
                <span class="stat-chip-lbl">Slot Nonaktif</span>
            </div>
        </div>

        
        <span class="section-label">① Pilih hari yang aktif dalam seminggu</span>
        <form action="<?php echo e(route('jadwal-kelas.simpan-hari-aktif')); ?>" method="POST">
            <?php echo csrf_field(); ?>
            <div class="pj-card">
                <div class="pj-card-hd">
                    <div>
                        <div class="pj-card-title">Hari Aktif Sekolah</div>
                        <div class="pj-card-sub">Centang hari yang digunakan untuk kegiatan belajar mengajar</div>
                    </div>
                </div>
                <div class="pj-card-body">
                    <div class="hari-grid">
                        <?php $__currentLoopData = $semuaHari; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $hari): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <label class="hari-card <?php echo e($hari->is_aktif ? 'aktif' : 'nonaktif'); ?>"
                                onclick="toggleHariCard(this)">
                                <input type="checkbox" name="hari_aktif[<?php echo e($hari->id); ?>]" value="1"
                                    <?php echo e($hari->is_aktif ? 'checked' : ''); ?>>
                                <div class="hari-check">
                                    <svg viewBox="0 0 24 24">
                                        <polyline points="20 6 9 17 4 12" />
                                    </svg>
                                </div>
                                <div class="hari-nama"><?php echo e($hari->nama_hari); ?></div>
                                <span class="hari-badge <?php echo e($hari->is_aktif ? 'hari-badge-on' : 'hari-badge-off'); ?>">
                                    <?php echo e($hari->is_aktif ? 'Aktif' : 'Nonaktif'); ?>

                                </span>
                            </label>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                </div>
            </div>
            <div style="display:flex;justify-content:flex-end;margin-bottom:32px">
                <button type="submit" class="btn btn-indigo">
                    <svg viewBox="0 0 24 24">
                        <path d="M19 21H5a2 2 0 01-2-2V5a2 2 0 012-2h11l5 5v11a2 2 0 01-2 2z" />
                        <polyline points="17 21 17 13 7 13 7 21" />
                        <polyline points="7 3 7 8 15 8" />
                    </svg>
                    Simpan Hari Aktif
                </button>
            </div>
        </form>

        
        <span class="section-label">② Atur slot jam per hari &amp; ubah waktu jam pelajaran</span>

        <div class="info-banner">
            <svg viewBox="0 0 24 24">
                <circle cx="12" cy="12" r="10" />
                <line x1="12" y1="8" x2="12" y2="12" />
                <line x1="12" y1="16" x2="12.01" y2="16" />
            </svg>
            <span>
                Klik ikon <strong>✏️ pensil</strong> untuk mengubah waktu jam pelajaran (langsung tersimpan ke database).
                Toggle <strong>aktif/nonaktif</strong> per slot, lalu klik <strong>Simpan Pengaturan</strong>.
            </span>
        </div>

        <?php if(count($hariList) === 0): ?>
            <div class="alert alert-red">
                <svg viewBox="0 0 24 24">
                    <circle cx="12" cy="12" r="10" />
                </svg>
                Belum ada hari aktif! Aktifkan minimal satu hari di bagian ① di atas lalu klik Simpan Hari Aktif.
            </div>
        <?php else: ?>
            <form action="<?php echo e(route('jadwal-kelas.simpan-pengaturan-jam')); ?>" method="POST">
                <?php echo csrf_field(); ?>
                <div class="pj-card">
                    <div class="pj-card-hd">
                        <div>
                            <div class="pj-card-title">Slot Jam per Hari</div>
                            <div class="pj-card-sub">Menampilkan <?php echo e(count($hariList)); ?> hari aktif · Klik ✏️ untuk ubah
                                waktu</div>
                        </div>
                        <div style="display:flex;gap:6px">
                            <button type="button" onclick="setAll(true)" class="btn-sm">✅ Semua</button>
                            <button type="button" onclick="setAll(false)" class="btn-sm btn-sm-red">❌ Hapus</button>
                        </div>
                    </div>
                    <div class="pj-card-body">
                        <div class="table-wrap">
                            <table class="pj-table">
                                <thead>
                                    <tr>
                                        <th class="th-jam">Jam Pelajaran</th>
                                        <?php $__currentLoopData = $hariList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $hari): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <th><?php echo e($hari); ?></th>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr class="select-all-row">
                                        <td
                                            style="font-size:.7rem;font-weight:700;color:#6b7280;text-transform:uppercase;letter-spacing:.05em">
                                            Pilih semua:</td>
                                        <?php $__currentLoopData = $hariList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $hari): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <td>
                                                <div style="display:flex;gap:5px;justify-content:center">
                                                    <button type="button" class="btn-sm"
                                                        onclick="setHari('<?php echo e($hari); ?>',true)">Semua</button>
                                                    <button type="button" class="btn-sm btn-sm-red"
                                                        onclick="setHari('<?php echo e($hari); ?>',false)">Hapus</button>
                                                </div>
                                            </td>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </tr>

                                    <?php $__currentLoopData = $jamPelajarans; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $jam): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <tr>
                                            <td class="td-jam">
                                                <div class="jam-display">
                                                    <div class="jam-texts">
                                                        <p
                                                            style="font-family:'JetBrains Mono',monospace;font-size:11px;font-weight:700;color:#475569">
                                                            JP <?php echo e($jam->ke); ?></p>
                                                        <p style="font-size:11px;color:#9ca3af;margin-top:2px"
                                                            id="jam-label-<?php echo e($jam->id); ?>">
                                                            <?php echo e(substr($jam->jam_mulai, 0, 5)); ?>–<?php echo e(substr($jam->jam_selesai, 0, 5)); ?>

                                                        </p>
                                                    </div>
                                                    <button type="button" class="btn-edit-jam"
                                                        onclick="toggleEditJam(<?php echo e($jam->id); ?>)" title="Ubah waktu">
                                                        <svg viewBox="0 0 24 24">
                                                            <path
                                                                d="M11 4H4a2 2 0 00-2 2v14a2 2 0 002 2h14a2 2 0 002-2v-7" />
                                                            <path
                                                                d="M18.5 2.5a2.121 2.121 0 013 3L12 15l-4 1 1-4 9.5-9.5z" />
                                                        </svg>
                                                    </button>
                                                </div>
                                                <div class="jam-edit-form" id="edit-form-<?php echo e($jam->id); ?>">
                                                    <div class="jam-edit-row">
                                                        <span class="time-label">Mulai</span>
                                                        <input type="time" class="time-input"
                                                            id="mulai-<?php echo e($jam->id); ?>"
                                                            value="<?php echo e(substr($jam->jam_mulai, 0, 5)); ?>">
                                                    </div>
                                                    <div class="jam-edit-row">
                                                        <span class="time-label">Selesai</span>
                                                        <input type="time" class="time-input"
                                                            id="selesai-<?php echo e($jam->id); ?>"
                                                            value="<?php echo e(substr($jam->jam_selesai, 0, 5)); ?>">
                                                    </div>
                                                    <div class="jam-edit-row" style="margin-top:2px">
                                                        <button type="button" class="btn-save-jam"
                                                            id="btn-save-<?php echo e($jam->id); ?>"
                                                            onclick="saveJam(<?php echo e($jam->id); ?>)">Simpan</button>
                                                        <button type="button" class="btn-cancel-jam"
                                                            onclick="toggleEditJam(<?php echo e($jam->id); ?>)">Batal</button>
                                                    </div>
                                                </div>
                                            </td>

                                            <?php $__currentLoopData = $hariList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $hari): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <?php $checked = $settings[$hari][$jam->id] ?? true; ?>
                                                <td class="<?php echo e($checked ? 'td-aktif' : 'td-nonaktif'); ?>"
                                                    id="cell-<?php echo e($hari); ?>-<?php echo e($jam->id); ?>">
                                                    <div class="toggle-wrap">
                                                        <input type="checkbox" class="toggle-input"
                                                            name="jam[<?php echo e($hari); ?>][<?php echo e($jam->id); ?>]"
                                                            id="tog-<?php echo e($hari); ?>-<?php echo e($jam->id); ?>"
                                                            value="1" data-hari="<?php echo e($hari); ?>"
                                                            data-jam="<?php echo e($jam->id); ?>" <?php echo e($checked ? 'checked' : ''); ?>

                                                            onchange="updateCell(this)">
                                                        <label class="toggle-label"
                                                            for="tog-<?php echo e($hari); ?>-<?php echo e($jam->id); ?>"></label>
                                                    </div>
                                                </td>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        </tr>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div style="display:flex;justify-content:flex-end;gap:10px">
                    <a href="<?php echo e(route('jadwal-kelas.index')); ?>" class="btn btn-ghost">Batal</a>
                    <button type="submit" class="btn btn-indigo">
                        <svg viewBox="0 0 24 24">
                            <path d="M19 21H5a2 2 0 01-2-2V5a2 2 0 012-2h11l5 5v11a2 2 0 01-2 2z" />
                            <polyline points="17 21 17 13 7 13 7 21" />
                            <polyline points="7 3 7 8 15 8" />
                        </svg>
                        Simpan Pengaturan
                    </button>
                </div>
            </form>
        <?php endif; ?>

    </div>
    <div id="toast"></div>

    <script>
        const CSRF = '<?php echo e(csrf_token()); ?>';

        function toggleHariCard(label) {
            const cb = label.querySelector('input[type=checkbox]');
            const badge = label.querySelector('.hari-badge');
            const aktif = cb.checked; // sudah terbalik oleh browser
            label.classList.toggle('aktif', aktif);
            label.classList.toggle('nonaktif', !aktif);
            badge.textContent = aktif ? 'Aktif' : 'Nonaktif';
            badge.className = 'hari-badge ' + (aktif ? 'hari-badge-on' : 'hari-badge-off');
        }

        function updateCell(input) {
            const cell = document.getElementById('cell-' + input.dataset.hari + '-' + input.dataset.jam);
            cell.className = cell.className.replace(input.checked ? 'td-nonaktif' : 'td-aktif',
                input.checked ? 'td-aktif' : 'td-nonaktif');
        }

        function setHari(hari, aktif) {
            document.querySelectorAll(`input[data-hari="${hari}"]`).forEach(i => {
                i.checked = aktif;
                updateCell(i);
            });
        }

        function setAll(aktif) {
            document.querySelectorAll('.toggle-input').forEach(i => {
                i.checked = aktif;
                updateCell(i);
            });
        }

        function toggleEditJam(id) {
            document.getElementById('edit-form-' + id).classList.toggle('show');
        }

        async function saveJam(id) {
            const mulai = document.getElementById('mulai-' + id).value;
            const selesai = document.getElementById('selesai-' + id).value;
            if (!mulai || !selesai) return showToast('Waktu harus diisi.', 'err');
            if (mulai >= selesai) return showToast('Jam selesai harus lebih besar dari jam mulai.', 'err');

            const btn = document.getElementById('btn-save-' + id);
            btn.disabled = true;
            btn.textContent = 'Menyimpan…';

            try {
                const res = await fetch(`/jam-pelajaran/${id}`, {
                    method: 'PUT',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': CSRF,
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({
                        jam_mulai: mulai,
                        jam_selesai: selesai
                    }),
                });
                const data = await res.json();
                if (res.ok && data.success) {
                    document.getElementById('jam-label-' + id).textContent = mulai + '–' + selesai;
                    document.getElementById('edit-form-' + id).classList.remove('show');
                    showToast('✅ Jam berhasil diperbarui!', 'ok');
                } else {
                    showToast('❌ ' + (data.message ?? 'Gagal menyimpan.'), 'err');
                }
            } catch {
                showToast('❌ Kesalahan koneksi.', 'err');
            } finally {
                btn.disabled = false;
                btn.textContent = 'Simpan';
            }
        }

        let toastTimer;

        function showToast(msg, type) {
            const t = document.getElementById('toast');
            t.textContent = msg;
            t.className = 'show toast-' + type;
            clearTimeout(toastTimer);
            toastTimer = setTimeout(() => {
                t.className = '';
            }, 3200);
        }
    </script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\siakad\resources\views/pengaturan-jam.blade.php ENDPATH**/ ?>