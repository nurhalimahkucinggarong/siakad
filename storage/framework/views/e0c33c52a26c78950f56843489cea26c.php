

<?php $__env->startSection('title', 'Data Guru'); ?>

<?php $__env->startSection('content'); ?>
    <style>
        .btn-primary {
            background: linear-gradient(135deg, #f59e0b, #f97316);
            transition: all 0.2s ease;
        }

        .btn-primary:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(245, 158, 11, .4);
        }

        .btn-blue {
            background: linear-gradient(135deg, #3b82f6, #6366f1);
            transition: all 0.2s ease;
        }

        .btn-blue:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(59, 130, 246, .4);
        }

        .btn-green {
            background: linear-gradient(135deg, #10b981, #059669);
            transition: all 0.2s ease;
        }

        .btn-green:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(16, 185, 129, .4);
        }

        .btn-indigo {
            background: linear-gradient(135deg, #6366f1, #4338ca);
            transition: all 0.2s ease;
        }

        .btn-indigo:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(99, 102, 241, .4);
        }

        .btn-red {
            background: linear-gradient(135deg, #ef4444, #dc2626);
            transition: all 0.2s ease;
        }

        .btn-red:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(239, 68, 68, .4);
        }

        .table-row {
            transition: background 0.15s ease;
        }

        .table-row:hover {
            background: #f0f7ff;
        }

        .modal-overlay {
            display: none;
            position: fixed;
            inset: 0;
            z-index: 50;
            align-items: center;
            justify-content: center;
            background: rgba(15, 23, 42, .55);
            backdrop-filter: blur(4px);
        }

        .modal-overlay.show {
            display: flex;
        }

        .modal-box {
            background: white;
            border-radius: 20px;
            width: 100%;
            max-width: 520px;
            margin: 16px;
            box-shadow: 0 24px 64px rgba(0, 0, 0, .18);
            overflow: hidden;
            animation: modalIn .25s cubic-bezier(.16, 1, .3, 1);
        }

        @keyframes modalIn {
            from {
                opacity: 0;
                transform: translateY(16px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .modal-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 18px 24px;
            border-bottom: 1px solid #f3f4f6;
        }

        .modal-body {
            padding: 22px 24px;
        }

        .inp {
            width: 100%;
            padding: 10px 13px;
            border: 1.5px solid #e5e7eb;
            border-radius: 10px;
            font-size: 0.85rem;
            font-family: inherit;
            background: #f9fafb;
            outline: none;
            transition: border-color .2s, box-shadow .2s;
            margin-top: 4px;
            margin-bottom: 14px;
        }

        .inp:focus {
            border-color: #6366f1;
            box-shadow: 0 0 0 3px rgba(99, 102, 241, .12);
            background: white;
        }

        .inp-label {
            font-size: 0.8rem;
            font-weight: 600;
            color: #374151;
            display: block;
        }
    </style>

    <div class="min-h-screen p-6 bg-gray-50">

        
        <div class="mb-6">
            <p class="text-sm font-semibold text-blue-500 uppercase tracking-widest mb-1">Sistem Informasi Akademik</p>
            <h1 class="font-bold text-4xl text-gray-800">Data Guru</h1>
            <div class="w-16 h-1 bg-gradient-to-r from-blue-500 to-indigo-500 rounded-full mt-2"></div>
        </div>

        <?php if(session('success')): ?>
            <div
                class="bg-green-50 border border-green-200 text-green-700 rounded-xl p-4 mb-4 text-sm font-semibold flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                </svg>
                <?php echo e(session('success')); ?>

            </div>
        <?php endif; ?>

        <div class="bg-white border border-gray-200 rounded-2xl shadow-sm overflow-hidden">

            
            <div class="flex flex-wrap items-center justify-between gap-3 px-6 py-4 border-b border-gray-100">
                <h5 class="font-bold text-gray-700 text-lg">Daftar Guru</h5>
                <div class="flex flex-wrap items-center gap-2">

                    
                    <div class="relative">
                        <span class="absolute inset-y-0 left-3 flex items-center pointer-events-none">
                            <svg class="w-4 h-4 text-gray-400" fill="currentColor" viewBox="0 0 512 512">
                                <path
                                    d="M479.6,399.716l-81.084-81.084-62.368-25.767A175.014,175.014,0,0,0,368,192c0-97.047-78.953-176-176-176S16,94.953,16,192,94.953,368,192,368a175.034,175.034,0,0,0,101.619-32.377l25.7,62.2L400.4,478.911a56,56,0,1,0,79.2-79.195ZM48,192c0-79.4,64.6-144,144-144s144,64.6,144,144S271.4,336,192,336,48,271.4,48,192ZM456.971,456.284a24.028,24.028,0,0,1-33.942,0l-76.572-76.572-23.894-57.835L380.4,345.771l76.573,76.572A24.028,24.028,0,0,1,456.971,456.284Z" />
                            </svg>
                        </span>
                        <input type="search" id="searchGuru" placeholder="Cari guru..." oninput="cariGuru(this.value)"
                            class="pl-9 pr-4 py-2.5 text-sm border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-300 focus:border-blue-400 bg-gray-50 w-48">
                    </div>
                    <?php if (\Illuminate\Support\Facades\Blade::check('hasanyrole', 'admin|kepala_sekolah')): ?>
                        
                        <a href="<?php echo e(route('guru.create')); ?>"
                            class="btn-primary inline-flex items-center gap-2 px-5 py-2.5 rounded-xl text-white text-sm font-semibold">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                            </svg>
                            Tambah Data Guru
                        </a>
                        
                        <a href="<?php echo e(route('export.pdf')); ?>"
                            class="btn-red inline-flex items-center gap-2 px-5 py-2.5 rounded-xl text-white text-sm font-semibold">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
                            </svg>
                            Export PDF
                        </a>
                        
                        <a href="<?php echo e(route('guru.export')); ?>"
                            class="btn-green inline-flex items-center gap-2 px-5 py-2.5 rounded-xl text-white text-sm font-semibold">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                            </svg>
                            Export Excel
                        </a>

                        
                        <button onclick="document.getElementById('modalImportGuru').classList.add('show')"
                            class="btn-blue inline-flex items-center gap-2 px-5 py-2.5 rounded-xl text-white text-sm font-semibold">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" />
                            </svg>
                            Import Excel
                        </button>
                    <?php endif; ?>
                </div>
            </div>

            
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead>
                        <tr class="bg-gray-50 text-gray-500 text-xs uppercase tracking-wider">
                            <th class="px-4 py-3 font-semibold">No</th>
                            <th class="px-4 py-3 font-semibold">Kode</th>
                            <th class="px-4 py-3 font-semibold">Nama</th>
                            <th class="px-4 py-3 font-semibold">NPYP</th>
                            <th class="px-4 py-3 font-semibold">Jabatan</th>
                            <th class="px-4 py-3 font-semibold">Email</th>
                            <th class="px-4 py-3 font-semibold">Alamat</th>
                            <th class="px-4 py-3 font-semibold">Mata Pelajaran</th>
                            <?php if (\Illuminate\Support\Facades\Blade::check('hasanyrole', 'admin|kepala_sekolah')): ?>
                                <th class="px-4 py-3 font-semibold">Aksi</th>
                            <?php endif; ?>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100" id="tableBody">
                        <?php $__empty_1 = true; $__currentLoopData = $guru; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $g): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr class="table-row" data-nama="<?php echo e(strtolower($g->nama)); ?>">
                                <td class="px-4 py-3 font-bold text-gray-400 text-base"><?php echo e($loop->iteration); ?></td>
                                <td class="px-4 py-3 font-mono text-gray-600 text-xs"><?php echo e($g->kode); ?></td>
                                <td class="px-4 py-3 font-semibold text-gray-800"><?php echo e($g->nama); ?></td>
                                <td class="px-4 py-3 font-mono text-gray-600 text-xs"><?php echo e($g->npyp); ?></td>
                                <td class="px-4 py-3">
                                    <span
                                        class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-700"><?php echo e($g->jabatan); ?></span>
                                </td>
                                <td class="px-4 py-3 text-gray-600 text-xs"><?php echo e($g->email); ?></td>
                                <td class="px-4 py-3 text-gray-600 text-xs max-w-xs truncate"><?php echo e($g->alamat); ?></td>
                                <td class="px-4 py-3">
                                    <div class="flex flex-wrap gap-1">
                                        <?php $__empty_2 = true; $__currentLoopData = $g->mataPelajaran; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $m): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_2 = false; ?>
                                            <span
                                                class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-indigo-100 text-indigo-700"><?php echo e($m->nama_mapel); ?></span>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_2): ?>
                                            <span class="text-gray-400 text-xs">—</span>
                                        <?php endif; ?>
                                    </div>
                                </td>
                                <?php if (\Illuminate\Support\Facades\Blade::check('hasanyrole', 'admin|kepala_sekolah')): ?>
                                    <td class="px-4 py-3">
                                        <div class="flex items-center gap-3">
                                            <a href="<?php echo e(route('guru.show', $g->id)); ?>"
                                                class="inline-flex items-center gap-1 text-blue-600 hover:text-blue-800 font-semibold text-xs hover:underline">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                                </svg>
                                                Detail
                                            </a>
                                            <a href="<?php echo e(route('guru.edit', $g->id)); ?>"
                                                class="inline-flex items-center gap-1 text-yellow-600 hover:text-yellow-800 font-semibold text-xs hover:underline">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                                                </svg>
                                                Edit
                                            </a>
                                            <form action="<?php echo e(route('guru.destroy', $g->id)); ?>" method="POST"
                                                onsubmit="return confirm('Hapus data guru <?php echo e($g->nama); ?>?')">
                                                <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                                                <button type="submit"
                                                    class="inline-flex items-center gap-1 text-red-500 hover:text-red-700 font-semibold text-xs hover:underline">
                                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor"
                                                        viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                            d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                    </svg>
                                                    Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                <?php endif; ?>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="9" class="text-center py-12 text-gray-400">
                                    <svg class="w-10 h-10 mx-auto mb-2 text-gray-300" fill="none"
                                        stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                    </svg>
                                    <p class="text-sm">Belum ada data guru.</p>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <div class="px-6 py-3 border-t border-gray-100 bg-gray-50 text-xs text-gray-400">
                Total <?php echo e($guru->count()); ?> guru terdaftar
            </div>
        </div>
    </div>

    
    <div id="modalImportGuru" class="modal-overlay" onclick="if(event.target===this)tutupModalGuru()">
        <div class="modal-box">
            <div class="modal-head">
                <div>
                    <h2 class="font-bold text-gray-800">Import Data Guru</h2>
                    <p class="text-xs text-gray-400 mt-0.5">Upload file Excel sesuai template</p>
                </div>
                <button onclick="tutupModalGuru()"
                    class="w-8 h-8 flex items-center justify-center rounded-lg border border-gray-200 text-gray-400 hover:bg-red-50 hover:text-red-500">✕</button>
            </div>
            <div class="modal-body">
                <a href="<?php echo e(route('guru.template.download')); ?>"
                    class="flex items-center gap-3 bg-green-50 border border-green-200 rounded-xl p-4 mb-4 hover:bg-green-100 transition no-underline">
                    <div class="w-10 h-10 bg-green-500 rounded-xl flex items-center justify-center flex-shrink-0">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                        </svg>
                    </div>
                    <div>
                        <p class="text-sm font-bold text-green-800">Download Template Excel</p>
                        <p class="text-xs text-green-600">template_import_guru.xlsx</p>
                    </div>
                    <span class="ml-auto text-xs font-bold bg-green-200 text-green-700 px-2 py-1 rounded-full">.xlsx</span>
                </a>
                <form action="<?php echo e(route('guru.import')); ?>" method="POST" enctype="multipart/form-data">
                    <?php echo csrf_field(); ?>
                    <div style="border:2px dashed #c7d2fe;border-radius:14px;padding:28px 20px;text-align:center;cursor:pointer;background:#f9fafb;"
                        onclick="document.getElementById('fileImportGuru').click()">
                        <input type="file" name="file_import" id="fileImportGuru" accept=".xlsx,.xls"
                            style="display:none;" onchange="showFileNameGuru(this)">
                        <p id="uploadTextGuru" style="font-size:0.85rem;font-weight:700;color:#6366f1;margin:0;">Klik
                            untuk pilih file</p>
                        <p style="font-size:0.72rem;color:#9ca3af;margin-top:5px;">.xlsx atau .xls — Maks. 5MB</p>
                    </div>
                    <div class="flex justify-end gap-2 mt-4">
                        <button type="button" onclick="tutupModalGuru()"
                            class="px-4 py-2 text-sm font-semibold text-gray-600 border border-gray-200 rounded-xl hover:bg-gray-50">Batal</button>
                        <button type="submit" id="btnImportGuru" disabled
                            style="padding:9px 22px;border-radius:10px;border:none;background:linear-gradient(135deg,#6366f1,#3b82f6);font-size:0.82rem;font-weight:700;color:white;cursor:pointer;opacity:0.4;pointer-events:none;">Import
                            Sekarang</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <?php $__env->startPush('scripts'); ?>
        <script>
            function tutupModalGuru() {
                document.getElementById('modalImportGuru').classList.remove('show');
            }

            function showFileNameGuru(input) {
                var btn = document.getElementById('btnImportGuru');
                var txt = document.getElementById('uploadTextGuru');
                if (input.files && input.files[0]) {
                    txt.textContent = input.files[0].name;
                    btn.disabled = false;
                    btn.style.opacity = '1';
                    btn.style.pointerEvents = 'auto';
                }
            }

            function cariGuru(val) {
                var rows = document.querySelectorAll('#tableBody tr[data-nama]');
                rows.forEach(function(row) {
                    row.style.display = row.dataset.nama.includes(val.toLowerCase()) ? '' : 'none';
                });
            }
        </script>
    <?php $__env->stopPush(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\siakad\resources\views/dataguru.blade.php ENDPATH**/ ?>