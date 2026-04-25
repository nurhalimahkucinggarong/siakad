

<?php $__env->startSection('title', 'Detail Siswa'); ?>

<?php $__env->startSection('content'); ?>
    <style>
        .input-field {
            @apply text-sm rounded-lg border-gray-300 border bg-white shadow-sm mb-3 mt-1 w-full;
            padding: 12px 14px;
            min-height: 48px;
            transition: border-color 0.2s, box-shadow 0.2s;
        }

        .input-field:focus {
            outline: none;
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.15);
        }

        .input-field:read-only,
        .input-field[disabled] {
            background: #f9fafb;
            color: #6b7280;
            cursor: default;
        }

        .section-card {
            background: white;
            border-radius: 12px;
            padding: 20px 24px;
            margin-bottom: 20px;
            border: 1px solid #e5e7eb;
            box-shadow: 0 1px 4px rgba(0, 0, 0, 0.05);
        }

        .section-title {
            font-size: 1rem;
            font-weight: 700;
            color: #1e40af;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            padding-bottom: 10px;
            border-bottom: 2px solid #dbeafe;
            margin-bottom: 16px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .section-title::before {
            content: '';
            width: 4px;
            height: 18px;
            background: linear-gradient(180deg, #3b82f6, #6366f1);
            border-radius: 4px;
            display: inline-block;
        }

        .field-label {
            font-size: 0.82rem;
            font-weight: 600;
            color: #374151;
            margin-bottom: 2px;
            display: block;
        }

        .sub-section {
            font-size: 0.8rem;
            font-weight: 700;
            color: #6b7280;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            margin: 12px 0 8px;
        }

        /* Mode view: tampilkan sebagai teks */
        .view-mode .input-field {
            border-color: transparent;
            background: #f9fafb;
            box-shadow: none;
        }

        .view-mode select.input-field {
            pointer-events: none;
            appearance: none;
        }
    </style>

    <div class="min-h-screen p-6 bg-gray-50">

        
        <div class="mb-6 flex items-start justify-between flex-wrap gap-4">
            <div>
                <p class="text-sm font-semibold text-blue-500 uppercase tracking-widest mb-1">Sistem Informasi Akademik</p>
                <h1 class="font-bold text-4xl text-gray-800">Detail Siswa</h1>
                <div class="w-16 h-1 bg-gradient-to-r from-blue-500 to-indigo-500 rounded-full mt-2"></div>
            </div>
            <div class="flex gap-2 mt-2">
                
                <a href="<?php echo e(route('siswa.index')); ?>"
                    class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl border border-gray-300 bg-white text-gray-600 text-sm font-semibold hover:bg-gray-50 transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                    Kembali
                </a>
                <?php if (\Illuminate\Support\Facades\Blade::check('hasanyrole', 'admin|wali_kelas')): ?>
                    
                    <button id="btn-edit" onclick="toggleEdit()"
                        class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-gradient-to-r from-yellow-400 to-orange-400 text-white text-sm font-semibold hover:shadow-md transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                        </svg>
                        <span id="btn-edit-label">Edit Data</span>
                    </button>
                <?php endif; ?>
                <?php if (\Illuminate\Support\Facades\Blade::check('hasanyrole', 'admin|wali_kelas|kepala_sekolah')): ?>
                    
                    <a href="<?php echo e(route('siswa.export.pdf.single', $siswa->id)); ?>" target="_blank"
                        class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-gradient-to-r from-red-400 to-rose-500 text-white text-sm font-semibold hover:shadow-md transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                        Cetak PDF
                    </a>
                <?php endif; ?>
                <?php if (\Illuminate\Support\Facades\Blade::check('hasanyrole', 'admin|wali_kelas')): ?>
                    
                    <form action="<?php echo e(route('siswa.destroy', $siswa->id)); ?>" method="POST"
                        onsubmit="return confirm('Hapus data siswa <?php echo e($siswa->nama_lengkap); ?>? Tindakan ini tidak dapat dibatalkan.')">
                        <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                        <button type="submit"
                            class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-gradient-to-r from-red-500 to-red-600 text-white text-sm font-semibold hover:shadow-md transition">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                            </svg>
                            Hapus
                        </button>
                    </form>
                <?php endif; ?>
            </div>
        </div>

        
        <?php if(session('success')): ?>
            <div class="bg-green-50 border border-green-200 text-green-700 rounded-xl p-4 mb-6">
                <?php echo e(session('success')); ?>

            </div>
        <?php endif; ?>

        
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

        <form id="form-siswa" action="<?php echo e(route('siswa.update', $siswa->id)); ?>" method="POST">
            <?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>

            <div id="form-wrapper" class="view-mode">
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

                    
                    <div>

                        
                        <div class="section-card">
                            <div class="section-title">Identitas Utama</div>
                            <label class="field-label">NISS</label>
                            <input type="text" name="niss" class="input-field"
                                value="<?php echo e(old('niss', $siswa->niss)); ?>">
                            <label class="field-label">NISN</label>
                            <input type="text" name="nisn" class="input-field"
                                value="<?php echo e(old('nisn', $siswa->nisn)); ?>">
                        </div>

                        
                        <div class="section-card">
                            <div class="section-title">Keterangan Peserta Didik</div>
                            <label class="field-label">Nama Lengkap</label>
                            <input type="text" name="nama_lengkap" class="input-field"
                                value="<?php echo e(old('nama_lengkap', $siswa->nama_lengkap)); ?>">
                            <label class="field-label">Nama Panggilan</label>
                            <input type="text" name="nama_panggilan" class="input-field"
                                value="<?php echo e(old('nama_panggilan', $siswa->nama_panggilan)); ?>">
                            <label class="field-label">Jenis Kelamin</label>
                            <select name="jenis_kelamin" class="input-field">
                                <option value="laki-laki" <?php echo e($siswa->jenis_kelamin == 'laki-laki' ? 'selected' : ''); ?>>
                                    Laki-laki</option>
                                <option value="perempuan" <?php echo e($siswa->jenis_kelamin == 'perempuan' ? 'selected' : ''); ?>>
                                    Perempuan</option>
                            </select>
                            <label class="field-label">Tempat, Tanggal Lahir</label>
                            <input type="text" name="tempat_tanggal_lahir" class="input-field"
                                value="<?php echo e(old('tempat_tanggal_lahir', $siswa->tempat_tanggal_lahir)); ?>">
                            <label class="field-label">Agama</label>
                            <input type="text" name="agama" class="input-field"
                                value="<?php echo e(old('agama', $siswa->agama)); ?>">
                            <label class="field-label">Kewarganegaraan</label>
                            <input type="text" name="kewarganegaraan" class="input-field"
                                value="<?php echo e(old('kewarganegaraan', $siswa->kewarganegaraan)); ?>">
                            <label class="field-label">Anak ke-</label>
                            <input type="text" name="anak_ke" class="input-field"
                                value="<?php echo e(old('anak_ke', $siswa->anak_ke)); ?>">
                            <p class="sub-section">Jumlah Saudara</p>
                            <label class="field-label">Saudara Kandung</label>
                            <input type="text" name="jumlah_saudara_kandung" class="input-field"
                                value="<?php echo e(old('jumlah_saudara_kandung', $siswa->jumlah_saudara_kandung)); ?>">
                            <label class="field-label">Saudara Tiri</label>
                            <input type="text" name="jumlah_saudara_tiri" class="input-field"
                                value="<?php echo e(old('jumlah_saudara_tiri', $siswa->jumlah_saudara_tiri)); ?>">
                            <label class="field-label">Saudara Angkat</label>
                            <input type="text" name="jumlah_saudara_angkat" class="input-field"
                                value="<?php echo e(old('jumlah_saudara_angkat', $siswa->jumlah_saudara_angkat)); ?>">
                            <label class="field-label">Yatim Piatu</label>
                            <select name="yatim_piatu" class="input-field">
                                <option value="tidak" <?php echo e($siswa->yatim_piatu == 'tidak' ? 'selected' : ''); ?>>Tidak
                                </option>
                                <option value="yatim" <?php echo e($siswa->yatim_piatu == 'yatim' ? 'selected' : ''); ?>>Yatim
                                </option>
                                <option value="piatu" <?php echo e($siswa->yatim_piatu == 'piatu' ? 'selected' : ''); ?>>Piatu
                                </option>
                                <option value="yatim_piatu" <?php echo e($siswa->yatim_piatu == 'yatim_piatu' ? 'selected' : ''); ?>>
                                    Yatim Piatu</option>
                            </select>
                            <label class="field-label">Bahasa Sehari-hari</label>
                            <input type="text" name="bahasa_sehari_hari" class="input-field"
                                value="<?php echo e(old('bahasa_sehari_hari', $siswa->bahasa_sehari_hari)); ?>">
                        </div>

                        
                        <div class="section-card">
                            <div class="section-title">Keterangan Tempat Tinggal</div>
                            <label class="field-label">Alamat Lengkap</label>
                            <input type="text" name="alamat_lengkap" class="input-field"
                                value="<?php echo e(old('alamat_lengkap', $siswa->alamat_lengkap)); ?>">
                            <label class="field-label">No Telepon</label>
                            <input type="tel" name="no_telp" class="input-field"
                                value="<?php echo e(old('no_telp', $siswa->no_telp)); ?>">
                            <label class="field-label">Tinggal dengan</label>
                            <select name="tinggal_dengan" class="input-field">
                                <option value="orang_tua" <?php echo e($siswa->tinggal_dengan == 'orang_tua' ? 'selected' : ''); ?>>
                                    Orang Tua</option>
                                <option value="saudara" <?php echo e($siswa->tinggal_dengan == 'saudara' ? 'selected' : ''); ?>>
                                    Saudara</option>
                                <option value="asrama" <?php echo e($siswa->tinggal_dengan == 'asrama' ? 'selected' : ''); ?>>
                                    Asrama</option>
                            </select>
                            <label class="field-label">Jarak ke Sekolah</label>
                            <input type="text" name="jarak_ke_sekolah" class="input-field"
                                value="<?php echo e(old('jarak_ke_sekolah', $siswa->jarak_ke_sekolah)); ?>">
                        </div>

                        
                        <div class="section-card">
                            <div class="section-title">Keterangan Kesehatan</div>
                            <label class="field-label">Golongan Darah</label>
                            <input type="text" name="golongan_darah" class="input-field"
                                value="<?php echo e(old('golongan_darah', $siswa->golongan_darah)); ?>">
                            <label class="field-label">Penyakit yang Pernah Diderita</label>
                            <input type="text" name="penyakit_yang_pernah_diderita" class="input-field"
                                value="<?php echo e(old('penyakit_yang_pernah_diderita', $siswa->penyakit_yang_pernah_diderita)); ?>">
                            <label class="field-label">Kelainan Jasmani</label>
                            <input type="text" name="kelainan_jasmani" class="input-field"
                                value="<?php echo e(old('kelainan_jasmani', $siswa->kelainan_jasmani)); ?>">
                            <div class="grid grid-cols-2 gap-3">
                                <div>
                                    <label class="field-label">Tinggi Badan (cm)</label>
                                    <input type="text" name="tinggi_badan" class="input-field"
                                        value="<?php echo e(old('tinggi_badan', $siswa->tinggi_badan)); ?>">
                                </div>
                                <div>
                                    <label class="field-label">Berat Badan (kg)</label>
                                    <input type="text" name="berat_badan" class="input-field"
                                        value="<?php echo e(old('berat_badan', $siswa->berat_badan)); ?>">
                                </div>
                            </div>
                        </div>

                        
                        <div class="section-card">
                            <div class="section-title">Pendidikan Sebelumnya</div>
                            <label class="field-label">Tamatan dari</label>
                            <input type="text" name="tamatan_dari" class="input-field"
                                value="<?php echo e(old('tamatan_dari', $siswa->tamatan_dari)); ?>">
                            <label class="field-label">Tanggal Ijazah</label>
                            <input type="text" name="tanggal_ijazah" class="input-field"
                                value="<?php echo e(old('tanggal_ijazah', $siswa->tanggal_ijazah)); ?>">
                            <label class="field-label">Nomor Ijazah</label>
                            <input type="text" name="nomor_ijazah" class="input-field"
                                value="<?php echo e(old('nomor_ijazah', $siswa->nomor_ijazah)); ?>">
                            <label class="field-label">Lama Belajar</label>
                            <input type="text" name="lama_belajar" class="input-field"
                                value="<?php echo e(old('lama_belajar', $siswa->lama_belajar)); ?>">
                        </div>

                    </div>

                    
                    <div>

                        
                        <div class="section-card">
                            <div class="section-title">Pindahan</div>
                            <label class="field-label">Dari Sekolah</label>
                            <input type="text" name="dari_sekolah" class="input-field"
                                value="<?php echo e(old('dari_sekolah', $siswa->dari_sekolah)); ?>">
                            <label class="field-label">Alasan Pindah</label>
                            <input type="text" name="alasan_pindah" class="input-field"
                                value="<?php echo e(old('alasan_pindah', $siswa->alasan_pindah)); ?>">
                        </div>

                        
                        <div class="section-card">
                            <div class="section-title">Diterima di Sekolah Ini</div>
                            <label class="field-label">Di Kelas</label>
                            <select name="kelas_id" class="input-field">
                                <option value="">-- Pilih Kelas --</option>
                                <?php $__currentLoopData = $kelas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($k->id); ?>"
                                        <?php echo e($siswa->kelas_id == $k->id ? 'selected' : ''); ?>>
                                        <?php echo e($k->nama_kelas); ?> - <?php echo e($k->jurusan); ?> (<?php echo e($k->tahun_ajaran); ?>)
                                    </option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                            <label class="field-label">Bidang Keahlian</label>
                            <input type="text" name="bidang_keahlian" class="input-field"
                                value="<?php echo e(old('bidang_keahlian', $siswa->bidang_keahlian)); ?>">
                            <label class="field-label">Program Keahlian</label>
                            <input type="text" name="program_keahlian" class="input-field"
                                value="<?php echo e(old('program_keahlian', $siswa->program_keahlian)); ?>">
                            <label class="field-label">Jurusan</label>
                            <input type="text" name="jurusan" class="input-field"
                                value="<?php echo e(old('jurusan', $siswa->jurusan)); ?>">
                            <p class="sub-section">Tanggal Masuk</p>
                            <div class="grid grid-cols-3 gap-3">
                                <div>
                                    <label class="field-label">Tanggal</label>
                                    <input type="number" name="tanggal_masuk" class="input-field"
                                        value="<?php echo e(old('tanggal_masuk', $siswa->tanggal_masuk)); ?>">
                                </div>
                                <div>
                                    <label class="field-label">Bulan</label>
                                    <input type="number" name="bulan_masuk" class="input-field"
                                        value="<?php echo e(old('bulan_masuk', $siswa->bulan_masuk)); ?>">
                                </div>
                                <div>
                                    <label class="field-label">Tahun</label>
                                    <input type="number" name="tahun_masuk" class="input-field"
                                        value="<?php echo e(old('tahun_masuk', $siswa->tahun_masuk)); ?>">
                                </div>
                            </div>
                        </div>

                        
                        <div class="section-card">
                            <div class="section-title">Keterangan Orang Tua</div>
                            <p class="sub-section">Ayah Kandung</p>
                            <label class="field-label">a. Nama</label>
                            <input type="text" name="ayah_nama" class="input-field"
                                value="<?php echo e(old('ayah_nama', $siswa->ayah_nama)); ?>">
                            <label class="field-label">b. Agama</label>
                            <input type="text" name="ayah_agama" class="input-field"
                                value="<?php echo e(old('ayah_agama', $siswa->ayah_agama)); ?>">
                            <label class="field-label">c. Kewarganegaraan</label>
                            <input type="text" name="ayah_kewarganegaraan" class="input-field"
                                value="<?php echo e(old('ayah_kewarganegaraan', $siswa->ayah_kewarganegaraan)); ?>">
                            <label class="field-label">d. Pendidikan Terakhir</label>
                            <select name="ayah_pendidikan_terakhir" class="input-field">
                                <option value="">-- Pilih --</option>
                                <?php $__currentLoopData = ['SD', 'SMP', 'SMA/SMK', 'D3', 'S1', 'S2', 'S3', 'Tidak Sekolah']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($p); ?>"
                                        <?php echo e($siswa->ayah_pendidikan_terakhir == $p ? 'selected' : ''); ?>><?php echo e($p); ?>

                                    </option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                            <label class="field-label">e. Pekerjaan</label>
                            <input type="text" name="ayah_pekerjaan" class="input-field"
                                value="<?php echo e(old('ayah_pekerjaan', $siswa->ayah_pekerjaan)); ?>">
                            <label class="field-label">f. Pengeluaran Per Bulan</label>
                            <input type="text" name="ayah_pengeluaran_perbulan" class="input-field"
                                value="<?php echo e(old('ayah_pengeluaran_perbulan', $siswa->ayah_pengeluaran_perbulan)); ?>">
                            <label class="field-label">g. Alamat</label>
                            <textarea name="ayah_alamat" class="input-field" rows="3" style="min-height:80px"><?php echo e(old('ayah_alamat', $siswa->ayah_alamat)); ?></textarea>
                            <label class="field-label">h. Nomor HP</label>
                            <input type="text" name="ayah_no_hp" class="input-field"
                                value="<?php echo e(old('ayah_no_hp', $siswa->ayah_no_hp)); ?>">
                            <label class="field-label">i. Status</label>
                            <select name="ayah_status" class="input-field">
                                <option value="">-- Pilih --</option>
                                <option value="Masih Hidup" <?php echo e($siswa->ayah_status == 'Masih Hidup' ? 'selected' : ''); ?>>
                                    Masih Hidup</option>
                                <option value="Meninggal" <?php echo e($siswa->ayah_status == 'Meninggal' ? 'selected' : ''); ?>>
                                    Meninggal</option>
                            </select>
                        </div>

                    </div>
                </div>
            </div>

            
            <div id="btn-save-wrap" class="mt-4 mb-8 hidden">
                <div class="flex gap-3">
                    <button type="submit"
                        class="flex-1 py-4 rounded-xl text-white font-bold text-lg
                           bg-gradient-to-r from-blue-500 to-indigo-600
                           hover:from-blue-600 hover:to-indigo-700
                           shadow-lg hover:shadow-xl transition-all duration-200
                           flex items-center justify-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                        </svg>
                        Simpan Perubahan
                    </button>
                    <button type="button" onclick="toggleEdit()"
                        class="px-8 py-4 rounded-xl border border-gray-300 bg-white text-gray-600 font-bold text-lg hover:bg-gray-50 transition">
                        Batal
                    </button>
                </div>
            </div>
        </form>

    </div>

    <script>
        let isEditMode = <?php echo e($errors->any() ? 'true' : 'false'); ?>;

        function toggleEdit() {
            isEditMode = !isEditMode;
            const wrapper = document.getElementById('form-wrapper');
            const btnLabel = document.getElementById('btn-edit-label');
            const saveWrap = document.getElementById('btn-save-wrap');
            const inputs = document.querySelectorAll('#form-wrapper input, #form-wrapper textarea');
            const selects = document.querySelectorAll('#form-wrapper select');

            if (isEditMode) {
                wrapper.classList.remove('view-mode');
                btnLabel.textContent = 'Lihat Data';
                saveWrap.classList.remove('hidden');
                inputs.forEach(el => el.removeAttribute('readonly'));
                selects.forEach(el => el.removeAttribute('disabled'));
            } else {
                wrapper.classList.add('view-mode');
                btnLabel.textContent = 'Edit Data';
                saveWrap.classList.add('hidden');
                inputs.forEach(el => el.setAttribute('readonly', true));
                selects.forEach(el => el.setAttribute('disabled', true));
            }
        }

        // Kalau ada error validasi, langsung masuk edit mode
        if (isEditMode) toggleEdit();
    </script>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('Layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\siakad\resources\views/detailsiswa.blade.php ENDPATH**/ ?>