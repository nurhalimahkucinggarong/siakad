

<?php $__env->startSection('title', isset($pembelajaran) ? 'Edit Pembelajaran' : 'Tambah Pembelajaran'); ?>

<?php $__env->startSection('content'); ?>
    <style>
        .input-field {
            padding: 11px 14px;
            border: 1.5px solid #e5e7eb;
            border-radius: 10px;
            font-size: 0.875rem;
            width: 100%;
            margin-top: 4px;
            margin-bottom: 16px;
            background: #f9fafb;
            transition: border-color .2s, box-shadow .2s;
            font-family: inherit;
            color: #1e1b4b;
        }

        .input-field:focus {
            outline: none;
            border-color: #6366f1;
            box-shadow: 0 0 0 3px rgba(99, 102, 241, .12);
            background: white;
        }

        .field-label {
            font-size: .82rem;
            font-weight: 600;
            color: #374151;
            display: block;
            margin-bottom: 2px;
        }

        .section-card {
            background: white;
            border-radius: 12px;
            padding: 24px;
            border: 1px solid #e5e7eb;
            box-shadow: 0 1px 4px rgba(0, 0, 0, .05);
            margin-bottom: 20px;
        }

        .section-title {
            font-size: 1rem;
            font-weight: 700;
            color: #1e40af;
            text-transform: uppercase;
            letter-spacing: .06em;
            padding-bottom: 10px;
            border-bottom: 2px solid #dbeafe;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .section-title::before {

            width: 4px;
            height: 18px;
            background: linear-gradient(180deg, #3b82f6, #6366f1);
            border-radius: 4px;
        }
    </style>

    <div class="min-h-screen p-6 bg-gray-50">

        
        <div class="mb-6 flex items-start justify-between flex-wrap gap-4">
            <div>
                <p class="text-sm font-semibold text-blue-500 uppercase tracking-widest mb-1">Sistem Informasi Akademik</p>
                <h1 class="font-bold text-4xl text-gray-800">
                    <?php echo e(isset($pembelajaran) ? 'Edit Pembelajaran' : 'Tambah Pembelajaran'); ?>

                </h1>
                <div class="w-16 h-1 bg-gradient-to-r from-blue-500 to-indigo-500 rounded-full mt-2"></div>
            </div>
            <a href="<?php echo e(route('pembelajaran.index')); ?>"
                class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl border border-gray-300 bg-white text-gray-600 text-sm font-semibold hover:bg-gray-50 transition mt-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                Kembali
            </a>
        </div>

        
        <?php if($errors->any()): ?>
            <div class="bg-red-50 border border-red-200 text-red-700 rounded-xl p-4 mb-6">
                <p class="font-bold text-sm mb-1">Terdapat kesalahan:</p>
                <ul class="list-disc list-inside text-sm space-y-0.5">
                    <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li><?php echo e($error); ?></li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
            </div>
        <?php endif; ?>

        <form
            action="<?php echo e(isset($pembelajaran) ? route('pembelajaran.update', $pembelajaran->id) : route('pembelajaran.store')); ?>"
            method="POST">
            <?php echo csrf_field(); ?>
            <?php if(isset($pembelajaran)): ?>
                <?php echo method_field('PUT'); ?>
            <?php endif; ?>

            <div class="section-card max-w-2xl">
                <div class="section-title">Detail Pembelajaran</div>

                
                <label class="field-label">Kelas <span class="text-red-500">*</span></label>
                <select name="kelas_id" class="input-field" required>
                    <option value="">— Pilih Kelas —</option>
                    <?php $__currentLoopData = $kelasList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($k->id); ?>"
                            <?php echo e(old('kelas_id', $pembelajaran->kelas_id ?? '') == $k->id ? 'selected' : ''); ?>>
                            <?php echo e($k->nama_kelas); ?>

                            <?php if($k->jurusan): ?>
                                — <?php echo e($k->jurusan); ?>

                            <?php endif; ?>
                        </option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>

                
                
                <label class="field-label">Mata Pelajaran <span class="text-red-500">*</span></label>
                <div style="display:flex;gap:8px;align-items:flex-start;">
                    <select name="mata_pelajaran_id" id="selectMapel" class="input-field" required
                        style="margin-bottom:0;flex:1;">
                        <option value="">— Pilih Mata Pelajaran —</option>
                        <?php $__currentLoopData = $mapelList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $m): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($m->id); ?>"
                                <?php echo e(old('mata_pelajaran_id', $pembelajaran->mata_pelajaran_id ?? '') == $m->id ? 'selected' : ''); ?>>
                                <?php echo e($m->nama_mapel); ?>

                            </option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                    <button type="button" onclick="document.getElementById('modalTambahMapel').classList.add('show')"
                        style="flex-shrink:0;padding:11px 14px;background:linear-gradient(135deg,#6366f1,#3b82f6);
        color:white;border:none;border-radius:10px;font-size:.82rem;font-weight:700;
        cursor:pointer;display:flex;align-items:center;gap:5px;white-space:nowrap;
        box-shadow:0 4px 12px rgba(99,102,241,.3);transition:all .2s;"
                        onmouseover="this.style.transform='translateY(-1px)'" onmouseout="this.style.transform=''">
                        <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2"
                            stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                            <path d="M12 4v16m8-8H4" />
                        </svg>
                        Mapel Baru
                    </button>
                </div>
                <div style="margin-bottom:16px;"></div>

                
                <div id="modalTambahMapel"
                    style="display:none;position:fixed;inset:0;z-index:200;align-items:center;
    justify-content:center;background:rgba(15,23,42,.5);backdrop-filter:blur(6px);"
                    onclick="if(event.target===this)this.classList.remove('show')">
                    <div
                        style="background:white;border-radius:18px;width:100%;max-width:480px;margin:16px;
        box-shadow:0 32px 80px rgba(0,0,0,.2);overflow:hidden;animation:mIn .3s cubic-bezier(.16,1,.3,1);">
                        <div
                            style="padding:16px 22px;background:linear-gradient(135deg,#1e1b4b,#312e81);
            display:flex;align-items:center;justify-content:space-between;">
                            <div>
                                <div style="font-size:.95rem;font-weight:800;color:white;">Tambah Mata Pelajaran Baru</div>
                                <div style="font-size:.72rem;color:rgba(255,255,255,.55);margin-top:2px;">
                                    Mapel baru akan langsung tersedia di dropdown
                                </div>
                            </div>
                            <button onclick="document.getElementById('modalTambahMapel').classList.remove('show')"
                                style="width:30px;height:30px;border-radius:8px;border:1px solid rgba(255,255,255,.2);
                background:rgba(255,255,255,.1);color:white;cursor:pointer;font-size:16px;
                display:flex;align-items:center;justify-content:center;">✕</button>
                        </div>
                        <div style="padding:22px 24px;display:flex;flex-direction:column;gap:14px;">
                            <div>
                                <label
                                    style="font-size:.72rem;font-weight:700;color:#9ca3af;text-transform:uppercase;
                    letter-spacing:.06em;display:block;margin-bottom:5px;">Nama
                                    Mata Pelajaran *</label>
                                <input type="text" id="nm_nama" placeholder="cth: Matematika Wajib"
                                    style="width:100%;padding:10px 13px;border:1.5px solid #e0e7ff;border-radius:9px;
                    font-size:.84rem;font-family:inherit;color:#1e1b4b;background:#f9fafb;outline:none;">
                            </div>
                            <div>
                                <label
                                    style="font-size:.72rem;font-weight:700;color:#9ca3af;text-transform:uppercase;
        letter-spacing:.06em;display:block;margin-bottom:5px;">Kode
                                    Mapel</label>
                                <input type="text" id="nm_kode" placeholder="cth: MP-A01"
                                    style="width:100%;padding:10px 13px;border:1.5px solid #e0e7ff;border-radius:9px;
        font-size:.84rem;font-family:inherit;color:#1e1b4b;background:#f9fafb;outline:none;">
                            </div>
                            <div>
                                <label
                                    style="font-size:.72rem;font-weight:700;color:#9ca3af;text-transform:uppercase;
                    letter-spacing:.06em;display:block;margin-bottom:5px;">Kelompok
                                    *</label>
                                <select id="nm_kelompok"
                                    style="width:100%;padding:10px 13px;border:1.5px solid #e0e7ff;border-radius:9px;
                    font-size:.84rem;font-family:inherit;color:#1e1b4b;background:#f9fafb;outline:none;">
                                    <option value="">— Pilih —</option>
                                    <option value="A. Muatan Nasional">A. Muatan Nasional</option>
                                    <option value="B. Muatan Kewilayahan">B. Muatan Kewilayahan</option>
                                    <option value="C1. Dasar Bidang Keahlian">C1. Dasar Bidang Keahlian</option>
                                    <option value="C2. Dasar Program Keahlian">C2. Dasar Program Keahlian</option>
                                    <option value="C3. Kompetensi Keahlian">C3. Kompetensi Keahlian</option>
                                </select>
                            </div>
                            <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;">
                                <div>
                                    <label
                                        style="font-size:.72rem;font-weight:700;color:#9ca3af;text-transform:uppercase;
                        letter-spacing:.06em;display:block;margin-bottom:5px;">KKM</label>
                                    <input type="number" id="nm_kkm" value="70" min="0" max="100"
                                        style="width:100%;padding:10px 13px;border:1.5px solid #e0e7ff;border-radius:9px;
                        font-size:.84rem;font-family:inherit;color:#1e1b4b;background:#f9fafb;outline:none;">
                                </div>
                                <div>
                                    <label
                                        style="font-size:.72rem;font-weight:700;color:#9ca3af;text-transform:uppercase;
                        letter-spacing:.06em;display:block;margin-bottom:5px;">Jam/Minggu</label>
                                    <input type="number" id="nm_jam" value="2" min="1" max="20"
                                        style="width:100%;padding:10px 13px;border:1.5px solid #e0e7ff;border-radius:9px;
                        font-size:.84rem;font-family:inherit;color:#1e1b4b;background:#f9fafb;outline:none;">
                                </div>
                            </div>
                        </div>
                        <div
                            style="padding:14px 24px 20px;border-top:1px solid #f3f4f6;
            display:flex;justify-content:flex-end;gap:10px;">
                            <button onclick="document.getElementById('modalTambahMapel').classList.remove('show')"
                                style="padding:9px 18px;border-radius:10px;border:1.5px solid #e5e7eb;background:white;
                font-size:.8rem;font-weight:600;color:#374151;cursor:pointer;font-family:inherit;">
                                Batal
                            </button>
                            <button onclick="simpanMapelBaru()"
                                style="padding:9px 22px;border-radius:10px;border:none;
                background:linear-gradient(135deg,#10b981,#059669);font-size:.8rem;font-weight:700;
                color:white;cursor:pointer;font-family:inherit;box-shadow:0 4px 12px rgba(16,185,129,.3);">
                                Simpan & Pilih
                            </button>
                        </div>
                    </div>
                </div>

                
                <label class="field-label">Guru <span class="text-red-500">*</span></label>
                <select name="guru_id" class="input-field" required>
                    <option value="">— Pilih Guru —</option>
                    <?php $__currentLoopData = $guruList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $g): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($g->id); ?>"
                            <?php echo e(old('guru_id', $pembelajaran->guru_id ?? '') == $g->id ? 'selected' : ''); ?>>
                            <?php echo e($g->nama); ?>

                        </option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>

                
                <label class="field-label">Semester <span class="text-red-500">*</span></label>
                <select name="semester" class="input-field" required>
                    <option value="ganjil"
                        <?php echo e(old('semester', $pembelajaran->semester ?? 'ganjil') == 'ganjil' ? 'selected' : ''); ?>>
                        Ganjil
                    </option>
                    <option value="genap"
                        <?php echo e(old('semester', $pembelajaran->semester ?? '') == 'genap' ? 'selected' : ''); ?>>
                        Genap
                    </option>
                </select>

                
                <label class="field-label">Tahun Ajaran</label>
                <input type="number" name="tahun_ajaran" class="input-field" placeholder="Contoh: 2025"
                    value="<?php echo e(old('tahun_ajaran', $pembelajaran->tahun_ajaran ?? date('Y'))); ?>">
            </div>

            
            <div class="max-w-2xl mb-8">
                <button type="submit"
                    class="w-full py-4 rounded-xl text-white font-bold text-lg
                   bg-gradient-to-r from-blue-500 to-indigo-600
                   hover:from-blue-600 hover:to-indigo-700
                   shadow-lg hover:shadow-xl transition-all duration-200
                   flex items-center justify-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                    <?php echo e(isset($pembelajaran) ? 'Update Pembelajaran' : 'Simpan Pembelajaran'); ?>

                </button>
            </div>
        </form>
    </div>
    <style>
        @keyframes mIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        #modalTambahMapel.show {
            display: flex !important;
        }
    </style>

    <script>
        function simpanMapelBaru() {
            const nama = document.getElementById('nm_nama').value.trim();
            const kode = document.getElementById('nm_kode').value.trim();
            const kelompok = document.getElementById('nm_kelompok').value;
            const kkm = document.getElementById('nm_kkm').value || 70;
            const jam = document.getElementById('nm_jam').value || 2;

            if (!nama) {
                alert('Nama mata pelajaran wajib diisi.');
                return;
            }
            if (!kelompok) {
                alert('Kelompok wajib dipilih.');
                return;
            }

            fetch('<?php echo e(route('mapel.store')); ?>', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>',
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify({
                        nama,
                        kode,
                        kelompok,
                        kkm,
                        jam
                    }),
                })
                .then(r => r.text().then(text => {
                    if (!r.ok) throw new Error('Status ' + r.status + ': ' + text.substring(0, 300));
                    try {
                        return JSON.parse(text);
                    } catch (e) {
                        throw new Error('Bukan JSON: ' + text.substring(0, 300));
                    }
                }))
                .then(res => {
                    if (res.success) {
                        // Tambah ke dropdown & langsung pilih
                        const sel = document.getElementById('selectMapel');
                        const opt = new Option(res.mapel.nama_mapel ?? res.mapel.nama, res.mapel.id, true, true);
                        sel.appendChild(opt);
                        sel.value = res.mapel.id;

                        // Reset & tutup modal
                        document.getElementById('nm_nama').value = '';
                        document.getElementById('nm_kode').value = '';
                        document.getElementById('nm_kelompok').value = '';
                        document.getElementById('nm_kkm').value = 70;
                        document.getElementById('nm_jam').value = 2;
                        document.getElementById('modalTambahMapel').classList.remove('show');

                        alert('✅ "' + (res.mapel.nama_mapel ?? res.mapel.nama) + '" berhasil ditambahkan!');
                    } else {
                        alert(res.message ?? 'Gagal menyimpan.');
                    }
                })
                .catch(err => alert('Error: ' + err.message));
        }
    </script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('Layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\siakad\resources\views/pembelajaranform.blade.php ENDPATH**/ ?>