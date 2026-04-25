

<?php $__env->startSection('title', 'Catatan Wali Kelas – ' . $siswa->nama_lengkap); ?>

<?php $__env->startSection('content'); ?>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');

        .rwk-wrap {
            font-family: 'Plus Jakarta Sans', sans-serif;
            min-height: 100vh;
            background: #f0f4ff;
            padding: 24px 24px 96px;
        }

        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            font-size: .8rem;
            font-weight: 700;
            color: #6366f1;
            text-decoration: none;
            margin-bottom: 18px;
            transition: opacity .15s;
        }

        .back-link:hover {
            opacity: .7;
        }

        .back-link svg {
            width: 14px;
            height: 14px;
            stroke: currentColor;
            fill: none;
            stroke-width: 2.5;
        }

        .alert-success {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 12px 16px;
            background: #ecfdf5;
            border: 1px solid #6ee7b7;
            border-radius: 12px;
            margin-bottom: 20px;
            font-size: .82rem;
            font-weight: 600;
            color: #065f46;
        }

        .alert-success svg {
            width: 16px;
            height: 16px;
            stroke: currentColor;
            fill: none;
            stroke-width: 2;
            flex-shrink: 0;
        }

        .hero {
            background: linear-gradient(135deg, #1e1b4b, #312e81 40%, #1d4ed8 100%);
            border-radius: 18px;
            padding: 22px 28px;
            margin-bottom: 22px;
            display: flex;
            align-items: center;
            gap: 18px;
            flex-wrap: wrap;
            position: relative;
            overflow: hidden;
        }

        .hero::before {
            content: '';
            position: absolute;
            right: -40px;
            top: -40px;
            width: 200px;
            height: 200px;
            border-radius: 50%;
            background: rgba(255, 255, 255, .04);
        }

        .hero-av {
            width: 54px;
            height: 54px;
            border-radius: 14px;
            flex-shrink: 0;
            background: rgba(255, 255, 255, .15);
            border: 1.5px solid rgba(255, 255, 255, .25);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.3rem;
            font-weight: 800;
            color: white;
            position: relative;
            z-index: 1;
        }

        .hero-info {
            position: relative;
            z-index: 1;
        }

        .hero-name {
            font-size: 1.4rem;
            font-weight: 800;
            color: white;
            letter-spacing: -.01em;
        }

        .hero-meta {
            font-size: .75rem;
            color: rgba(255, 255, 255, .55);
            margin-top: 4px;
            display: flex;
            gap: 14px;
            flex-wrap: wrap;
        }

        .hero-meta span {
            display: flex;
            align-items: center;
            gap: 4px;
        }

        .hero-meta svg {
            width: 11px;
            height: 11px;
            stroke: currentColor;
            fill: none;
            stroke-width: 2;
        }

        .hero-chips {
            display: flex;
            gap: 7px;
            flex-wrap: wrap;
            margin-left: auto;
            position: relative;
            z-index: 1;
        }

        .hchip {
            padding: 4px 12px;
            border-radius: 20px;
            font-size: .72rem;
            font-weight: 700;
            background: rgba(255, 255, 255, .12);
            border: 1px solid rgba(255, 255, 255, .2);
            color: white;
        }

        .layout {
            display: grid;
            grid-template-columns: 1fr 360px;
            gap: 20px;
        }

        @media(max-width:900px) {
            .layout {
                grid-template-columns: 1fr;
            }
        }

        .card {
            background: white;
            border: 1px solid #e5e7eb;
            border-radius: 16px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, .05);
            overflow: hidden;
            margin-bottom: 18px;
        }

        .card-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 14px 20px 12px;
            border-bottom: 1px solid #f3f4f6;
        }

        .card-title {
            font-size: .88rem;
            font-weight: 800;
            color: #1e1b4b;
            display: flex;
            align-items: center;
            gap: 7px;
        }

        .card-title-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: linear-gradient(135deg, #6366f1, #3b82f6);
        }

        .card-title svg {
            width: 15px;
            height: 15px;
            stroke: #6366f1;
            fill: none;
            stroke-width: 2;
        }

        .card-badge {
            font-size: .68rem;
            font-weight: 700;
            padding: 3px 10px;
            border-radius: 20px;
            background: #eef2ff;
            color: #4338ca;
        }

        .nilai-summary {
            display: grid;
            grid-template-columns: 1fr 1fr;
            border-top: 1px solid #f3f4f6;
        }

        .ns-cell {
            padding: 14px 20px;
            text-align: center;
        }

        .ns-cell+.ns-cell {
            border-left: 1px solid #f3f4f6;
        }

        .ns-val {
            font-size: 1.9rem;
            font-weight: 800;
            color: #1e1b4b;
            line-height: 1;
        }

        .ns-lbl {
            font-size: .65rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .07em;
            color: #9ca3af;
            margin-top: 4px;
        }

        /* ── Tabel Nilai ── */
        table {
            width: 100%;
            border-collapse: collapse;
        }

        thead tr {
            background: #f9fafb;
        }

        th {
            font-size: .63rem;
            font-weight: 700;
            letter-spacing: .08em;
            text-transform: uppercase;
            color: #9ca3af;
            padding: 9px 12px;
            text-align: left;
            border-bottom: 1px solid #f3f4f6;
            white-space: nowrap;
        }

        td {
            padding: 9px 12px;
            font-size: .8rem;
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

        /* ── Row header kelompok ── */
        .tr-kelompok td {
            background: linear-gradient(90deg, #eef2ff, #f5f3ff);
            font-size: .7rem;
            font-weight: 800;
            letter-spacing: .08em;
            text-transform: uppercase;
            color: #4338ca;
            padding: 7px 12px;
            border-bottom: 1px solid #e0e7ff;
            border-top: 1px solid #e0e7ff;
        }

        .mapel-n {
            font-weight: 700;
            color: #1e1b4b;
            font-size: .82rem;
        }

        .guru-n {
            font-size: .68rem;
            color: #9ca3af;
            margin-top: 2px;
        }

        /* ── Form ── */
        .form-group {
            padding: 18px 20px;
            display: flex;
            flex-direction: column;
            gap: 14px;
        }

        .fg-label {
            display: block;
            font-size: .7rem;
            font-weight: 700;
            letter-spacing: .07em;
            text-transform: uppercase;
            color: #9ca3af;
            margin-bottom: 5px;
        }

        .fg-input,
        .fg-textarea,
        .fg-select {
            width: 100%;
            padding: 9px 12px;
            border: 1.5px solid #e0e7ff;
            border-radius: 10px;
            font-size: .84rem;
            font-family: 'Plus Jakarta Sans', sans-serif;
            color: #1e1b4b;
            background: #f9fafb;
            outline: none;
            transition: border-color .2s, box-shadow .2s;
        }

        .fg-textarea {
            resize: vertical;
            min-height: 80px;
            line-height: 1.6;
        }

        .fg-input:focus,
        .fg-textarea:focus,
        .fg-select:focus {
            border-color: #6366f1;
            box-shadow: 0 0 0 3px rgba(99, 102, 241, .12);
        }

        .absen-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
        }

        .absen-item.alpha {
            grid-column: 1 / -1;
        }

        .absen-item.alpha .absen-input {
            max-width: 160px;
        }

        .absen-item label {
            display: block;
            font-size: .68rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .07em;
            margin-bottom: 4px;
        }

        .absen-item.sakit label {
            color: #2563eb;
        }

        .absen-item.izin label {
            color: #d97706;
        }

        .absen-item.alpha label {
            color: #dc2626;
        }

        .absen-input {
            width: 100%;
            padding: 9px 12px;
            border: 1.5px solid;
            border-radius: 10px;
            font-size: .9rem;
            font-weight: 800;
            font-family: inherit;
            text-align: center;
            outline: none;
            transition: box-shadow .2s;
        }

        .absen-item.sakit .absen-input {
            border-color: #bfdbfe;
            background: #eff6ff;
            color: #1d4ed8;
        }

        .absen-item.izin .absen-input {
            border-color: #fde68a;
            background: #fffbeb;
            color: #92400e;
        }

        .absen-item.alpha .absen-input {
            border-color: #fca5a5;
            background: #fff5f5;
            color: #991b1b;
        }

        .status-naik {
            border-color: #34d399 !important;
            background: #f0fdf4 !important;
            color: #065f46 !important;
            font-weight: 700;
        }

        .status-tinggal {
            border-color: #fca5a5 !important;
            background: #fff5f5 !important;
            color: #991b1b !important;
            font-weight: 700;
        }

        .status-pending {
            border-color: #fde68a !important;
            background: #fffbeb !important;
            color: #92400e !important;
            font-weight: 700;
        }

        .form-section-title {
            font-size: .72rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: .1em;
            color: #6366f1;
            padding: 10px 20px 0;
            border-top: 1px solid #f3f4f6;
        }

        .form-section-title:first-child {
            border-top: none;
        }

        /* ── Sticky Footer ── */
        .sticky-footer {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            z-index: 50;
            background: rgba(255, 255, 255, .95);
            backdrop-filter: blur(14px);
            border-top: 1px solid #e5e7eb;
            padding: 12px 28px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            box-shadow: 0 -4px 20px rgba(0, 0, 0, .06);
        }

        .sf-info {
            font-size: .78rem;
            color: #9ca3af;
        }

        .sf-info strong {
            color: #374151;
        }

        .sf-actions {
            display: flex;
            gap: 8px;
            align-items: center;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 9px 18px;
            border-radius: 10px;
            font-size: .82rem;
            font-weight: 700;
            font-family: 'Plus Jakarta Sans', sans-serif;
            cursor: pointer;
            border: none;
            transition: all .2s;
            text-decoration: none;
        }

        .btn svg {
            width: 13px;
            height: 13px;
            stroke: currentColor;
            fill: none;
            stroke-width: 2;
        }

        .btn-ghost {
            background: #f3f4f6;
            color: #374151;
            border: 1.5px solid #e5e7eb;
        }

        .btn-ghost:hover {
            background: #e5e7eb;
        }

        .btn-cetak {
            background: linear-gradient(135deg, #10b981, #059669);
            color: white;
            box-shadow: 0 4px 12px rgba(16, 185, 129, .25);
        }

        .btn-cetak:hover {
            transform: translateY(-1px);
        }

        .btn-save {
            background: linear-gradient(135deg, #6366f1, #3b82f6);
            color: white;
            box-shadow: 0 4px 12px rgba(99, 102, 241, .3);
        }

        .btn-save:hover {
            transform: translateY(-1px);
        }
    </style>

    <div class="rwk-wrap">

        <?php $kelasObj = \App\Models\Kelas::find($kelasId); ?>

        <a href="<?php echo e($isWaliMurid
            ? route('raport-wali-kelas.index')
            : route('raport-wali-kelas.index') .
                '?kelas_id=' .
                $kelasId .
                '&semester=' .
                $semester .
                '&tahun_ajaran=' .
                $tahunAjaran); ?>"
            class="back-link">
            <svg viewBox="0 0 24 24">
                <polyline points="15 18 9 12 15 6" />
            </svg>
            Kembali ke Daftar Kelas
        </a>

        <?php if(session('success')): ?>
            <div class="alert-success">
                <svg viewBox="0 0 24 24">
                    <path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <?php echo e(session('success')); ?>

            </div>
        <?php endif; ?>

        
        <div class="hero">
            <div class="hero-av"><?php echo e(strtoupper(substr($siswa->nama_lengkap, 0, 2))); ?></div>
            <div class="hero-info">
                <div class="hero-name"><?php echo e($siswa->nama_lengkap); ?></div>
                <div class="hero-meta">
                    <span>
                        <svg viewBox="0 0 24 24">
                            <rect x="3" y="4" width="18" height="18" rx="2" />
                            <path d="M16 2v4M8 2v4M3 10h18" />
                        </svg>
                        NIS: <?php echo e($siswa->niss ?? '—'); ?>

                    </span>
                    <span>
                        <svg viewBox="0 0 24 24">
                            <path d="M3 9l9-7 9 7v11a2 2 0 01-2 2H5a2 2 0 01-2-2z" />
                        </svg>
                        <?php echo e($kelasObj?->nama_kelas ?? '—'); ?>

                    </span>
                    <span><?php echo e($kelasObj?->prog_keahlian ?? ($kelasObj?->jurusan ?? '')); ?></span>
                </div>
            </div>
            <div class="hero-chips">
                <span class="hchip">Sem. <?php echo e(ucfirst($semester)); ?></span>
                <span class="hchip">TA <?php echo e($tahunAjaran); ?></span>
                <span class="hchip"><?php echo e($pembelajaran->count()); ?> Mapel</span>
            </div>
        </div>

        <div class="layout">

            <form method="POST" action="<?php echo e(route('raport-wali-kelas.store', $siswa->id)); ?>" id="catatanForm">
                <?php echo csrf_field(); ?>
                <input type="hidden" name="semester" value="<?php echo e($semester); ?>">
                <input type="hidden" name="tahun_ajaran" value="<?php echo e($tahunAjaran); ?>">

                
                <div>
                    
                    <div class="card">
                        <div class="card-head">
                            <div class="card-title">
                                <svg viewBox="0 0 24 24">
                                    <polyline points="22 12 18 12 15 21 9 3 6 12 2 12" />
                                </svg>
                                Ringkasan Rapor
                            </div>
                            <span class="card-badge">Rekap Nilai</span>
                        </div>
                        <div class="nilai-summary">
                            <div class="ns-cell">
                                <div class="ns-val"
                                    style="color:<?php echo e(($rataRata ?? 0) >= 75 ? '#6366f1' : (($rataRata ?? 0) >= 60 ? '#d97706' : '#dc2626')); ?>;">
                                    <?php echo e($rataRata !== null ? number_format($rataRata, 1) : '—'); ?>

                                </div>
                                <div class="ns-lbl">Rata-rata</div>
                            </div>
                            <div class="ns-cell">
                                <div class="ns-val">
                                    <?php echo e($rataRata !== null ? \App\Http\Controllers\RaporWaliKelasController::hitungPredikat($rataRata) : '—'); ?>

                                </div>
                                <div class="ns-lbl">Predikat</div>
                            </div>
                        </div>
                    </div>

                    
                    <div class="card">
                        <div class="card-head">
                            <div class="card-title">
                                <div class="card-title-dot"></div>
                                Capaian Hasil Belajar Per Mapel
                            </div>
                            <span class="card-badge" style="background:#fef9c3;color:#854d0e;">
                                <?php echo e($isWaliMurid ? 'Lihat Nilai' : 'Input Nilai'); ?>

                            </span>
                        </div>
                        <div style="overflow-x:auto;">
                            <table>
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Mata Pelajaran / Guru</th>
                                        <th style="text-align:center;">KKM</th>
                                        <th style="text-align:center;border-left:2px solid #e0e7ff;">Nilai Akhir</th>
                                        <th>Capaian Kompetensi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                        $grouped = [];
                                        foreach ($pembelajaran as $p) {
                                            $kelompok = $p->mataPelajaran->kelompok ?? 'Lainnya';
                                            $grouped[$kelompok][] = $p;
                                        }
                                        $globalIndex = 0;
                                    ?>

                                    <?php $__currentLoopData = $grouped; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $kelompokNama => $mapelList): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <tr class="tr-kelompok">
                                            <td colspan="5"><?php echo e($kelompokNama); ?></td>
                                        </tr>

                                        <?php $__currentLoopData = $mapelList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <?php
                                                $n = $nilaiMap[$p->mata_pelajaran_id] ?? null;
                                                $pid = $p->id;
                                                $mpid = $p->mata_pelajaran_id;
                                                $kkm = $n?->kkm ?? 70;
                                                $np = $n?->nilai_pengetahuan ?? '';
                                                $nk = $n?->nilai_keterampilan ?? '';
                                                $pp = $n?->predikat_pengetahuan ?? '';
                                                $pk = $n?->predikat_keterampilan ?? '';
                                                $dp = $n?->deskripsi_pengetahuan ?? '';
                                                $dk = $n?->deskripsi_keterampilan ?? '';
                                                $i = $globalIndex++;
                                            ?>
                                            <tr>
                                                <td style="color:#9ca3af;font-weight:700;font-size:.75rem;">
                                                    <?php echo e($i + 1); ?></td>
                                                <td>
                                                    <div class="mapel-n"><?php echo e($p->mataPelajaran->nama_mapel ?? '—'); ?></div>
                                                    <div class="guru-n"><?php echo e($p->guru->nama ?? '—'); ?></div>
                                                    <?php if(!$isWaliMurid): ?>
                                                        <input type="hidden"
                                                            name="nilai[<?php echo e($i); ?>][pembelajaran_id]"
                                                            value="<?php echo e($pid); ?>">
                                                        <input type="hidden"
                                                            name="nilai[<?php echo e($i); ?>][mata_pelajaran_id]"
                                                            value="<?php echo e($mpid); ?>">
                                                    <?php endif; ?>
                                                </td>

                                                
                                                <td style="text-align:center;">
                                                    <?php if($isWaliMurid): ?>
                                                        <span
                                                            style="font-weight:700;color:#6b7280;"><?php echo e($kkm); ?></span>
                                                    <?php else: ?>
                                                        <input type="number" name="nilai[<?php echo e($i); ?>][kkm]"
                                                            value="<?php echo e($kkm); ?>" min="0" max="100"
                                                            style="width:52px;text-align:center;padding:4px 6px;border:1.5px solid #e0e7ff;border-radius:7px;font-size:.78rem;font-weight:700;color:#6b7280;background:#f9fafb;outline:none;">
                                                    <?php endif; ?>
                                                </td>

                                                
                                                <td style="text-align:center;border-left:2px solid #f0f4ff;">
                                                    <?php if($isWaliMurid): ?>
                                                        <span
                                                            style="font-weight:800;color:#1e1b4b;"><?php echo e($np ?: '—'); ?></span>
                                                    <?php else: ?>
                                                        <input type="number"
                                                            name="nilai[<?php echo e($i); ?>][nilai_pengetahuan]"
                                                            value="<?php echo e($np); ?>" min="0" max="100"
                                                            placeholder="—"
                                                            style="width:60px;text-align:center;padding:4px 6px;border:1.5px solid #e0e7ff;border-radius:7px;font-size:.82rem;font-weight:800;color:#1e1b4b;background:#f9fafb;outline:none;">
                                                        <input type="hidden"
                                                            name="nilai[<?php echo e($i); ?>][nilai_keterampilan]"
                                                            value="<?php echo e($nk); ?>">
                                                        <input type="hidden"
                                                            name="nilai[<?php echo e($i); ?>][predikat_pengetahuan]"
                                                            value="<?php echo e($pp); ?>">
                                                        <input type="hidden"
                                                            name="nilai[<?php echo e($i); ?>][predikat_keterampilan]"
                                                            value="<?php echo e($pk); ?>">
                                                    <?php endif; ?>
                                                </td>

                                                
                                                <td>
                                                    <?php if($isWaliMurid): ?>
                                                        <span
                                                            style="font-size:.74rem;color:#374151;"><?php echo e($dp ?: '—'); ?></span>
                                                    <?php else: ?>
                                                        <input type="text"
                                                            name="nilai[<?php echo e($i); ?>][deskripsi_pengetahuan]"
                                                            value="<?php echo e($dp); ?>" placeholder="Capaian kompetensi..."
                                                            style="width:100%;padding:4px 8px;border:1.5px solid #e0e7ff;border-radius:7px;font-size:.74rem;color:#374151;background:#f9fafb;outline:none;">
                                                        <input type="hidden"
                                                            name="nilai[<?php echo e($i); ?>][deskripsi_keterampilan]"
                                                            value="<?php echo e($dk); ?>">
                                                    <?php endif; ?>
                                                </td>
                                            </tr>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                

                
                <?php if(!$isWaliMurid): ?>
                    <div>
                        <div class="card">
                            <div class="card-head">
                                <div class="card-title">
                                    <div class="card-title-dot"></div>
                                    Catatan Wali Kelas
                                </div>
                            </div>

                            <p class="form-section-title">1. Pengembangan Diri &amp; Kepribadian</p>
                            <div class="form-group" style="padding-top:12px;">
                                <div>
                                    <label class="fg-label">Kegiatan Ekstrakulikuler</label>
                                    <input type="text" class="fg-input" name="ekstrakulikuler"
                                        value="<?php echo e(old('ekstrakulikuler', $catatan->ekstrakulikuler ?? '')); ?>"
                                        placeholder="Contoh: PRAMUKA, OSIS, Basket...">
                                </div>
                                <div>
                                    <label class="fg-label">Keterangan Ekskul</label>
                                    <input type="text" class="fg-input" name="prestasi"
                                        value="<?php echo e(old('prestasi', $catatan->prestasi ?? '')); ?>"
                                        placeholder="Melaksanakan dengan Baik, Sangat Aktif...">
                                </div>
                            </div>

                            <p class="form-section-title" style="margin-top:4px;">2. Ketidakhadiran</p>
                            <div class="form-group" style="padding-top:12px;">
                                <div class="absen-grid">
                                    <div class="absen-item sakit">
                                        <label>Sakit (hari)</label>
                                        <input type="number" min="0" class="absen-input" name="sakit_hari"
                                            value="<?php echo e(old('sakit_hari', $catatan->sakit_hari ?? 0)); ?>">
                                    </div>
                                    <div class="absen-item izin">
                                        <label>Izin (hari)</label>
                                        <input type="number" min="0" class="absen-input" name="izin_hari"
                                            value="<?php echo e(old('izin_hari', $catatan->izin_hari ?? 0)); ?>">
                                    </div>
                                    <div class="absen-item alpha">
                                        <label>Tanpa Keterangan (hari)</label>
                                        <input type="number" min="0" class="absen-input" name="alpha_hari"
                                            value="<?php echo e(old('alpha_hari', $catatan->alpha_hari ?? 0)); ?>">
                                    </div>
                                </div>
                            </div>

                            <p class="form-section-title" style="margin-top:4px;">3. Catatan untuk Orang Tua / Wali</p>
                            <div class="form-group" style="padding-top:12px;">
                                <div>
                                    <label class="fg-label">Catatan</label>
                                    <textarea class="fg-textarea" name="catatan_ortu" rows="5"
                                        placeholder="Peserta didik sudah mampu mengamalkan ajaran agama dengan baik..."><?php echo e(old('catatan_ortu', $catatan->catatan_ortu ?? '')); ?></textarea>
                                </div>
                            </div>

                            <p class="form-section-title" style="margin-top:4px;">4. Catatan Internal Wali Kelas</p>
                            <div class="form-group" style="padding-top:12px;">
                                <div>
                                    <label class="fg-label">Catatan Akademik</label>
                                    <textarea class="fg-textarea" name="catatan_akademik" placeholder="Catatan perkembangan akademik siswa..."><?php echo e(old('catatan_akademik', $catatan->catatan_akademik ?? '')); ?></textarea>
                                </div>
                                
                                <div>
                                    <label class="fg-label">Tabel Sikap (A. Sikap di Rapor)</label>
                                    <input type="hidden" name="catatan_perilaku" id="sikapJsonInput">

                                    <div
                                        style="border:1.5px solid #e0e7ff;border-radius:10px;overflow:hidden;margin-top:2px;">
                                        <table style="width:100%;border-collapse:collapse;" id="sikapTable">
                                            <thead>
                                                <tr style="background:#eef2ff;">
                                                    <th
                                                        style="padding:7px 10px;font-size:.68rem;font-weight:800;letter-spacing:.07em;text-transform:uppercase;color:#4338ca;text-align:left;width:38%;border-bottom:1.5px solid #e0e7ff;">
                                                        Dimensi</th>
                                                    <th
                                                        style="padding:7px 10px;font-size:.68rem;font-weight:800;letter-spacing:.07em;text-transform:uppercase;color:#4338ca;text-align:left;border-bottom:1.5px solid #e0e7ff;">
                                                        Penjelasan</th>
                                                    <th
                                                        style="padding:7px 8px;width:32px;border-bottom:1.5px solid #e0e7ff;">
                                                    </th>
                                                </tr>
                                            </thead>
                                            <tbody id="sikapTbody">
                                                
                                            </tbody>
                                        </table>
                                    </div>

                                    <button type="button" onclick="sikapTambahBaris()"
                                        style="margin-top:8px;display:inline-flex;align-items:center;gap:5px;
                                               padding:6px 14px;border-radius:8px;border:1.5px dashed #6366f1;
                                               background:#f5f3ff;color:#4338ca;font-size:.75rem;font-weight:700;
                                               cursor:pointer;font-family:inherit;transition:background .15s;"
                                        onmouseover="this.style.background='#ede9fe'"
                                        onmouseout="this.style.background='#f5f3ff'">
                                        <svg style="width:12px;height:12px;stroke:currentColor;fill:none;stroke-width:2.5;"
                                            viewBox="0 0 24 24">
                                            <path d="M12 4v16m8-8H4" />
                                        </svg>
                                        Tambah Baris Sikap
                                    </button>
                                </div>
                                <div>
                                    <label class="fg-label">Status Kenaikan Kelas <span
                                            style="color:#f43f5e;">*</span></label>
                                    <select class="fg-select" name="status_naik_kelas" id="statusSel"
                                        onchange="styleStatus(this)">
                                        <option value="pending"
                                            <?php echo e(($catatan->status_naik_kelas ?? 'pending') === 'pending' ? 'selected' : ''); ?>>
                                            ⏳ Pending</option>
                                        <option value="naik"
                                            <?php echo e(($catatan->status_naik_kelas ?? '') === 'naik' ? 'selected' : ''); ?>>✅
                                            Naik Kelas</option>
                                        <option value="tinggal"
                                            <?php echo e(($catatan->status_naik_kelas ?? '') === 'tinggal' ? 'selected' : ''); ?>>❌
                                            Tinggal Kelas</option>
                                    </select>
                                    <?php $__errorArgs = ['status_naik_kelas'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                        <p style="color:#f43f5e;font-size:.74rem;margin-top:4px;"><?php echo e($message); ?></p>
                                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>

            </form>
        </div>

        
        <div class="sticky-footer">
            <div class="sf-info">
                <?php echo e($isWaliMurid ? 'Wali Murid' : 'Wali kelas'); ?> ·
                <strong><?php echo e($siswa->nama_lengkap); ?></strong> · Sem. <?php echo e(ucfirst($semester)); ?> <?php echo e($tahunAjaran); ?>

            </div>
            <div class="sf-actions">
                <a href="<?php echo e($isWaliMurid
                    ? route('raport-wali-kelas.index')
                    : route('raport-wali-kelas.index') .
                        '?kelas_id=' .
                        $kelasId .
                        '&semester=' .
                        $semester .
                        '&tahun_ajaran=' .
                        $tahunAjaran); ?>"
                    class="btn btn-ghost">
                    <svg viewBox="0 0 24 24">
                        <polyline points="15 18 9 12 15 6" />
                    </svg>
                    Kembali
                </a>
                <a href="<?php echo e(route('raport-wali-kelas.cetak', $siswa->id)); ?>?semester=<?php echo e($semester); ?>&tahun_ajaran=<?php echo e($tahunAjaran); ?>"
                    target="_blank" class="btn btn-cetak">
                    <svg viewBox="0 0 24 24">
                        <polyline points="6 9 6 2 18 2 18 9" />
                        <path d="M6 18H4a2 2 0 01-2-2v-5a2 2 0 012-2h16a2 2 0 012 2v5a2 2 0 01-2 2h-2" />
                        <rect x="6" y="14" width="12" height="8" />
                    </svg>
                    Cetak Rapor
                </a>
                <?php if(!$isWaliMurid): ?>
                    <button type="submit" form="catatanForm" class="btn btn-save">
                        <svg viewBox="0 0 24 24">
                            <path d="M19 21H5a2 2 0 01-2-2V5a2 2 0 012-2h11l5 5v11a2 2 0 01-2 2z" />
                            <polyline points="17 21 17 13 7 13 7 21" />
                            <polyline points="7 3 7 8 15 8" />
                        </svg>
                        Simpan Catatan
                    </button>
                <?php endif; ?>
            </div>
        </div>

        <script>
            function styleStatus(sel) {
                sel.className = 'fg-select';
                if (sel.value === 'naik') sel.classList.add('status-naik');
                if (sel.value === 'tinggal') sel.classList.add('status-tinggal');
                if (sel.value === 'pending') sel.classList.add('status-pending');
            }
            <?php if(!$isWaliMurid): ?>
                styleStatus(document.getElementById('statusSel'));
            <?php endif; ?>

            // ══ SIKAP TABLE ══
            const sikapDefault = [{
                    dimensi: 'Beriman, bertakwa kepada Tuhan Yang Maha Esa, dan Berakhlak Mulia',
                    penjelasan: ''
                },
                {
                    dimensi: 'Bernalar Kritis',
                    penjelasan: ''
                },
                {
                    dimensi: 'Mandiri',
                    penjelasan: ''
                },
                {
                    dimensi: 'Berkebinekaan Global',
                    penjelasan: ''
                },
                {
                    dimensi: 'Perkembangan Dimensi Kreatif',
                    penjelasan: ''
                },
                {
                    dimensi: 'Bergotong royong',
                    penjelasan: ''
                },
            ];

            let sikapData = sikapDefault;

            <?php if(!$isWaliMurid): ?>
                try {
                    const raw = <?php echo json_encode(old('catatan_perilaku', $catatan->catatan_perilaku ?? ''), 512) ?>;
                    if (raw && raw.trim().startsWith('[')) {
                        const parsed = JSON.parse(raw);
                        if (Array.isArray(parsed) && parsed.length > 0) sikapData = parsed;
                    }
                } catch (e) {}
            <?php endif; ?>

            function escHtml(str) {
                return String(str ?? '')
                    .replace(/&/g, '&amp;')
                    .replace(/"/g, '&quot;')
                    .replace(/</g, '&lt;')
                    .replace(/>/g, '&gt;');
            }

            function sikapSyncInput() {
                document.getElementById('sikapJsonInput').value = JSON.stringify(sikapData);
            }

            function sikapUpdate(idx, field, val) {
                sikapData[idx][field] = val;
                sikapSyncInput();
            }

            function sikapHapusBaris(idx) {
                if (sikapData.length <= 1) {
                    alert('Minimal harus ada 1 baris.');
                    return;
                }
                sikapData.splice(idx, 1);
                sikapRenderAll();
            }

            function sikapTambahBaris() {
                sikapData.push({
                    dimensi: '',
                    penjelasan: ''
                });
                sikapRenderAll();
                const rows = document.querySelectorAll('#sikapTbody tr');
                const lastInput = rows[rows.length - 1]?.querySelector('input');
                lastInput?.focus();
            }

            function sikapRenderRow(row, idx) {
                const tbody = document.getElementById('sikapTbody');
                const tr = document.createElement('tr');
                tr.style.borderTop = idx === 0 ? 'none' : '1px solid #f3f4f6';
                tr.dataset.idx = idx;
                tr.innerHTML = `
                    <td style="padding:6px 8px;vertical-align:top;">
                        <input type="text"
                            value="${escHtml(row.dimensi)}"
                            placeholder="Dimensi sikap..."
                            oninput="sikapUpdate(${idx},'dimensi',this.value)"
                            style="width:100%;padding:5px 8px;border:1.5px solid #e0e7ff;border-radius:7px;
                                   font-size:.78rem;font-family:inherit;color:#1e1b4b;background:#f9fafb;outline:none;">
                    </td>
                    <td style="padding:6px 8px;vertical-align:top;">
                        <textarea
                            placeholder="Penjelasan capaian..."
                            oninput="sikapUpdate(${idx},'penjelasan',this.value)"
                            rows="2"
                            style="width:100%;padding:5px 8px;border:1.5px solid #e0e7ff;border-radius:7px;
                                   font-size:.78rem;font-family:inherit;color:#374151;background:#f9fafb;
                                   outline:none;resize:vertical;line-height:1.5;">${escHtml(row.penjelasan)}</textarea>
                    </td>
                    <td style="padding:6px 8px;vertical-align:top;text-align:center;">
                        <button type="button" onclick="sikapHapusBaris(${idx})"
                            style="width:26px;height:26px;border:none;background:#fee2e2;color:#ef4444;
                                   border-radius:7px;cursor:pointer;display:flex;align-items:center;
                                   justify-content:center;transition:background .15s;"
                            onmouseover="this.style.background='#fecaca'"
                            onmouseout="this.style.background='#fee2e2'"
                            title="Hapus baris ini">
                            <svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                                <polyline points="3 6 5 6 21 6"/>
                                <path d="M19 6l-1 14a2 2 0 01-2 2H8a2 2 0 01-2-2L5 6"/>
                                <path d="M10 11v6M14 11v6"/>
                            </svg>
                        </button>
                    </td>
                `;
                tbody.appendChild(tr);
            }

            function sikapRenderAll() {
                const tbody = document.getElementById('sikapTbody');
                tbody.innerHTML = '';
                sikapData.forEach((row, idx) => sikapRenderRow(row, idx));
                sikapSyncInput();
            }

            <?php if(!$isWaliMurid): ?>
                sikapRenderAll();
            <?php endif; ?>
        </script>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('Layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\siakad\resources\views/showraportwalikelas.blade.php ENDPATH**/ ?>