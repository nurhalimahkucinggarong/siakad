

<?php $__env->startSection('title', 'Tambah Data Guru'); ?>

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
    </style>

    <div class="min-h-screen p-6 bg-gray-50">

        
        <div class="mb-6 flex items-start justify-between flex-wrap gap-4">
            <div>
                <p class="text-sm font-semibold text-blue-500 uppercase tracking-widest mb-1">Sistem Informasi Akademik</p>
                <h1 class="font-bold text-4xl text-gray-800">Tambah Data Guru</h1>
                <div class="w-16 h-1 bg-gradient-to-r from-blue-500 to-indigo-500 rounded-full mt-2"></div>
            </div>
            <a href="<?php echo e(route('guru.index')); ?>"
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

        
        <div class="bg-blue-50 border border-blue-200 text-blue-700 rounded-xl p-4 mb-6 flex items-start gap-3">
            <svg class="w-5 h-5 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <div class="text-sm">
                <p class="font-bold mb-0.5">Penugasan Mengajar</p>
                <p>Untuk mengatur guru mengajar mapel di kelas tertentu, gunakan menu
                    <a href="<?php echo e(route('pembelajaran.index')); ?>"
                        class="font-bold underline hover:text-blue-900">Pembelajaran</a>
                    setelah data guru tersimpan.
                </p>
            </div>
        </div>

        <form action="<?php echo e(route('guru.store')); ?>" method="POST">
            <?php echo csrf_field(); ?>
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

                
                <div class="section-card">
                    <div class="section-title">Identitas Guru</div>

                    <label class="field-label">Nama</label>
                    <input type="text" name="nama" class="input-field" placeholder="Masukkan Nama Guru"
                        value="<?php echo e(old('nama')); ?>">

                    <label class="field-label">Kode</label>
                    <input type="text" name="kode" class="input-field" placeholder="Masukkan Kode Guru"
                        value="<?php echo e(old('kode')); ?>">

                    <label class="field-label">NPYP</label>
                    <input type="text" name="npyp" class="input-field" placeholder="Masukkan NPYP Guru"
                        value="<?php echo e(old('npyp')); ?>">

                    <label class="field-label">Email</label>
                    <input type="email" name="email" class="input-field" placeholder="Masukkan Email Guru"
                        value="<?php echo e(old('email')); ?>">

                    <label class="field-label">Tempat Lahir</label>
                    <input type="text" name="tempat_lahir" class="input-field" placeholder="Masukkan Tempat Lahir"
                        value="<?php echo e(old('tempat_lahir')); ?>">

                    <label class="field-label">Tanggal Lahir</label>
                    <input type="date" name="tanggal_lahir" class="input-field"
                        value="<?php echo e(old('tanggal_lahir')); ?>">
                </div>

                
                <div class="section-card">
                    <div class="section-title">Informasi Tambahan</div>

                    <label class="field-label">Alamat</label>
                    <input type="text" name="alamat" class="input-field" placeholder="Masukkan Alamat Guru"
                        value="<?php echo e(old('alamat')); ?>">

                    <label class="field-label">Jabatan</label>
                    <select name="jabatan" class="input-field">
                        <option value="">Pilih Jabatan</option>
                        <option value="guru" <?php echo e(old('jabatan') == 'guru' ? 'selected' : ''); ?>>Guru</option>
                        <option value="wali kelas" <?php echo e(old('jabatan') == 'wali kelas' ? 'selected' : ''); ?>>Wali Kelas</option>
                        <option value="kepala sekolah" <?php echo e(old('jabatan') == 'kepala sekolah' ? 'selected' : ''); ?>>Kepala Sekolah</option>
                    </select>

                    <label class="field-label">Jenis Kelamin</label>
                    <select name="jenis_kelamin" class="input-field">
                        <option value="">Pilih Jenis Kelamin</option>
                        <option value="laki-laki" <?php echo e(old('jenis_kelamin') == 'laki-laki' ? 'selected' : ''); ?>>Laki-laki</option>
                        <option value="perempuan" <?php echo e(old('jenis_kelamin') == 'perempuan' ? 'selected' : ''); ?>>Perempuan</option>
                    </select>

                    <label class="field-label">No Telepon</label>
                    <input type="tel" name="no_telp" class="input-field" placeholder="Masukkan No Telepon Guru"
                        value="<?php echo e(old('no_telp')); ?>">

                    <label class="field-label">Pendidikan</label>
                    <select name="pendidikan" class="input-field">
                        <option value="">Pilih Pendidikan</option>
                        <option value="SMA" <?php echo e(old('pendidikan') == 'SMA' ? 'selected' : ''); ?>>SMA</option>
                        <option value="SMK" <?php echo e(old('pendidikan') == 'SMK' ? 'selected' : ''); ?>>SMK</option>
                        <option value="MA" <?php echo e(old('pendidikan') == 'MA' ? 'selected' : ''); ?>>MA</option>
                        <option value="MTs" <?php echo e(old('pendidikan') == 'MTs' ? 'selected' : ''); ?>>MTs</option>
                        <option value="D3" <?php echo e(old('pendidikan') == 'D3' ? 'selected' : ''); ?>>D3</option>
                        <option value="S1" <?php echo e(old('pendidikan') == 'S1' ? 'selected' : ''); ?>>S1</option>
                        <option value="S2" <?php echo e(old('pendidikan') == 'S2' ? 'selected' : ''); ?>>S2</option>
                        <option value="S3" <?php echo e(old('pendidikan') == 'S3' ? 'selected' : ''); ?>>S3</option>
                    </select>

                    <label class="field-label">Tanggal Mulai Kerja</label>
                    <input type="date" name="tanggal_mulai_kerja" class="input-field"
                        value="<?php echo e(old('tanggal_mulai_kerja')); ?>">

                    <label class="field-label">Keterangan</label>
                    <input type="text" name="keterangan" class="input-field"
                        placeholder="Contoh: Tata Usaha, Operator Sekolah, dll"
                        value="<?php echo e(old('keterangan')); ?>">
                </div>

            </div>

            
            <div class="mt-2 mb-8">
                <button type="submit"
                    class="w-full py-4 rounded-xl text-white font-bold text-lg tracking-wide
                       bg-gradient-to-r from-blue-500 to-indigo-600
                       hover:from-blue-600 hover:to-indigo-700
                       shadow-lg hover:shadow-xl transition-all duration-200
                       flex items-center justify-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                    Simpan Data Guru
                </button>
            </div>
        </form>

    </div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('Layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\siakad\resources\views/tambahdataguru.blade.php ENDPATH**/ ?>