

<?php $__env->startSection('title', 'Rekap Absensi Guru'); ?>
<?php $__env->startSection('content'); ?>
    <?php $__env->startPush('head'); ?>
        
        <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
    <?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');

        .abs-wrap {
            font-family: 'Plus Jakarta Sans', sans-serif;
            min-height: 100vh;
            background: #f0f4ff;
            padding: 28px 24px 48px;
        }

        .abs-tabs {
            display: flex;
            gap: 6px;
            background: white;
            border: 1px solid #e5e7eb;
            padding: 6px;
            border-radius: 16px;
            margin-bottom: 24px;
            width: fit-content;
            box-shadow: 0 2px 8px rgba(0, 0, 0, .04);
            flex-wrap: wrap;
        }

        .abs-tab {
            padding: 8px 18px;
            border-radius: 10px;
            font-size: .82rem;
            font-weight: 600;
            text-decoration: none;
            transition: all .2s;
            color: #6b7280;
            white-space: nowrap;
        }

        .abs-tab:hover {
            background: #f3f4f6;
            color: #374151;
        }

        .abs-tab.active {
            background: linear-gradient(135deg, #6366f1, #3b82f6);
            color: white;
            box-shadow: 0 4px 10px rgba(99, 102, 241, .3);
        }

        .filter-card {
            background: white;
            border: 1px solid #e5e7eb;
            border-radius: 16px;
            padding: 16px 20px;
            margin-bottom: 20px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, .04);
        }

        .filter-label {
            display: block;
            font-size: .68rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .07em;
            color: #9ca3af;
            margin-bottom: 6px;
        }

        .filter-input,
        .filter-select {
            font-family: 'Plus Jakarta Sans', sans-serif;
            border: 1.5px solid #e5e7eb;
            border-radius: 10px;
            padding: 8px 14px;
            font-size: .82rem;
            font-weight: 500;
            color: #111827;
            background: #f9fafb;
            outline: none;
            transition: border-color .15s;
        }

        .filter-input:focus,
        .filter-select:focus {
            border-color: #6366f1;
            box-shadow: 0 0 0 3px rgba(99, 102, 241, .1);
            background: white;
        }

        .btn-filter {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            background: linear-gradient(135deg, #6366f1, #3b82f6);
            color: white;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: .82rem;
            font-weight: 700;
            padding: 9px 18px;
            border-radius: 10px;
            border: none;
            cursor: pointer;
            align-self: flex-end;
        }

        .btn-export {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: .82rem;
            font-weight: 700;
            padding: 9px 18px;
            border-radius: 10px;
            border: none;
            cursor: pointer;
            text-decoration: none;
            transition: opacity .2s;
        }

        .btn-excel {
            background: linear-gradient(135deg, #10b981, #059669);
            color: white;
        }

        .btn-pdf {
            background: linear-gradient(135deg, #ef4444, #dc2626);
            color: white;
        }

        .btn-export:hover {
            opacity: .88;
        }

        .card {
            background: white;
            border-radius: 20px;
            border: 1px solid #e5e7eb;
            box-shadow: 0 2px 8px rgba(0, 0, 0, .05);
            overflow: hidden;
            margin-bottom: 20px;
        }

        .card-head {
            padding: 18px 22px;
            border-bottom: 1px solid #f3f4f6;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 10px;
        }

        .card-title {
            font-size: .9rem;
            font-weight: 700;
            color: #1e1b4b;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .card-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: linear-gradient(135deg, #6366f1, #3b82f6);
            flex-shrink: 0;
        }

        .chart-wrap {
            padding: 20px 22px;
        }

        .rekap-table {
            width: 100%;
            border-collapse: collapse;
        }

        .rekap-table th {
            padding: 10px 16px;
            font-size: .68rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .07em;
            color: #9ca3af;
            background: #f9fafb;
            border-bottom: 1px solid #f3f4f6;
            text-align: left;
        }

        .rekap-table td {
            padding: 12px 16px;
            border-bottom: 1px solid #f9fafb;
            font-size: .84rem;
            color: #374151;
        }

        .rekap-table tbody tr:hover td {
            background: #f5f3ff;
        }

        .rekap-table tbody tr:last-child td {
            border-bottom: none;
        }

        .avatar-circle {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: .7rem;
            font-weight: 700;
            flex-shrink: 0;
        }

        .pct-bar-wrap {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .pct-bar-bg {
            flex: 1;
            height: 6px;
            background: #f3f4f6;
            border-radius: 4px;
            overflow: hidden;
            min-width: 60px;
        }

        .pct-bar-fill {
            height: 100%;
            border-radius: 4px;
            transition: width .3s;
        }

        .badge-status {
            display: inline-block;
            font-size: .7rem;
            font-weight: 700;
            padding: 2px 8px;
            border-radius: 10px;
        }

        .bs-hadir {
            background: #ecfdf5;
            color: #059669;
        }

        .bs-sakit {
            background: #fffbeb;
            color: #d97706;
        }

        .bs-izin {
            background: #eef2ff;
            color: #6366f1;
        }

        .bs-alpha {
            background: #fef2f2;
            color: #dc2626;
        }

        .detail-card {
            background: #f9fafb;
            border: 1px solid #e5e7eb;
            border-radius: 14px;
            margin: 0 22px 22px;
            padding: 16px 20px;
        }

        .detail-title {
            font-size: .82rem;
            font-weight: 700;
            color: #374151;
            margin-bottom: 12px;
        }

        .detail-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(100px, 1fr));
            gap: 6px;
        }

        .detail-day {
            background: white;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            padding: 8px;
            text-align: center;
        }

        .detail-day-num {
            font-size: .85rem;
            font-weight: 700;
            color: #374151;
        }

        .detail-day-status {
            font-size: .65rem;
            font-weight: 700;
            margin-top: 2px;
        }

        .empty-state {
            text-align: center;
            padding: 56px 16px;
            color: #9ca3af;
        }
    </style>

    <div class="abs-wrap">

        
        <div class="mb-6">
            <p
                style="font-size:.72rem;font-weight:700;letter-spacing:.12em;text-transform:uppercase;color:#6366f1;margin-bottom:4px;">
                Sistem Informasi Akademik
            </p>
            <h1 style="font-size:1.9rem;font-weight:800;color:#1e1b4b;line-height:1.15;">Rekap Absensi Guru</h1>
            <div
                style="width:44px;height:4px;background:linear-gradient(90deg,#6366f1,#3b82f6);border-radius:4px;margin-top:8px;">
            </div>
        </div>


        
        <div class="filter-card">
            <form method="GET" action="<?php echo e(route('absensi.guru.rekap')); ?>"
                style="display:flex;flex-wrap:wrap;gap:16px;align-items:flex-end;">
                <div>
                    <label class="filter-label">Bulan</label>
                    <select name="bulan" class="filter-select">
                        <?php for($m = 1; $m <= 12; $m++): ?>
                            <option value="<?php echo e($m); ?>" <?php echo e($m == $bulan ? 'selected' : ''); ?>>
                                <?php echo e(\Carbon\Carbon::create(null, $m)->translatedFormat('F')); ?>

                            </option>
                        <?php endfor; ?>
                    </select>
                </div>
                <div>
                    <label class="filter-label">Tahun</label>
                    <select name="tahun" class="filter-select">
                        <?php for($y = now()->year - 2; $y <= now()->year + 1; $y++): ?>
                            <option value="<?php echo e($y); ?>" <?php echo e($y == $tahun ? 'selected' : ''); ?>><?php echo e($y); ?>

                            </option>
                        <?php endfor; ?>
                    </select>
                </div>

                
                <div style="display:flex;flex-direction:column;gap:6px;">
                    <label class="filter-label">Detail Guru</label>
                    <div style="display:flex;align-items:center;gap:8px;">
                        <select name="guru_id" class="filter-select">
                            <option value="">-- Semua Guru --</option>
                            <?php $__currentLoopData = $daftarGuru; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $g): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($g->id); ?>" <?php echo e($g->id == $guruFilter ? 'selected' : ''); ?>>
                                    <?php echo e($g->nama); ?>

                                </option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                        <a href="<?php echo e(route('absensi.guru.index')); ?>"
                            style="display:inline-flex;align-items:center;gap:6px;background:linear-gradient(135deg,#6366f1,#8b5cf6);color:white;font-family:'Plus Jakarta Sans',sans-serif;font-size:.82rem;font-weight:700;padding:9px 14px;border-radius:10px;text-decoration:none;white-space:nowrap;box-shadow:0 4px 10px rgba(99,102,241,.25);transition:opacity .2s;"
                            onmouseover="this.style.opacity='.85'" onmouseout="this.style.opacity='1'">
                            👨‍🏫 Input Absensi
                        </a>
                    </div>
                </div>

                <button type="submit" class="btn-filter">
                    <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                        stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                    Tampilkan
                </button>

                
                <a href="<?php echo e(route('absensi.guru.export.excel', ['bulan' => $bulan, 'tahun' => $tahun])); ?>"
                    class="btn-export btn-excel">
                    <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                        stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    Excel
                </a>
                <a href="<?php echo e(route('absensi.guru.export.pdf', ['bulan' => $bulan, 'tahun' => $tahun])); ?>"
                    class="btn-export btn-pdf">
                    <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                        stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
                    </svg>
                    PDF
                </a>
            </form>
        </div>




        
        <?php if($guruFilter && $detailHarian && $detailHarian->isNotEmpty()): ?>
            <?php $namaGuru = $detailHarian->first()->guru->nama; ?>
            <div class="card">
                <div class="card-head">
                    <div class="card-title">
                        <div class="card-dot"></div>
                        Riwayat Harian — <?php echo e($namaGuru); ?> (<?php echo e($namaBulan); ?>)
                    </div>
                </div>
                <div class="detail-card" style="margin:16px 22px;">
                    <div class="detail-grid">
                        <?php $__currentLoopData = $detailHarian; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $abs): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <?php
                                $cls = [
                                    'Hadir' => 'bs-hadir',
                                    'Sakit' => 'bs-sakit',
                                    'Izin' => 'bs-izin',
                                    'Alpha' => 'bs-alpha',
                                ][$abs->status];
                            ?>
                            <div class="detail-day">
                                <div class="detail-day-num"><?php echo e($abs->tanggal->format('d')); ?></div>
                                <div class="detail-day-status badge-status <?php echo e($cls); ?>"><?php echo e($abs->status); ?></div>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                </div>
            </div>
        <?php endif; ?>

        
        <div class="card">
            <div class="card-head">
                <div class="card-title">
                    <div class="card-dot"></div>
                    Rekap Bulanan — <?php echo e($namaBulan); ?>

                </div>
                <span style="font-size:.75rem;color:#9ca3af;"><?php echo e(count($rekap)); ?> guru</span>
            </div>

            <?php if(empty($rekap)): ?>
                <div class="empty-state">
                    <svg width="40" height="40" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                        stroke-width="1.5">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                    </svg>
                    <p style="font-weight:700;font-size:.875rem;margin-top:10px;">Belum ada data absensi untuk bulan ini</p>
                </div>
            <?php else: ?>
                <div style="overflow-x:auto;">
                    <table class="rekap-table">
                        <thead>
                            <tr>
                                <th style="width:36px">#</th>
                                <th>Nama Guru</th>
                                <th>Mata Pelajaran</th>
                                <th style="text-align:center">Hadir</th>
                                <th style="text-align:center">Sakit</th>
                                <th style="text-align:center">Izin</th>
                                <th style="text-align:center">Alpha</th>
                                <th style="text-align:center">Total</th>
                                <th>% Kehadiran</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__currentLoopData = $rekap; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php
                                    $pct = $item['total'] > 0 ? round(($item['Hadir'] / $item['total']) * 100) : 0;
                                    $barColor = $pct >= 90 ? '#10b981' : ($pct >= 75 ? '#f59e0b' : '#ef4444');
                                ?>
                                <tr>
                                    <td style="color:#d1d5db;font-weight:700;"><?php echo e($i + 1); ?></td>
                                    <td>
                                        <div style="display:flex;align-items:center;gap:10px;">
                                            <div class="avatar-circle"
                                                style="background:<?php echo e(['linear-gradient(135deg,#6366f1,#8b5cf6)', 'linear-gradient(135deg,#10b981,#0d9488)', 'linear-gradient(135deg,#f59e0b,#ea580c)', 'linear-gradient(135deg,#3b82f6,#0ea5e9)'][crc32($item['guru']->nama) % 4]); ?>">
                                                <?php echo e(strtoupper(substr($item['guru']->nama, 0, 2))); ?>

                                            </div>
                                            <span style="font-weight:600;color:#111827;"><?php echo e($item['guru']->nama); ?></span>
                                        </div>
                                    </td>
                                    <td>
                                        <span
                                            style="background:#f3f4f6;color:#374151;font-size:.72rem;font-weight:600;padding:3px 10px;border-radius:20px;">
                                            <?php echo e($item['guru']->pelajaran ?? '-'); ?>

                                        </span>
                                    </td>
                                    <td style="text-align:center">
                                        <span class="badge-status bs-hadir"><?php echo e($item['Hadir']); ?></span>
                                    </td>
                                    <td style="text-align:center">
                                        <span class="badge-status bs-sakit"><?php echo e($item['Sakit']); ?></span>
                                    </td>
                                    <td style="text-align:center">
                                        <span class="badge-status bs-izin"><?php echo e($item['Izin']); ?></span>
                                    </td>
                                    <td style="text-align:center">
                                        <span class="badge-status bs-alpha"><?php echo e($item['Alpha']); ?></span>
                                    </td>
                                    <td style="text-align:center;font-weight:700;"><?php echo e($item['total']); ?></td>
                                    <td>
                                        <div class="pct-bar-wrap">
                                            <div class="pct-bar-bg">
                                                <div class="pct-bar-fill"
                                                    style="width:<?php echo e($pct); ?>%;background:<?php echo e($barColor); ?>">
                                                </div>
                                            </div>
                                            <span
                                                style="font-size:.78rem;font-weight:700;color:<?php echo e($barColor); ?>;min-width:36px;"><?php echo e($pct); ?>%</span>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>

    </div>

    <?php $__env->startPush('scripts'); ?>
        <script>
            const labels = <?php echo json_encode($chartData['labels'], 15, 512) ?>;
            const hadirData = <?php echo json_encode($chartData['hadir'], 15, 512) ?>;
            const tidakData = <?php echo json_encode($chartData['tidakHadir'], 15, 512) ?>;

            const ctx = document.getElementById('chartHarian').getContext('2d');
            new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: labels.map(d => 'Tgl ' + d),
                    datasets: [{
                            label: 'Hadir',
                            data: hadirData,
                            backgroundColor: 'rgba(16,185,129,.75)',
                            borderRadius: 6,
                            borderSkipped: false,
                        },
                        {
                            label: 'Tidak Hadir (Sakit/Izin/Alpha)',
                            data: tidakData,
                            backgroundColor: 'rgba(239,68,68,.65)',
                            borderRadius: 6,
                            borderSkipped: false,
                        }
                    ]
                },
                options: {
                    responsive: true,
                    interaction: {
                        mode: 'index',
                        intersect: false
                    },
                    plugins: {
                        legend: {
                            position: 'top',
                            labels: {
                                font: {
                                    family: 'Plus Jakarta Sans',
                                    size: 11
                                },
                                boxWidth: 12,
                                padding: 16
                            }
                        },
                        tooltip: {
                            bodyFont: {
                                family: 'Plus Jakarta Sans'
                            },
                            titleFont: {
                                family: 'Plus Jakarta Sans'
                            }
                        }
                    },
                    scales: {
                        x: {
                            stacked: false,
                            grid: {
                                display: false
                            },
                            ticks: {
                                font: {
                                    family: 'Plus Jakarta Sans',
                                    size: 10
                                },
                                color: '#9ca3af'
                            }
                        },
                        y: {
                            beginAtZero: true,
                            grid: {
                                color: '#f3f4f6'
                            },
                            ticks: {
                                stepSize: 1,
                                font: {
                                    family: 'Plus Jakarta Sans',
                                    size: 10
                                },
                                color: '#9ca3af'
                            }
                        }
                    }
                }
            });
        </script>
    <?php $__env->stopPush(); ?>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\siakad\resources\views/absensiguru_rekap.blade.php ENDPATH**/ ?>