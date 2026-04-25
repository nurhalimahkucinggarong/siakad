

<?php $__env->startSection('title', 'Kelola User'); ?>

<?php $__env->startSection('content'); ?>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');

        * {
            box-sizing: border-box;
        }

        .ku-wrap {
            font-family: 'Plus Jakarta Sans', sans-serif;
            min-height: 100vh;
            background: #f0f4ff;
            padding: 32px 28px 56px;
        }

        /* ── Header ── */
        .ku-header {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 28px;
        }

        .ku-header-left p {
            font-size: 0.72rem;
            font-weight: 700;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            color: #6366f1;
            margin-bottom: 4px;
        }

        .ku-header-left h1 {
            font-size: 1.9rem;
            font-weight: 800;
            color: #1e1b4b;
            line-height: 1.15;
        }

        .ku-header-left .bar {
            width: 44px;
            height: 4px;
            background: linear-gradient(90deg, #6366f1, #3b82f6);
            border-radius: 4px;
            margin-top: 8px;
        }

        /* ── Stats Row ── */
        .ku-stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(160px, 1fr));
            gap: 14px;
            margin-bottom: 24px;
        }

        .ku-stat-card {
            background: white;
            border-radius: 16px;
            border: 1px solid #e5e7eb;
            padding: 16px 20px;
            display: flex;
            align-items: center;
            gap: 14px;
            box-shadow: 0 2px 12px rgba(99, 102, 241, .06);
            transition: box-shadow .2s, transform .2s;
        }

        .ku-stat-card:hover {
            box-shadow: 0 4px 20px rgba(99, 102, 241, .12);
            transform: translateY(-2px);
        }

        .ku-stat-icon {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .ku-stat-icon svg {
            width: 20px;
            height: 20px;
        }

        .ku-stat-val {
            font-size: 1.5rem;
            font-weight: 800;
            color: #111827;
            line-height: 1;
        }

        .ku-stat-label {
            font-size: 0.72rem;
            font-weight: 600;
            color: #9ca3af;
            margin-top: 3px;
            text-transform: uppercase;
            letter-spacing: 0.06em;
        }

        /* ── Toolbar ── */
        .ku-toolbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 18px;
        }

        .ku-search-wrap {
            position: relative;
            flex: 1;
            min-width: 220px;
            max-width: 360px;
        }

        .ku-search-wrap svg {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            width: 16px;
            height: 16px;
            color: #9ca3af;
        }

        .ku-search {
            width: 100%;
            padding: 10px 14px 10px 38px;
            border: 1.5px solid #e5e7eb;
            border-radius: 10px;
            font-size: 0.875rem;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-weight: 500;
            color: #111827;
            background: white;
            outline: none;
            transition: border-color .2s, box-shadow .2s;
        }

        .ku-search:focus {
            border-color: #6366f1;
            box-shadow: 0 0 0 3px rgba(99, 102, 241, .12);
        }

        .ku-filter-role {
            padding: 10px 14px;
            border: 1.5px solid #e5e7eb;
            border-radius: 10px;
            font-size: 0.875rem;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-weight: 500;
            color: #374151;
            background: white;
            outline: none;
            cursor: pointer;
            transition: border-color .2s;
        }

        .ku-filter-role:focus {
            border-color: #6366f1;
        }

        .btn-add {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: linear-gradient(135deg, #6366f1, #3b82f6);
            color: white;
            font-size: 0.82rem;
            font-weight: 700;
            padding: 10px 20px;
            border-radius: 12px;
            border: none;
            cursor: pointer;
            text-decoration: none;
            transition: opacity .2s, transform .2s;
            white-space: nowrap;
        }

        .btn-add:hover {
            opacity: .88;
            transform: translateY(-1px);
        }

        .btn-add svg {
            width: 16px;
            height: 16px;
        }

        /* ── Table Card ── */
        .ku-table-card {
            background: white;
            border-radius: 20px;
            border: 1px solid #e5e7eb;
            box-shadow: 0 4px 24px rgba(99, 102, 241, .07);
            overflow: hidden;
        }

        .ku-table-wrap {
            overflow-x: auto;
        }

        table.ku-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 0.875rem;
        }

        .ku-table thead tr {
            background: #f8faff;
            border-bottom: 1.5px solid #e5e7eb;
        }

        .ku-table th {
            padding: 13px 18px;
            text-align: left;
            font-size: 0.68rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.09em;
            color: #6b7280;
            white-space: nowrap;
        }

        .ku-table tbody tr {
            border-bottom: 1px solid #f3f4f6;
            transition: background .15s;
        }

        .ku-table tbody tr:last-child {
            border-bottom: none;
        }

        .ku-table tbody tr:hover {
            background: #fafbff;
        }

        .ku-table td {
            padding: 14px 18px;
            color: #374151;
            font-weight: 500;
            vertical-align: middle;
        }

        .ku-tbl-avatar {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            border: 2px solid #e0e7ff;
            object-fit: cover;
            background: #eef2ff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
            font-size: 0.9rem;
            color: #6366f1;
            flex-shrink: 0;
            overflow: hidden;
        }

        .ku-tbl-avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .ku-user-cell {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .ku-user-name {
            font-weight: 700;
            color: #111827;
            font-size: 0.875rem;
        }

        .ku-user-email {
            font-size: 0.72rem;
            color: #9ca3af;
            font-weight: 500;
        }

        /* Badge role */
        .role-badge {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            font-size: 0.72rem;
            font-weight: 700;
            padding: 4px 10px;
            border-radius: 20px;
            white-space: nowrap;
        }

        .role-admin {
            background: #eef2ff;
            color: #6366f1;
            border: 1px solid #c7d2fe;
        }

        .role-guru {
            background: #ecfdf5;
            color: #059669;
            border: 1px solid #a7f3d0;
        }

        .role-wali_kelas {
            background: #fffbeb;
            color: #d97706;
            border: 1px solid #fde68a;
        }

        .role-kepala_sekolah {
            background: #fdf2f8;
            color: #ec4899;
            border: 1px solid #fbcfe8;
        }

        .role-wali_murid {
            background: #eff6ff;
            color: #3b82f6;
            border: 1px solid #bfdbfe;
        }

        /* Badge status */
        .status-badge {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            font-size: 0.72rem;
            font-weight: 700;
            padding: 4px 10px;
            border-radius: 20px;
        }

        .status-aktif {
            background: #ecfdf5;
            color: #059669;
            border: 1px solid #a7f3d0;
        }

        .status-nonaktif {
            background: #fef2f2;
            color: #dc2626;
            border: 1px solid #fecaca;
        }

        .status-dot {
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: currentColor;
        }

        /* Aksi buttons */
        .ku-actions {
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .btn-act {
            width: 32px;
            height: 32px;
            border-radius: 8px;
            border: 1px solid #e5e7eb;
            background: #f9fafb;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            color: #6b7280;
            text-decoration: none;
            transition: background .15s, color .15s, border-color .15s;
        }

        .btn-act svg {
            width: 15px;
            height: 15px;
        }

        .btn-act-edit:hover {
            background: #eef2ff;
            color: #6366f1;
            border-color: #c7d2fe;
        }

        .btn-act-toggle:hover {
            background: #fffbeb;
            color: #d97706;
            border-color: #fde68a;
        }

        .btn-act-del:hover {
            background: #fef2f2;
            color: #dc2626;
            border-color: #fecaca;
        }

        /* Empty state */
        .ku-empty {
            text-align: center;
            padding: 60px 20px;
            color: #9ca3af;
        }

        .ku-empty svg {
            width: 48px;
            height: 48px;
            margin: 0 auto 14px;
            color: #d1d5db;
        }

        .ku-empty p {
            font-size: 0.875rem;
            font-weight: 600;
        }

        /* Pagination */
        .ku-pagination {
            padding: 16px 20px;
            border-top: 1px solid #f3f4f6;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 10px;
        }

        .ku-pagination-info {
            font-size: 0.78rem;
            color: #9ca3af;
            font-weight: 500;
        }

        /* Alert */
        .alert-success {
            background: #ecfdf5;
            border: 1px solid #6ee7b7;
            border-radius: 12px;
            padding: 12px 18px;
            color: #065f46;
            font-size: 0.82rem;
            font-weight: 600;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
            max-width: 900px;
        }

        .alert-success svg {
            width: 18px;
            height: 18px;
            flex-shrink: 0;
        }

        .alert-error {
            background: #fef2f2;
            border: 1px solid #fecaca;
            border-radius: 12px;
            padding: 12px 18px;
            color: #991b1b;
            font-size: 0.82rem;
            font-weight: 600;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
            max-width: 900px;
        }

        .alert-error svg {
            width: 18px;
            height: 18px;
            flex-shrink: 0;
        }

        /* ── Modal ── */
        .modal-overlay {
            position: fixed;
            inset: 0;
            background: rgba(15, 23, 42, .55);
            backdrop-filter: blur(4px);
            z-index: 100;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            opacity: 0;
            pointer-events: none;
            transition: opacity .25s;
        }

        .modal-overlay.open {
            opacity: 1;
            pointer-events: all;
        }

        .modal-box {
            background: white;
            border-radius: 24px;
            width: 100%;
            max-width: 680px;
            max-height: 90vh;
            overflow-y: auto;
            box-shadow: 0 24px 64px rgba(0, 0, 0, .18);
            transform: translateY(24px) scale(.98);
            transition: transform .25s;
        }

        .modal-overlay.open .modal-box {
            transform: translateY(0) scale(1);
        }

        .modal-head {
            padding: 24px 28px 20px;
            border-bottom: 1px solid #f3f4f6;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            background: white;
            z-index: 1;
            border-radius: 24px 24px 0 0;
        }

        .modal-title {
            font-size: 1.05rem;
            font-weight: 800;
            color: #1e1b4b;
        }

        .modal-close {
            width: 36px;
            height: 36px;
            border-radius: 10px;
            border: 1px solid #f3f4f6;
            background: #f9fafb;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            color: #9ca3af;
            transition: background .15s, color .15s;
        }

        .modal-close:hover {
            background: #fee2e2;
            color: #ef4444;
        }

        .modal-close svg {
            width: 18px;
            height: 18px;
        }

        .modal-body {
            padding: 24px 28px 28px;
        }

        .form-grid-2 {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
        }

        @media(max-width:520px) {
            .form-grid-2 {
                grid-template-columns: 1fr;
            }
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .form-group.full {
            grid-column: 1/-1;
        }

        .form-label {
            font-size: 0.72rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.07em;
            color: #6b7280;
        }

        .form-input {
            background: #f9fafb;
            border: 1.5px solid #e5e7eb;
            border-radius: 10px;
            padding: 10px 14px;
            font-size: 0.875rem;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-weight: 500;
            color: #111827;
            outline: none;
            transition: border-color .2s, box-shadow .2s;
            width: 100%;
        }

        .form-input:focus {
            border-color: #6366f1;
            box-shadow: 0 0 0 3px rgba(99, 102, 241, .12);
            background: white;
        }

        select.form-input {
            cursor: pointer;
        }

        .field-hint {
            font-size: 0.7rem;
            color: #9ca3af;
            font-weight: 500;
            margin-top: 3px;
        }

        .modal-footer {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            margin-top: 24px;
            padding-top: 20px;
            border-top: 1px solid #f3f4f6;
        }

        .btn-cancel {
            padding: 10px 20px;
            border-radius: 10px;
            border: 1.5px solid #e5e7eb;
            background: white;
            font-size: 0.82rem;
            font-weight: 700;
            color: #6b7280;
            cursor: pointer;
            font-family: 'Plus Jakarta Sans', sans-serif;
            transition: background .15s;
        }

        .btn-cancel:hover {
            background: #f9fafb;
        }

        .btn-save {
            padding: 10px 24px;
            border-radius: 10px;
            border: none;
            background: linear-gradient(135deg, #6366f1, #3b82f6);
            font-size: 0.82rem;
            font-weight: 700;
            color: white;
            cursor: pointer;
            font-family: 'Plus Jakarta Sans', sans-serif;
            transition: opacity .2s, transform .2s;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-save:hover {
            opacity: .88;
            transform: translateY(-1px);
        }

        .btn-save svg {
            width: 15px;
            height: 15px;
        }

        /* Password toggle */
        .pw-wrap {
            position: relative;
        }

        .pw-wrap .form-input {
            padding-right: 42px;
        }

        .pw-toggle {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            cursor: pointer;
            color: #9ca3af;
            padding: 0;
            display: flex;
            align-items: center;
            transition: color .15s;
        }

        .pw-toggle:hover {
            color: #6366f1;
        }

        .pw-toggle svg {
            width: 17px;
            height: 17px;
        }

        /* Modal hapus */
        .modal-del-box {
            background: white;
            border-radius: 24px;
            width: 100%;
            max-width: 420px;
            box-shadow: 0 24px 64px rgba(0, 0, 0, .18);
            transform: translateY(24px) scale(.98);
            transition: transform .25s;
            padding: 32px 28px;
            text-align: center;
        }

        .modal-overlay.open .modal-del-box {
            transform: translateY(0) scale(1);
        }

        .del-icon {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            background: #fef2f2;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 16px;
        }

        .del-icon svg {
            width: 28px;
            height: 28px;
            color: #ef4444;
        }

        .del-title {
            font-size: 1.1rem;
            font-weight: 800;
            color: #111827;
            margin-bottom: 8px;
        }

        .del-sub {
            font-size: 0.85rem;
            color: #6b7280;
            font-weight: 500;
            line-height: 1.5;
        }

        .del-actions {
            display: flex;
            gap: 10px;
            margin-top: 24px;
            justify-content: center;
        }

        .btn-del-confirm {
            padding: 10px 24px;
            border-radius: 10px;
            border: none;
            background: linear-gradient(135deg, #ef4444, #dc2626);
            font-size: 0.82rem;
            font-weight: 700;
            color: white;
            cursor: pointer;
            font-family: 'Plus Jakarta Sans', sans-serif;
            transition: opacity .2s;
        }

        .btn-del-confirm:hover {
            opacity: .85;
        }
    </style>

    <div class="ku-wrap">

        
        <div class="ku-header">
            <div class="ku-header-left">
                <p>Sistem Informasi Akademik</p>
                <h1>Kelola User</h1>
                <div class="bar"></div>
            </div>
            <a href="<?php echo e(route('profil.index')); ?>" class="btn-add"
                style="background:linear-gradient(135deg,#374151,#6b7280);margin-top:8px;">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                </svg>
                Kembali
            </a>
        </div>

        
        <?php if(session('success')): ?>
            <div class="alert-success">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <?php echo e(session('success')); ?>

            </div>
        <?php endif; ?>
        <?php if(session('error')): ?>
            <div class="alert-error">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <?php echo e(session('error')); ?>

            </div>
        <?php endif; ?>

        
        <div class="ku-stats">
            <?php
                $roleStats = [
                    ['label' => 'Total User', 'count' => $users->total(), 'color' => '#eef2ff', 'text' => '#6366f1'],
                    [
                        'label' => 'Admin',
                        'count' => $users->getCollection()->where('role', 'admin')->count(),
                        'color' => '#eef2ff',
                        'text' => '#6366f1',
                    ],
                    [
                        'label' => 'Guru',
                        'count' => $users->getCollection()->where('role', 'guru')->count(),
                        'color' => '#ecfdf5',
                        'text' => '#059669',
                    ],
                    [
                        'label' => 'Wali Kelas',
                        'count' => $users->getCollection()->where('role', 'wali_kelas')->count(),
                        'color' => '#fffbeb',
                        'text' => '#d97706',
                    ],
                    [
                        'label' => 'Kepala Sekolah',
                        'count' => $users->getCollection()->where('role', 'kepala_sekolah')->count(),
                        'color' => '#fdf2f8',
                        'text' => '#ec4899',
                    ],
                    [
                        'label' => 'Wali Murid',
                        'count' => $users->getCollection()->where('role', 'wali_murid')->count(),
                        'color' => '#eff6ff',
                        'text' => '#3b82f6',
                    ],
                ];
            ?>
            <?php $__currentLoopData = $roleStats; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $stat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="ku-stat-card">
                    <div class="ku-stat-icon" style="background:<?php echo e($stat['color']); ?>;color:<?php echo e($stat['text']); ?>;">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                        </svg>
                    </div>
                    <div>
                        <div class="ku-stat-val"><?php echo e($stat['count']); ?></div>
                        <div class="ku-stat-label"><?php echo e($stat['label']); ?></div>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>

        
        <div class="ku-toolbar">
            <form method="GET" action="<?php echo e(route('kelolaakses.index')); ?>"
                style="display:flex;align-items:center;gap:10px;flex-wrap:wrap;flex:1;">
                <div class="ku-search-wrap">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                    <input type="text" name="search" class="ku-search" placeholder="Cari nama, email, username..."
                        value="<?php echo e(request('search')); ?>">
                </div>
                <select name="role" class="ku-filter-role" onchange="this.form.submit()">
                    <option value="">Semua Role</option>
                    <option value="admin" <?php echo e(request('role') == 'admin' ? 'selected' : ''); ?>>Admin</option>
                    <option value="guru" <?php echo e(request('role') == 'guru' ? 'selected' : ''); ?>>Guru</option>
                    <option value="wali_kelas" <?php echo e(request('role') == 'wali_kelas' ? 'selected' : ''); ?>>Wali Kelas</option>
                    <option value="kepala_sekolah" <?php echo e(request('role') == 'kepala_sekolah' ? 'selected' : ''); ?>>Kepala
                        Sekolah
                    </option>
                    <option value="wali_murid" <?php echo e(request('role') == 'wali_murid' ? 'selected' : ''); ?>>Wali Murid</option>
                </select>
                <select name="status" class="ku-filter-role" onchange="this.form.submit()">
                    <option value="">Semua Status</option>
                    <option value="1" <?php echo e(request('status') === '1' ? 'selected' : ''); ?>>Aktif</option>
                    <option value="0" <?php echo e(request('status') === '0' ? 'selected' : ''); ?>>Nonaktif</option>
                </select>
                <?php if(request('search') || request('role') || (request('status') !== null && request('status') !== '')): ?>
                    <a href="<?php echo e(route('kelolaakses.index')); ?>" class="btn-cancel"
                        style="text-decoration:none;padding:10px 16px;">Reset</a>
                <?php endif; ?>
            </form>
            <?php if (\Illuminate\Support\Facades\Blade::check('hasanyrole', 'admin')): ?>
                <button class="btn-add" onclick="openModalTambah()">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    Tambah User
                </button>
            <?php endif; ?>
        </div>

        
        <div class="ku-table-card">
            <div class="ku-table-wrap">
                <table class="ku-table">
                    <thead>
                        <tr>
                            <th style="width:44px;">#</th>
                            <th>Pengguna</th>
                            <th>Username</th>
                            <th>Role</th>
                            <th>Linked To</th>
                            <th>Status</th>
                            <?php if (\Illuminate\Support\Facades\Blade::check('hasanyrole', 'admin')): ?>
                                <th style="text-align:center;">Aksi</th>
                            <?php endif; ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__empty_1 = true; $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr>
                                <td style="color:#9ca3af;font-size:0.8rem;font-weight:600;">
                                    <?php echo e($users->firstItem() + $i); ?>

                                </td>
                                <td>
                                    <div class="ku-user-cell">
                                        <div class="ku-tbl-avatar">
                                            <?php if($user->foto): ?>
                                                <img src="<?php echo e($user->foto_url); ?>" alt="<?php echo e($user->name); ?>">
                                            <?php else: ?>
                                                <?php echo e(strtoupper(substr($user->name ?? 'A', 0, 1))); ?>

                                            <?php endif; ?>
                                        </div>
                                        <div>
                                            <div class="ku-user-name"><?php echo e($user->name); ?></div>
                                            <div class="ku-user-email"><?php echo e($user->email); ?></div>
                                        </div>
                                    </div>
                                </td>
                                <td style="color:#6b7280;"><?php echo e($user->username ?? '-'); ?></td>
                                <td>
                                    <span class="role-badge role-<?php echo e($user->role); ?>">
                                        <?php echo e(ucfirst(str_replace('_', ' ', $user->role))); ?>

                                    </span>
                                </td>

                                
                                <td style="font-size:0.8rem;">
                                    <?php if(in_array($user->role, ['wali_kelas', 'guru']) && $user->guru_id): ?>
                                        <?php $linkedGuru = $guruList->firstWhere('id', $user->guru_id); ?>
                                        <?php if($linkedGuru): ?>
                                            <span style="color:#059669;font-weight:600;"><?php echo e($linkedGuru->nama); ?></span>
                                        <?php else: ?>
                                            <span style="color:#ef4444;">ID tidak ditemukan</span>
                                        <?php endif; ?>
                                    <?php elseif(in_array($user->role, ['wali_kelas', 'guru'])): ?>
                                        <span style="color:#ef4444;font-weight:600;">⚠ Belum diset</span>
                                    <?php elseif($user->role === 'wali_murid' && $user->siswa_id): ?>
                                        <?php $linkedSiswa = $siswaList->firstWhere('id', $user->siswa_id); ?>
                                        <?php if($linkedSiswa): ?>
                                            <span style="color:#3b82f6;font-weight:600;">
                                                <?php echo e($linkedSiswa->nama_lengkap); ?>

                                                <span style="color:#9ca3af;font-weight:400;">
                                                    (<?php echo e($linkedSiswa->kelas->nama_kelas ?? '-'); ?>)
                                                </span>
                                            </span>
                                        <?php else: ?>
                                            <span style="color:#ef4444;">ID tidak ditemukan</span>
                                        <?php endif; ?>
                                    <?php elseif($user->role === 'wali_murid'): ?>
                                        <span style="color:#ef4444;font-weight:600;">⚠ Belum diset</span>
                                    <?php else: ?>
                                        <span style="color:#d1d5db;">—</span>
                                    <?php endif; ?>
                                </td>

                                <td>
                                    <span
                                        class="status-badge <?php echo e($user->is_active ? 'status-aktif' : 'status-nonaktif'); ?>">
                                        <span class="status-dot"></span>
                                        <?php echo e($user->is_active ? 'Aktif' : 'Nonaktif'); ?>

                                    </span>
                                </td>
                                <td>
                                    <div class="ku-actions" style="justify-content:center;">
                                        <?php if (\Illuminate\Support\Facades\Blade::check('hasanyrole', 'admin')): ?>
                                            
                                            <button class="btn-act btn-act-edit" title="Edit"
                                                onclick="openModalEdit(
                                                    <?php echo e($user->id); ?>,
                                                    '<?php echo e(addslashes($user->name)); ?>',
                                                    '<?php echo e(addslashes($user->username ?? '')); ?>',
                                                    '<?php echo e(addslashes($user->email)); ?>',
                                                    '<?php echo e($user->role); ?>',
                                                    <?php echo e($user->is_active ? 1 : 0); ?>,
                                                    <?php echo e($user->guru_id ?? 'null'); ?>,
                                                    <?php echo e(optional(\App\Models\Kelas::where('wali_kelas_id', $user->id)->first())->id ?? 'null'); ?>,
                                                    <?php echo e($user->siswa_id ?? 'null'); ?>

                                                )">
                                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                                </svg>
                                            </button>

                                            
                                            <form method="POST" action="<?php echo e(route('kelolaakses.toggle', $user->id)); ?>"
                                                style="display:inline;">
                                                <?php echo csrf_field(); ?> <?php echo method_field('PATCH'); ?>
                                                <button type="submit" class="btn-act btn-act-toggle"
                                                    title="<?php echo e($user->is_active ? 'Nonaktifkan' : 'Aktifkan'); ?>">
                                                    <?php if($user->is_active): ?>
                                                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                                stroke-width="2"
                                                                d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636" />
                                                        </svg>
                                                    <?php else: ?>
                                                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                                stroke-width="2"
                                                                d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                        </svg>
                                                    <?php endif; ?>
                                                </button>
                                            </form>
                                        <?php endif; ?>

                                        
                                        <?php if($user->id !== Auth::id()): ?>
                                            <?php if (\Illuminate\Support\Facades\Blade::check('hasanyrole', 'admin')): ?>
                                                <button class="btn-act btn-act-del" title="Hapus"
                                                    onclick="openModalHapus(<?php echo e($user->id); ?>, '<?php echo e(addslashes($user->name)); ?>')">
                                                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                            d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                    </svg>
                                                </button>
                                            <?php endif; ?>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="7">
                                    <div class="ku-empty">
                                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                                d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                                        </svg>
                                        <p>Tidak ada user yang ditemukan</p>
                                    </div>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <?php if($users->hasPages()): ?>
                <div class="ku-pagination">
                    <div class="ku-pagination-info">
                        Menampilkan <?php echo e($users->firstItem()); ?>–<?php echo e($users->lastItem()); ?> dari <?php echo e($users->total()); ?> user
                    </div>
                    <?php echo e($users->appends(request()->query())->links()); ?>

                </div>
            <?php endif; ?>
        </div>

    </div><!-- end ku-wrap -->


    
    <div class="modal-overlay" id="modalTambah">
        <div class="modal-box">
            <div class="modal-head">
                <div class="modal-title">Tambah User Baru</div>
                <button class="modal-close" onclick="closeModal('modalTambah')">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
            <div class="modal-body">
                <form action="<?php echo e(route('kelolaakses.store')); ?>" method="POST">
                    <?php echo csrf_field(); ?>
                    <div class="form-grid-2">

                        <div class="form-group full">
                            <label class="form-label">Nama Lengkap <span style="color:#ef4444;">*</span></label>
                            <input type="text" name="name" class="form-input" value="<?php echo e(old('name')); ?>"
                                placeholder="Masukkan nama lengkap" required>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Username</label>
                            <input type="text" name="username" class="form-input" value="<?php echo e(old('username')); ?>"
                                placeholder="Masukkan username">
                        </div>

                        <div class="form-group">
                            <label class="form-label">Email <span style="color:#ef4444;">*</span></label>
                            <input type="email" name="email" class="form-input" value="<?php echo e(old('email')); ?>"
                                placeholder="contoh@email.com" required>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Role <span style="color:#ef4444;">*</span></label>
                            <select name="role" id="tambahRole" class="form-input" required
                                onchange="toggleRoleFields('tambahRole', 'tambah')">
                                <option value="">-- Pilih Role --</option>
                                <option value="admin" <?php echo e(old('role') == 'admin' ? 'selected' : ''); ?>>Admin</option>
                                <option value="guru" <?php echo e(old('role') == 'guru' ? 'selected' : ''); ?>>Guru</option>
                                <option value="wali_kelas" <?php echo e(old('role') == 'wali_kelas' ? 'selected' : ''); ?>>Wali Kelas
                                </option>
                                <option value="kepala_sekolah" <?php echo e(old('role') == 'kepala_sekolah' ? 'selected' : ''); ?>>
                                    Kepala
                                    Sekolah</option>
                                <option value="wali_murid" <?php echo e(old('role') == 'wali_murid' ? 'selected' : ''); ?>>Wali Murid
                                </option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Status</label>
                            <select name="is_active" class="form-input">
                                <option value="1" selected>Aktif</option>
                                <option value="0">Nonaktif</option>
                            </select>
                        </div>

                        
                        <div class="form-group full" id="wrapGuruTambah"
                            style="display:<?php echo e(in_array(old('role'), ['guru', 'wali_kelas']) ? 'flex' : 'none'); ?>;flex-direction:column;gap:6px;">
                            <label class="form-label">Link ke Data Guru <span style="color:#ef4444;">*</span></label>
                            <select name="guru_id" class="form-input">
                                <option value="">-- Pilih Guru --</option>
                                <?php $__currentLoopData = $guruList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $guru): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($guru->id); ?>"
                                        <?php echo e(old('guru_id') == $guru->id ? 'selected' : ''); ?>>
                                        <?php echo e($guru->nama); ?>

                                    </option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                            <span class="field-hint">Wajib diisi untuk role Guru &amp; Wali Kelas agar filter kelas
                                berfungsi.</span>
                        </div>

                        
                        <div class="form-group full" id="wrapKelasTambah"
                            style="display:<?php echo e(old('role') === 'wali_kelas' ? 'flex' : 'none'); ?>;flex-direction:column;gap:6px;">
                            <label class="form-label">Kelas yang Diampu <span style="color:#ef4444;">*</span></label>
                            <select name="kelas_id" class="form-input">
                                <option value="">-- Pilih Kelas --</option>
                                <?php $__currentLoopData = $kelasList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $kelas): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($kelas->id); ?>"
                                        <?php echo e(old('kelas_id') == $kelas->id ? 'selected' : ''); ?>>
                                        <?php echo e($kelas->nama_kelas); ?>

                                        <?php if($kelas->wali_kelas_id): ?>
                                            (sudah ada wali kelas)
                                        <?php endif; ?>
                                    </option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                            <span class="field-hint">Wali kelas otomatis ter-assign ke kelas ini.</span>
                        </div>

                        
                        <div class="form-group full" id="wrapSiswaTambah"
                            style="display:<?php echo e(old('role') === 'wali_murid' ? 'flex' : 'none'); ?>;flex-direction:column;gap:6px;">
                            <label class="form-label">Anak (Siswa) <span style="color:#ef4444;">*</span></label>
                            <select name="siswa_id" class="form-input">
                                <option value="">-- Pilih Siswa --</option>
                                <?php $__currentLoopData = $siswaList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $siswa): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($siswa->id); ?>"
                                        <?php echo e(old('siswa_id') == $siswa->id ? 'selected' : ''); ?>>
                                        <?php echo e($siswa->nama_lengkap); ?> — <?php echo e($siswa->kelas->nama_kelas ?? 'Tanpa Kelas'); ?>

                                    </option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                            <span class="field-hint">Pilih siswa yang merupakan anak dari wali murid ini.</span>
                        </div>

                        <div class="form-group full">
                            <label class="form-label">Password <span style="color:#ef4444;">*</span></label>
                            <div class="pw-wrap">
                                <input type="password" name="password" id="tambahPw" class="form-input"
                                    placeholder="Minimal 8 karakter" required>
                                <button type="button" class="pw-toggle" onclick="togglePw('tambahPw',this)"
                                    tabindex="-1">
                                    <svg class="eye-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                    </svg>
                                </button>
                            </div>
                        </div>

                        <div class="form-group full">
                            <label class="form-label">Konfirmasi Password <span style="color:#ef4444;">*</span></label>
                            <div class="pw-wrap">
                                <input type="password" name="password_confirmation" id="tambahPwConf" class="form-input"
                                    placeholder="Ulangi password" required>
                                <button type="button" class="pw-toggle" onclick="togglePw('tambahPwConf',this)"
                                    tabindex="-1">
                                    <svg class="eye-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                    </svg>
                                </button>
                            </div>
                        </div>

                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn-cancel" onclick="closeModal('modalTambah')">Batal</button>
                        <button type="submit" class="btn-save">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M5 13l4 4L19 7" />
                            </svg>
                            Simpan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>


    
    <div class="modal-overlay" id="modalEdit">
        <div class="modal-box">
            <div class="modal-head">
                <div class="modal-title">Edit User</div>
                <button class="modal-close" onclick="closeModal('modalEdit')">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
            <div class="modal-body">
                <form id="formEdit" action="" method="POST">
                    <?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>
                    <div class="form-grid-2">

                        <div class="form-group full">
                            <label class="form-label">Nama Lengkap <span style="color:#ef4444;">*</span></label>
                            <input type="text" name="name" id="editName" class="form-input"
                                placeholder="Masukkan nama lengkap" required>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Username</label>
                            <input type="text" name="username" id="editUsername" class="form-input"
                                placeholder="Masukkan username">
                        </div>

                        <div class="form-group">
                            <label class="form-label">Email <span style="color:#ef4444;">*</span></label>
                            <input type="email" name="email" id="editEmail" class="form-input"
                                placeholder="contoh@email.com" required>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Role <span style="color:#ef4444;">*</span></label>
                            <select name="role" id="editRole" class="form-input" required
                                onchange="toggleRoleFields('editRole', 'edit')">
                                <option value="admin">Admin</option>
                                <option value="guru">Guru</option>
                                <option value="wali_kelas">Wali Kelas</option>
                                <option value="kepala_sekolah">Kepala Sekolah</option>
                                <option value="wali_murid">Wali Murid</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Status</label>
                            <select name="is_active" id="editStatus" class="form-input">
                                <option value="1">Aktif</option>
                                <option value="0">Nonaktif</option>
                            </select>
                        </div>

                        
                        <div class="form-group full" id="wrapGuruEdit"
                            style="display:none;flex-direction:column;gap:6px;">
                            <label class="form-label">Link ke Data Guru <span style="color:#ef4444;">*</span></label>
                            <select name="guru_id" id="editGuruId" class="form-input">
                                <option value="">-- Pilih Guru --</option>
                                <?php $__currentLoopData = $guruList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $guru): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($guru->id); ?>"><?php echo e($guru->nama); ?></option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                            <span class="field-hint">Wajib diisi untuk role Guru &amp; Wali Kelas agar filter kelas
                                berfungsi.</span>
                        </div>

                        
                        <div class="form-group full" id="wrapKelasEdit"
                            style="display:none;flex-direction:column;gap:6px;">
                            <label class="form-label">Kelas yang Diampu</label>
                            <select name="kelas_id" id="editKelasId" class="form-input">
                                <option value="">-- Pilih Kelas --</option>
                                <?php $__currentLoopData = $kelasList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $kelas): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($kelas->id); ?>">
                                        <?php echo e($kelas->nama_kelas); ?>

                                        <?php if($kelas->wali_kelas_id): ?>
                                            (sudah ada wali kelas)
                                        <?php endif; ?>
                                    </option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                            <span class="field-hint">Wali kelas otomatis ter-assign ke kelas ini.</span>
                        </div>

                        
                        <div class="form-group full" id="wrapSiswaEdit"
                            style="display:none;flex-direction:column;gap:6px;">
                            <label class="form-label">Anak (Siswa)</label>
                            <select name="siswa_id" id="editSiswaId" class="form-input">
                                <option value="">-- Pilih Siswa --</option>
                                <?php $__currentLoopData = $siswaList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $siswa): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($siswa->id); ?>">
                                        <?php echo e($siswa->nama_lengkap); ?> — <?php echo e($siswa->kelas->nama_kelas ?? 'Tanpa Kelas'); ?>

                                    </option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                            <span class="field-hint">Pilih siswa yang merupakan anak dari wali murid ini.</span>
                        </div>

                        <div class="form-group full">
                            <label class="form-label">
                                Password Baru
                                <span style="color:#9ca3af;font-weight:400;text-transform:none;">(kosongkan jika tidak
                                    ingin ganti)</span>
                            </label>
                            <div class="pw-wrap">
                                <input type="password" name="password" id="editPw" class="form-input"
                                    placeholder="Masukkan password baru">
                                <button type="button" class="pw-toggle" onclick="togglePw('editPw',this)"
                                    tabindex="-1">
                                    <svg class="eye-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                    </svg>
                                </button>
                            </div>
                        </div>

                        <div class="form-group full">
                            <label class="form-label">Konfirmasi Password</label>
                            <div class="pw-wrap">
                                <input type="password" name="password_confirmation" id="editPwConf" class="form-input"
                                    placeholder="Ulangi password baru">
                                <button type="button" class="pw-toggle" onclick="togglePw('editPwConf',this)"
                                    tabindex="-1">
                                    <svg class="eye-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                    </svg>
                                </button>
                            </div>
                        </div>

                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn-cancel" onclick="closeModal('modalEdit')">Batal</button>
                        <button type="submit" class="btn-save">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M5 13l4 4L19 7" />
                            </svg>
                            Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>


    
    <div class="modal-overlay" id="modalHapus">
        <div class="modal-del-box">
            <div class="del-icon">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                </svg>
            </div>
            <div class="del-title">Hapus User?</div>
            <div class="del-sub">
                User <strong id="delUserName"></strong> akan dihapus secara permanen.
                Tindakan ini tidak dapat dibatalkan.
            </div>
            <div class="del-actions">
                <button class="btn-cancel" onclick="closeModal('modalHapus')">Batal</button>
                <form id="formHapus" action="" method="POST" style="display:inline;">
                    <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                    <button type="submit" class="btn-del-confirm">Ya, Hapus</button>
                </form>
            </div>
        </div>
    </div>


    <script>
        /* ── Password toggle ── */
        function togglePw(inputId, btn) {
            const input = document.getElementById(inputId);
            const isHidden = input.type === 'password';
            input.type = isHidden ? 'text' : 'password';
            btn.innerHTML = isHidden ?
                `<svg class="eye-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                     <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                       d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.542-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.542 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/></svg>` :
                `<svg class="eye-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                     <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                       d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                     <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                       d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>`;
        }

        /* ── Toggle field berdasarkan role ── */
        function toggleRoleFields(roleSelectId, prefix) {
            const role = document.getElementById(roleSelectId).value;

            const wrapGuru = document.getElementById('wrapGuru' + capitalize(prefix));
            const wrapKelas = document.getElementById('wrapKelas' + capitalize(prefix));
            const wrapSiswa = document.getElementById('wrapSiswa' + capitalize(prefix));

            if (wrapGuru) wrapGuru.style.display = (role === 'guru' || role === 'wali_kelas') ? 'flex' : 'none';
            if (wrapKelas) wrapKelas.style.display = (role === 'wali_kelas') ? 'flex' : 'none';
            if (wrapSiswa) wrapSiswa.style.display = (role === 'wali_murid') ? 'flex' : 'none';
        }

        function capitalize(str) {
            return str.charAt(0).toUpperCase() + str.slice(1);
        }

        /* ── Modal helpers ── */
        function openModal(id) {
            document.getElementById(id).classList.add('open');
            document.body.style.overflow = 'hidden';
        }

        function closeModal(id) {
            document.getElementById(id).classList.remove('open');
            document.body.style.overflow = '';
        }

        ['modalTambah', 'modalEdit', 'modalHapus'].forEach(id => {
            document.getElementById(id).addEventListener('click', function(e) {
                if (e.target === this) closeModal(id);
            });
        });

        function openModalTambah() {
            openModal('modalTambah');
        }

        /* ── Open Edit Modal ── */
        function openModalEdit(id, name, username, email, role, isActive, guruId, kelasId, siswaId) {
            document.getElementById('formEdit').action = "<?php echo e(url('kelolaakses')); ?>/" + id;
            document.getElementById('editName').value = name;
            document.getElementById('editUsername').value = username;
            document.getElementById('editEmail').value = email;
            document.getElementById('editRole').value = role;
            document.getElementById('editStatus').value = isActive;
            document.getElementById('editGuruId').value = guruId ?? '';
            document.getElementById('editKelasId').value = kelasId ?? '';
            document.getElementById('editSiswaId').value = siswaId ?? '';

            // Tampilkan/sembunyikan field sesuai role
            toggleRoleFields('editRole', 'edit');

            openModal('modalEdit');
        }

        function openModalHapus(id, name) {
            document.getElementById('formHapus').action = "<?php echo e(url('kelolaakses')); ?>/" + id;
            document.getElementById('delUserName').textContent = name;
            openModal('modalHapus');
        }

        <?php if($errors->any()): ?>
            <?php if(old('_method') === 'PUT'): ?>
                openModal('modalEdit');
            <?php else: ?>
                openModal('modalTambah');
            <?php endif; ?>
        <?php endif; ?>
    </script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('Layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\siakad\resources\views/kelolaakses.blade.php ENDPATH**/ ?>