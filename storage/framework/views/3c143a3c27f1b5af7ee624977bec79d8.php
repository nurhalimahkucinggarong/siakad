

<?php $__env->startSection('title', 'Input Nilai'); ?>

<?php $__env->startSection('content'); ?>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');

        :root {
            --indigo: #6366f1;
            --indigo-d: #4338ca;
            --indigo-l: #eef2ff;
            --blue: #3b82f6;
            --ink: #1e1b4b;
            --ink-2: #4b5563;
            --ink-3: #9ca3af;
            --surface: #f0f4ff;
            --white: #fff;
            --border: #e0e7ff;
            --emerald: #10b981;
            --amber: #f59e0b;
            --red: #ef4444;
        }

        .page {
            font-family: 'Plus Jakarta Sans', sans-serif;
            min-height: 100vh;
            background: var(--surface);
            padding: 28px 24px 56px;
        }

        .eyebrow {
            font-size: .68rem;
            font-weight: 700;
            letter-spacing: .14em;
            text-transform: uppercase;
            color: var(--indigo);
            margin-bottom: 4px;
        }

        .page-title {
            font-size: 1.9rem;
            font-weight: 800;
            color: var(--ink);
            margin: 0 0 8px;
        }

        .title-bar {
            width: 44px;
            height: 4px;
            background: linear-gradient(90deg, #6366f1, #3b82f6);
            border-radius: 4px;
            margin-bottom: 20px;
        }

        .info-panel {
            background: var(--white);
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 16px 22px;
            margin-bottom: 18px;
            display: flex;
            align-items: center;
            gap: 20px;
            flex-wrap: wrap;
            box-shadow: 0 2px 8px rgba(99, 102, 241, .05);
        }

        .info-chip {
            display: flex;
            flex-direction: column;
            gap: 2px;
        }

        .ic-label {
            font-size: .62rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .06em;
            color: var(--ink-3);
        }

        .ic-val {
            font-size: .88rem;
            font-weight: 700;
            color: var(--ink);
        }

        .info-div {
            width: 1px;
            height: 30px;
            background: var(--border);
            flex-shrink: 0;
        }

        .toolbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 10px;
            margin-bottom: 16px;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 9px 18px;
            border-radius: 10px;
            font-size: .8rem;
            font-weight: 700;
            font-family: inherit;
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
        }

        .btn-ghost {
            background: var(--white);
            color: var(--ink-2);
            border: 1.5px solid var(--border);
        }

        .btn-ghost:hover {
            background: #f9fafb;
        }

        .btn-back {
            background: var(--white);
            color: var(--indigo);
            border: 1.5px solid var(--border);
        }

        .btn-back:hover {
            background: var(--indigo-l);
        }

        .pem-sel-wrap {
            display: flex;
            align-items: center;
            gap: 8px;
            background: var(--white);
            border: 1px solid var(--border);
            border-radius: 10px;
            padding: 7px 14px;
            font-size: .8rem;
            font-weight: 600;
            color: var(--ink-2);
        }

        .pem-sel {
            border: none;
            outline: none;
            font-family: inherit;
            font-size: .8rem;
            font-weight: 700;
            color: var(--indigo);
            background: transparent;
            cursor: pointer;
        }

        .search-wrap {
            position: relative;
        }

        .search-wrap svg {
            position: absolute;
            left: 11px;
            top: 50%;
            transform: translateY(-50%);
            width: 14px;
            height: 14px;
            stroke: var(--ink-3);
            fill: none;
            stroke-width: 2;
        }

        .search-input {
            padding: 8px 14px 8px 32px;
            border: 1.5px solid var(--border);
            border-radius: 10px;
            font-size: .8rem;
            font-family: inherit;
            background: #f9fafb;
            outline: none;
            width: 200px;
            transition: border-color .2s;
        }

        .search-input:focus {
            border-color: var(--indigo);
        }

        .table-panel {
            background: var(--white);
            border: 1px solid var(--border);
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(99, 102, 241, .05);
        }

        .table-scroll {
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }

        .nilai-table {
            width: 100%;
            border-collapse: collapse;
            min-width: 900px;
        }

        .nilai-table thead tr.head-main th {
            background: linear-gradient(135deg, #1e1b4b, #312e81);
            color: white;
            font-size: .68rem;
            font-weight: 700;
            letter-spacing: .04em;
            text-transform: uppercase;
            padding: 13px 10px;
            text-align: center;
            border-right: 1px solid rgba(255, 255, 255, .1);
            white-space: nowrap;
        }

        .nilai-table thead tr.head-main th.th-left {
            text-align: left;
            padding-left: 14px;
        }

        .nilai-table thead tr.head-main th.th-group {
            border-bottom: 1px solid rgba(255, 255, 255, .15);
        }

        .nilai-table thead tr.head-sub th {
            background: #eef2ff;
            color: #3730a3;
            font-size: .68rem;
            font-weight: 800;
            padding: 8px 10px;
            text-align: center;
            border-right: 1px solid var(--border);
            border-bottom: 2px solid #c7d2fe;
            white-space: nowrap;
        }

        .nilai-table tbody td {
            padding: 0;
            border-bottom: 1px solid #f3f4f6;
            border-right: 1px solid #f3f4f6;
            vertical-align: middle;
            text-align: center;
            font-size: .82rem;
            color: var(--ink-2);
        }

        .nilai-table tbody td.td-pad {
            padding: 10px 14px;
            text-align: left;
        }

        .nilai-table tbody td.td-no {
            padding: 10px 8px;
            font-weight: 700;
            color: var(--ink-3);
            font-size: .76rem;
        }

        .nilai-table tbody tr:last-child td {
            border-bottom: none;
        }

        .nilai-table tbody tr:hover td {
            background: #fafafe;
        }

        .nilai-input {
            width: 100%;
            padding: 10px 6px;
            border: none;
            outline: none;
            font-size: .83rem;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-weight: 600;
            color: var(--ink);
            background: transparent;
            text-align: center;
            transition: background .15s;
        }

        .nilai-input:focus {
            background: #ede9fe;
            color: var(--indigo-d);
        }

        .nilai-input:disabled {
            opacity: .6;
            cursor: not-allowed;
            background: #f3f4f6;
        }

        .nilai-input::-webkit-inner-spin-button,
        .nilai-input::-webkit-outer-spin-button {
            -webkit-appearance: none;
        }

        .td-rata {
            font-weight: 700;
            color: var(--indigo);
            background: var(--indigo-l);
            padding: 10px 8px !important;
        }

        .td-akhir {
            font-weight: 800;
            font-size: .88rem !important;
            padding: 10px 8px !important;
        }

        .td-lulus {
            color: #059669;
            background: #d1fae5;
        }

        .td-cukup {
            color: #b45309;
            background: #fef3c7;
        }

        .td-kurang {
            color: #dc2626;
            background: #fee2e2;
        }

        .siswa-name {
            font-weight: 600;
            color: var(--ink);
            font-size: .84rem;
        }

        .siswa-sub {
            font-size: .7rem;
            color: var(--ink-3);
        }

        .simpan-bar {
            background: var(--white);
            border: 1px solid var(--border);
            border-radius: 14px;
            padding: 14px 20px;
            margin-top: 16px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
        }

        .simpan-info {
            font-size: .78rem;
            color: var(--ink-3);
            line-height: 1.7;
        }

        .simpan-info strong {
            color: var(--indigo);
        }

        .alert-success {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 12px 16px;
            background: #ecfdf5;
            border: 1px solid #6ee7b7;
            border-radius: 12px;
            margin-bottom: 16px;
            font-size: .82rem;
            font-weight: 600;
            color: #065f46;
        }

        .readonly-banner {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 12px 16px;
            background: #eef2ff;
            border: 1px solid #c7d2fe;
            border-radius: 12px;
            margin-bottom: 16px;
            font-size: .82rem;
            font-weight: 600;
            color: #4338ca;
        }
    </style>

    <div class="page">

        
        <div
            style="display:flex;align-items:flex-start;justify-content:space-between;flex-wrap:wrap;gap:12px;margin-bottom:4px;">
            <div>
                <div class="eyebrow">Sistem Informasi Akademik</div>
                <h1 class="page-title">Input Nilai</h1>
                <div class="title-bar"></div>
            </div>
            <a href="<?php echo e(route('raport.guru.index')); ?>" class="btn btn-back" style="margin-top:8px;">
                <svg viewBox="0 0 24 24">
                    <path d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                Kembali
            </a>
        </div>

        <?php if(session('success')): ?>
            <div class="alert-success">
                <svg style="width:16px;height:16px;stroke:currentColor;fill:none;stroke-width:2;" viewBox="0 0 24 24">
                    <path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <?php echo e(session('success')); ?>

            </div>
        <?php endif; ?>

        
        <?php
            $canEdit = auth()->user()->hasRole('guru');
            $readOnly = !$canEdit;

            $readOnlyLabel = match (true) {
                auth()->user()->hasRole('kepala_sekolah') => 'Kepala Sekolah',
                auth()->user()->hasRole('admin') => 'Admin',
                auth()->user()->hasRole('wali_kelas') => 'Wali Kelas',
                default => 'Viewer',
            };
        ?>

        
        <?php if($readOnly): ?>
            <div class="readonly-banner">
                <svg style="width:16px;height:16px;stroke:currentColor;fill:none;stroke-width:2;flex-shrink:0;"
                    viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                Anda masuk sebagai <strong>&nbsp;<?php echo e($readOnlyLabel); ?>&nbsp;</strong>
                — hanya dapat melihat data nilai, tidak dapat mengubah.
            </div>
        <?php endif; ?>

        
        <div class="info-panel">
            <div class="info-chip">
                <span class="ic-label">Kelas</span>
                <span class="ic-val"><?php echo e($pembelajaran->kelas->nama_kelas ?? '-'); ?></span>
            </div>
            <div class="info-div"></div>
            <div class="info-chip">
                <span class="ic-label">Mata Pelajaran</span>
                <span class="ic-val"><?php echo e($pembelajaran->mataPelajaran->nama_mapel ?? '-'); ?></span>
            </div>
            <div class="info-div"></div>
            <div class="info-chip">
                <span class="ic-label">Guru</span>
                <span class="ic-val"><?php echo e($pembelajaran->guru->nama ?? '-'); ?></span>
            </div>
            <div class="info-div"></div>
            <div class="info-chip">
                <span class="ic-label">Semester</span>
                <span class="ic-val"><?php echo e(ucfirst($semester)); ?></span>
            </div>
            <div class="info-div"></div>
            <div class="info-chip">
                <span class="ic-label">Jumlah Siswa</span>
                <span class="ic-val"><?php echo e($siswas->count()); ?> siswa</span>
            </div>
        </div>

        
        <div class="toolbar">
            <form method="GET" action="<?php echo e(route('raport.guru.input', $pembelajaran->id)); ?>" id="formPertemuan">
                <div class="pem-sel-wrap">
                    <svg style="width:14px;height:14px;stroke:var(--indigo);fill:none;stroke-width:2;" viewBox="0 0 24 24">
                        <rect x="3" y="4" width="18" height="18" rx="2" />
                        <path d="M16 2v4M8 2v4M3 10h18" />
                    </svg>
                    Jumlah Pertemuan:
                    <select class="pem-sel" name="pertemuan" onchange="document.getElementById('formPertemuan').submit()">
                        <?php $__currentLoopData = [3, 4, 5, 6, 8, 10, 12]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($p); ?>" <?php echo e($jmlPertemuan == $p ? 'selected' : ''); ?>>
                                <?php echo e($p); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
            </form>

            <div style="display:flex;align-items:center;gap:10px;">
                <div class="search-wrap">
                    <svg viewBox="0 0 24 24">
                        <circle cx="11" cy="11" r="8" />
                        <path d="M21 21l-4.35-4.35" />
                    </svg>
                    <input type="text" class="search-input" placeholder="Cari nama siswa..."
                        oninput="filterSiswa(this.value)">
                </div>

                
                <a href="<?php echo e(route('raport.guru.nilaiguru_pdf', ['id' => $pembelajaran->id, 'pertemuan' => $jmlPertemuan, 'semester' => $semester])); ?>"
                    target="_blank" class="btn"
                    style="background:linear-gradient(135deg,#ef4444,#dc2626);color:#fff;
                          box-shadow:0 4px 12px rgba(239,68,68,.35);gap:7px;">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
                        <polyline points="14 2 14 8 20 8" />
                        <line x1="16" y1="13" x2="8" y2="13" />
                        <line x1="16" y1="17" x2="8" y2="17" />
                        <polyline points="10 9 9 9 8 9" />
                    </svg>
                    Export PDF
                </a>
            </div>
        </div>

        
        <?php if($siswas->isEmpty()): ?>
            <div class="table-panel" style="padding:56px 20px;text-align:center;color:var(--ink-3);">
                <svg width="48" height="48" fill="none" stroke="#c7d2fe" viewBox="0 0 24 24" stroke-width="1.25"
                    style="display:block;margin:0 auto 14px;">
                    <path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2" />
                    <circle cx="9" cy="7" r="4" />
                </svg>
                <p style="font-size:.84rem;">Kelas ini belum memiliki siswa.</p>
            </div>
        <?php else: ?>
            <form method="POST" action="<?php echo e(route('raport.guru.simpan')); ?>">
                <?php echo csrf_field(); ?>
                <input type="hidden" name="pembelajaran_id" value="<?php echo e($pembelajaran->id); ?>">

                <div class="table-panel">
                    <div class="table-scroll">
                        <table class="nilai-table">
                            <thead>
                                <tr class="head-main">
                                    <th rowspan="2" style="min-width:36px;">No</th>
                                    <th rowspan="2" class="th-left" style="min-width:100px;">NIS</th>
                                    <th rowspan="2" class="th-left" style="min-width:180px;">Nama Siswa</th>
                                    <th colspan="<?php echo e($jmlPertemuan); ?>" class="th-group">Nilai Tugas / Pertemuan</th>
                                    <th rowspan="2" style="min-width:100px;">Rata Tugas</th>
                                    <th rowspan="2" style="min-width:80px;">UTS</th>
                                    <th rowspan="2" style="min-width:80px;">PAS</th>
                                    <th rowspan="2" style="min-width:90px;">Nilai Akhir</th>
                                </tr>
                                <tr class="head-sub">
                                    <?php for($p = 1; $p <= $jmlPertemuan; $p++): ?>
                                        <th style="min-width:65px;">P-<?php echo e($p); ?></th>
                                    <?php endfor; ?>
                                </tr>
                            </thead>
                            <tbody id="tabelBody">
                                <?php $__currentLoopData = $siswas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <?php
                                        $n = $nilaiMap[$s->id] ?? null;
                                        $pertemuan = $n ? $n->nilai_pertemuan ?? [] : [];
                                        $vals = array_filter($pertemuan, fn($v) => $v !== null && $v !== '');
                                        $rataP = count($vals) ? round(array_sum($vals) / count($vals), 1) : null;
                                        $uts = $n ? $n->nilai_uts : null;
                                        $pas = $n ? $n->nilai_pas : null;
                                        $akhir =
                                            $rataP !== null || $uts || $pas
                                                ? round(($rataP ?? 0) * 0.4 + ($uts ?? 0) * 0.3 + ($pas ?? 0) * 0.3, 1)
                                                : null;
                                        $kelasA =
                                            $akhir === null
                                                ? ''
                                                : ($akhir >= 75
                                                    ? 'td-lulus'
                                                    : ($akhir >= 60
                                                        ? 'td-cukup'
                                                        : 'td-kurang'));
                                    ?>
                                    <tr class="siswa-row" data-nama="<?php echo e(strtolower($s->nama_lengkap)); ?>">
                                        <td class="td-no"><?php echo e($i + 1); ?></td>
                                        <td class="td-pad"><span class="siswa-sub"><?php echo e($s->niss); ?></span></td>
                                        <td class="td-pad">
                                            <div class="siswa-name"><?php echo e($s->nama_lengkap); ?></div>
                                        </td>

                                        <?php for($p = 1; $p <= $jmlPertemuan; $p++): ?>
                                            <td>
                                                <input type="number" class="nilai-input pt-inp"
                                                    <?php if($canEdit): ?> name="nilai[<?php echo e($s->id); ?>][pertemuan][<?php echo e($p); ?>]" <?php endif; ?>
                                                    min="0" max="100" step="0.1"
                                                    value="<?php echo e($pertemuan[$p] ?? ''); ?>" placeholder="—"
                                                    oninput="hitung(<?php echo e($i); ?>)" data-row="<?php echo e($i); ?>"
                                                    <?php if($readOnly): ?> disabled <?php endif; ?>>
                                            </td>
                                        <?php endfor; ?>

                                        <td class="td-rata" id="rata-<?php echo e($i); ?>"><?php echo e($rataP ?? '—'); ?></td>

                                        <td>
                                            <input type="number" class="nilai-input uts-inp"
                                                <?php if($canEdit): ?> name="nilai[<?php echo e($s->id); ?>][uts]" <?php endif; ?>
                                                min="0" max="100" step="0.1"
                                                value="<?php echo e($uts ?? ''); ?>" placeholder="—"
                                                oninput="hitung(<?php echo e($i); ?>)" data-row="<?php echo e($i); ?>"
                                                <?php if($readOnly): ?> disabled <?php endif; ?>>
                                        </td>

                                        <td>
                                            <input type="number" class="nilai-input pas-inp"
                                                <?php if($canEdit): ?> name="nilai[<?php echo e($s->id); ?>][pas]" <?php endif; ?>
                                                min="0" max="100" step="0.1"
                                                value="<?php echo e($pas ?? ''); ?>" placeholder="—"
                                                oninput="hitung(<?php echo e($i); ?>)" data-row="<?php echo e($i); ?>"
                                                <?php if($readOnly): ?> disabled <?php endif; ?>>
                                        </td>

                                        <td class="td-akhir <?php echo e($kelasA); ?>" id="akhir-<?php echo e($i); ?>">
                                            <?php echo e($akhir ?? '—'); ?>

                                        </td>
                                    </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                
                <div class="simpan-bar">
                    <div class="simpan-info">
                        Formula: <strong>Tugas × 40%</strong> + <strong>UTS × 30%</strong> + <strong>PAS × 30%</strong>
                        &nbsp;·&nbsp; KKM: <strong>75</strong> &nbsp;·&nbsp;
                        <span style="color:#059669;font-weight:700;">■</span> Lulus (≥75) &nbsp;
                        <span style="color:#b45309;font-weight:700;">■</span> Cukup (60–74) &nbsp;
                        <span style="color:#dc2626;font-weight:700;">■</span> Kurang (&lt;60)
                    </div>
                    <div style="display:flex;gap:10px;">
                        <?php if($canEdit): ?>
                            <button type="reset" class="btn btn-ghost">Reset</button>
                            <button type="submit" class="btn btn-primary">
                                <svg viewBox="0 0 24 24">
                                    <path d="M19 21H5a2 2 0 01-2-2V5a2 2 0 012-2h11l5 5v11a2 2 0 01-2 2z" />
                                    <polyline points="17 21 17 13 7 13 7 21" />
                                    <polyline points="7 3 7 8 15 8" />
                                </svg>
                                Simpan Nilai
                            </button>
                        <?php endif; ?>
                    </div>
                </div>
            </form>
        <?php endif; ?>

    </div>

    <script>
        function hitung(row) {
            const ptInputs = document.querySelectorAll(`.pt-inp[data-row="${row}"]`);
            let sum = 0,
                cnt = 0;
            ptInputs.forEach(el => {
                const v = parseFloat(el.value);
                if (!isNaN(v)) {
                    sum += v;
                    cnt++;
                }
            });
            const rata = cnt > 0 ? parseFloat((sum / cnt).toFixed(1)) : null;
            document.getElementById(`rata-${row}`).textContent = rata !== null ? rata : '—';

            const uts = parseFloat(document.querySelector(`.uts-inp[data-row="${row}"]`)?.value) || 0;
            const pas = parseFloat(document.querySelector(`.pas-inp[data-row="${row}"]`)?.value) || 0;
            const akhirEl = document.getElementById(`akhir-${row}`);

            if (rata !== null || uts || pas) {
                const akhir = parseFloat(((rata ?? 0) * 0.4 + uts * 0.3 + pas * 0.3).toFixed(1));
                akhirEl.textContent = akhir;
                akhirEl.className = 'td-akhir ' + (akhir >= 75 ? 'td-lulus' : akhir >= 60 ? 'td-cukup' : 'td-kurang');
            } else {
                akhirEl.textContent = '—';
                akhirEl.className = 'td-akhir';
            }
        }

        function filterSiswa(q) {
            q = q.toLowerCase();
            document.querySelectorAll('.siswa-row').forEach(r => {
                r.style.display = r.dataset.nama.includes(q) ? '' : 'none';
            });
        }
    </script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('Layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\siakad\resources\views/inputnilai.blade.php ENDPATH**/ ?>