

<?php $__env->startSection('title', 'Profil'); ?>

<?php $__env->startSection('content'); ?>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');

        .profil-wrap {
            font-family: 'Plus Jakarta Sans', sans-serif;
            min-height: 100vh;
            background: #f0f4ff;
            padding: 32px 28px 56px;
        }

        /* ── Header ── */
        .profil-page-header {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 32px;
        }

        .profil-page-header-left p {
            font-size: 0.72rem;
            font-weight: 700;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            color: #6366f1;
            margin-bottom: 4px;
        }

        .profil-page-header-left h1 {
            font-size: 1.9rem;
            font-weight: 800;
            color: #1e1b4b;
            line-height: 1.15;
        }

        .profil-page-header-left .bar {
            width: 44px;
            height: 4px;
            background: linear-gradient(90deg, #6366f1, #3b82f6);
            border-radius: 4px;
            margin-top: 8px;
        }

        /* ── Card ── */
        .profil-card {
            background: white;
            border-radius: 24px;
            border: 1px solid #e5e7eb;
            box-shadow: 0 4px 24px rgba(99, 102, 241, .08);
            overflow: hidden;
            max-width: 1100px;
        }

        /* ── Banner ── */
        .profil-banner {
            height: 200px;
            background-image: url("<?php echo e(asset('images/background_smk.jpg')); ?>");
            background-size: cover;
            background-position: center;
            position: relative;
            overflow: visible;
        }

        .profil-banner::before {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(135deg, rgba(30, 58, 95, 0.7) 0%, rgba(79, 70, 229, 0.5) 100%);
            border-radius: 24px 24px 0 0;
        }

        .profil-banner-pattern {
            display: none;
        }

        /* ── Avatar ── */
        .profil-avatar-wrap {
            position: absolute;
            bottom: -55px;
            left: 32px;
            z-index: 2;
        }

        .profil-avatar-container {
            position: relative;
            width: 110px;
            height: 110px;
            cursor: pointer;
        }

        .profil-avatar {
            width: 110px;
            height: 110px;
            border-radius: 50%;
            border: 4px solid white;
            object-fit: cover;
            background: #e0e7ff;
            box-shadow: 0 4px 16px rgba(0, 0, 0, .15);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2.4rem;
            font-weight: 800;
            color: #6366f1;
            overflow: hidden;
        }

        .profil-avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .avatar-overlay {
            position: absolute;
            inset: 0;
            border-radius: 50%;
            background: rgba(0, 0, 0, 0.45);
            display: flex;
            align-items: center;
            justify-content: center;
            opacity: 0;
            transition: opacity .2s;
            border: 4px solid white;
            cursor: pointer;
        }

        .profil-avatar-container:hover .avatar-overlay {
            opacity: 1;
        }

        .avatar-overlay svg {
            width: 24px;
            height: 24px;
            color: white;
        }

        /* ── Body ── */
        .profil-body {
            padding: 80px 36px 36px 36px;
        }

        .profil-name-row {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 28px;
            padding-bottom: 24px;
            padding-left: 4px;
            border-bottom: 1px solid #f3f4f6;
        }

        .profil-name {
            font-size: 1.6rem;
            font-weight: 800;
            color: #111827;
            line-height: 1.2;
        }

        .profil-role-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: #eef2ff;
            color: #6366f1;
            font-size: 0.78rem;
            font-weight: 700;
            padding: 6px 14px;
            border-radius: 20px;
            border: 1px solid #c7d2fe;
            margin-top: 6px;
        }

        .profil-role-badge svg {
            width: 14px;
            height: 14px;
        }

        .btn-edit {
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
            transition: opacity .2s, transform .2s;
            text-decoration: none;
        }

        .btn-edit:hover {
            opacity: .88;
            transform: translateY(-1px);
        }

        .btn-edit svg {
            width: 16px;
            height: 16px;
        }

        /* ── Section Title ── */
        .profil-section-title {
            font-size: 0.68rem;
            font-weight: 700;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            color: #9ca3af;
            margin-bottom: 16px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .profil-section-title::after {
            content: '';
            flex: 1;
            height: 1px;
            background: #f3f4f6;
        }

        /* ── Info Grid ── */
        .profil-info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(380px, 1fr));
            gap: 14px;
            margin-bottom: 28px;
        }

        .profil-info-item {
            background: #f9fafb;
            border: 1px solid #f3f4f6;
            border-radius: 14px;
            padding: 14px 18px;
            display: flex;
            align-items: flex-start;
            gap: 14px;
            transition: border-color .2s, box-shadow .2s;
        }

        .profil-info-item:hover {
            border-color: #c7d2fe;
            box-shadow: 0 2px 12px rgba(99, 102, 241, .07);
        }

        .profil-info-icon {
            width: 38px;
            height: 38px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            background: #eef2ff;
            color: #6366f1;
        }

        .profil-info-icon svg {
            width: 18px;
            height: 18px;
        }

        .profil-info-label {
            font-size: 0.7rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.07em;
            color: #9ca3af;
            margin-bottom: 4px;
        }

        .profil-info-value {
            font-size: 0.9rem;
            font-weight: 600;
            color: #111827;
            word-break: break-word;
        }

        .profil-info-value.empty {
            color: #d1d5db;
            font-style: italic;
            font-weight: 400;
        }

        /* ── Modal Edit ── */
        .modal-overlay {
            position: fixed;
            inset: 0;
            background: rgba(15, 23, 42, 0.55);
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
            max-width: 780px;
            max-height: 90vh;
            overflow-y: auto;
            box-shadow: 0 24px 64px rgba(0, 0, 0, .18);
            transform: translateY(24px) scale(0.98);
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

        /* ── Upload Foto di Modal ── */
        .upload-zone {
            border: 2px dashed #c7d2fe;
            border-radius: 16px;
            padding: 24px;
            text-align: center;
            cursor: pointer;
            transition: border-color .2s, background .2s;
            margin-bottom: 24px;
            position: relative;
        }

        .upload-zone:hover {
            border-color: #6366f1;
            background: #f5f3ff;
        }

        .upload-zone input[type=file] {
            position: absolute;
            inset: 0;
            opacity: 0;
            cursor: pointer;
            width: 100%;
            height: 100%;
        }

        .upload-preview {
            width: 72px;
            height: 72px;
            border-radius: 50%;
            object-fit: cover;
            margin: 0 auto 10px;
            border: 3px solid #e0e7ff;
            display: block;
        }

        .upload-zone-label {
            font-size: 0.82rem;
            font-weight: 600;
            color: #6366f1;
        }

        .upload-zone-sub {
            font-size: 0.72rem;
            color: #9ca3af;
            margin-top: 4px;
        }

        /* ── Form Fields ── */
        .form-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 16px;
        }

        @media (max-width: 520px) {
            .form-grid {
                grid-template-columns: 1fr;
            }
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .form-group.full {
            grid-column: 1 / -1;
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
            box-sizing: border-box;
        }

        .form-input:focus {
            border-color: #6366f1;
            box-shadow: 0 0 0 3px rgba(99, 102, 241, .12);
            background: white;
        }

        select.form-input {
            cursor: pointer;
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

        /* ── Alert ── */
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
        }

        .alert-success svg {
            width: 18px;
            height: 18px;
            flex-shrink: 0;
        }
    </style>

    <div class="profil-wrap">

        
        <div class="profil-page-header">
            <div class="profil-page-header-left">
                <p>Sistem Informasi Akademik</p>
                <h1>Profil Pengguna</h1>
                <div class="bar"></div>
            </div>
        </div>

        
        <?php if(session('success')): ?>
            <div class="alert-success" style="max-width:900px;">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <?php echo e(session('success')); ?>

            </div>
        <?php endif; ?>

        
        <div class="profil-card">

            
            <div class="profil-banner">
                <div class="profil-banner-pattern"></div>
                <div class="profil-avatar-wrap">
                    <div class="profil-avatar-container" onclick="openModal()">
                        <div class="profil-avatar" id="avatarDisplay">
                            <?php if(Auth::user()->foto): ?>
                                <img src="<?php echo e(Auth::user()->foto_url); ?>" alt="Foto Profil" id="avatarImg">
                            <?php else: ?>
                                <span id="avatarInitial"><?php echo e(strtoupper(substr(Auth::user()->name ?? 'A', 0, 1))); ?></span>
                            <?php endif; ?>
                        </div>
                        <div class="avatar-overlay">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M15 13a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                        </div>
                    </div>
                </div>
            </div>

            
            <div class="profil-body">


                
                <div class="profil-name-row">
                    <div>
                        <div class="profil-name"><?php echo e(Auth::user()->name ?? '-'); ?></div>
                        <div class="profil-role-badge">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z" />
                            </svg>
                            <?php echo e(ucfirst(str_replace('_', ' ', Auth::user()->role ?? 'Administrator'))); ?>

                        </div>
                    </div>

                    
                    <div style="display:flex;gap:10px;flex-wrap:wrap;align-items:center;">

                        <?php if(in_array(Auth::user()->role, ['admin', 'kepala_sekolah'])): ?>
                            <a href="<?php echo e(route('kelolaakses.index')); ?>" class="btn-edit"
                                style="background:linear-gradient(135deg,#0f766e,#0d9488);">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                                Kelola User
                            </a>
                        <?php endif; ?>

                        <button class="btn-edit" onclick="openModal()">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                            </svg>
                            Edit Profil
                        </button>

                    </div>
                </div>

                
                <div class="profil-section-title">Informasi Akun</div>
                <div class="profil-info-grid">

                    <div class="profil-info-item">
                        <div class="profil-info-icon">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                            </svg>
                        </div>
                        <div>
                            <div class="profil-info-label">Nama Lengkap</div>
                            <div class="profil-info-value <?php echo e(!Auth::user()->name ? 'empty' : ''); ?>">
                                <?php echo e(Auth::user()->name ?? 'Belum diisi'); ?>

                            </div>
                        </div>
                    </div>

                    <div class="profil-info-item">
                        <div class="profil-info-icon" style="background:#fffbeb;color:#f59e0b;">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207" />
                            </svg>
                        </div>
                        <div>
                            <div class="profil-info-label">Username</div>
                            <div class="profil-info-value <?php echo e(!Auth::user()->username ? 'empty' : ''); ?>">
                                <?php echo e(Auth::user()->username ?? 'Belum diisi'); ?>

                            </div>
                        </div>
                    </div>

                    <div class="profil-info-item">
                        <div class="profil-info-icon" style="background:#fdf2f8;color:#ec4899;">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                            </svg>
                        </div>
                        <div>
                            <div class="profil-info-label">Email</div>
                            <div class="profil-info-value <?php echo e(!Auth::user()->email ? 'empty' : ''); ?>">
                                <?php echo e(Auth::user()->email ?? 'Belum diisi'); ?>

                            </div>
                        </div>
                    </div>

                    <div class="profil-info-item">
                        <div class="profil-info-icon" style="background:#ecfdf5;color:#10b981;">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z" />
                            </svg>
                        </div>
                        <div>
                            <div class="profil-info-label">Role</div>
                            <div class="profil-info-value">
                                <?php echo e(ucfirst(str_replace('_', ' ', Auth::user()->role ?? '-'))); ?>

                            </div>
                        </div>
                    </div>

                    <div class="profil-info-item">
                        <div class="profil-info-icon" style="background:#eff6ff;color:#3b82f6;">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                            </svg>
                        </div>
                        <div>
                            <div class="profil-info-label">Status Akun</div>
                            <div class="profil-info-value"
                                style="color: <?php echo e(Auth::user()->is_active ? '#10b981' : '#ef4444'); ?>">
                                <?php echo e(Auth::user()->is_active ? 'Aktif' : 'Tidak Aktif'); ?>

                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>

    
    <div class="modal-overlay" id="modalEdit">
        <div class="modal-box">
            <div class="modal-head">
                <div class="modal-title">Edit Profil</div>
                <button class="modal-close" onclick="closeModal()">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
            <div class="modal-body">
                <form action="<?php echo e(route('profil.update', Auth::user()->id)); ?>" method="POST"
                    enctype="multipart/form-data">
                    <?php echo csrf_field(); ?>
                    <?php echo method_field('PUT'); ?>

                    
                    <div class="upload-zone" id="uploadZone">
                        <input type="file" name="foto" id="fotoInput" accept="image/*"
                            onchange="previewFoto(event)">
                        <img id="previewImg" src="<?php echo e(Auth::user()->foto ? Auth::user()->foto_url : ''); ?>"
                            class="upload-preview" style="<?php echo e(Auth::user()->foto ? '' : 'display:none;'); ?>"
                            alt="Preview">
                        <div id="uploadPlaceholder" style="<?php echo e(Auth::user()->foto ? 'display:none;' : ''); ?>">
                            <svg width="36" height="36" fill="none" stroke="#6366f1" viewBox="0 0 24 24"
                                style="margin:0 auto 8px;">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                    d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                    d="M15 13a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                        </div>
                        <div class="upload-zone-label">Klik untuk upload foto</div>
                        <div class="upload-zone-sub">JPG, PNG, WEBP — Maks. 2MB</div>
                    </div>

                    
                    <div class="form-grid">

                        <div class="form-group">
                            <label class="form-label">Nama Lengkap</label>
                            <input type="text" name="name" class="form-input"
                                value="<?php echo e(old('name', Auth::user()->name)); ?>" placeholder="Masukkan nama lengkap"
                                required>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Username</label>
                            <input type="text" name="username" class="form-input"
                                value="<?php echo e(old('username', Auth::user()->username)); ?>" placeholder="Masukkan username">
                        </div>

                        <div class="form-group full">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-input"
                                value="<?php echo e(old('email', Auth::user()->email)); ?>" placeholder="contoh@email.com" required>
                        </div>

                        <div class="form-group full">
                            <label class="form-label">Password Baru <span
                                    style="color:#9ca3af;font-weight:400;text-transform:none;">(kosongkan jika tidak ingin
                                    ganti)</span></label>
                            <input type="password" name="password" class="form-input"
                                placeholder="Masukkan password baru">
                        </div>

                        <div class="form-group full">
                            <label class="form-label">Konfirmasi Password</label>
                            <input type="password" name="password_confirmation" class="form-input"
                                placeholder="Ulangi password baru">
                        </div>

                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn-cancel" onclick="closeModal()">Batal</button>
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

    <script>
        function openModal() {
            document.getElementById('modalEdit').classList.add('open');
            document.body.style.overflow = 'hidden';
        }

        function closeModal() {
            document.getElementById('modalEdit').classList.remove('open');
            document.body.style.overflow = '';
        }
        // Tutup modal kalau klik di luar
        document.getElementById('modalEdit').addEventListener('click', function(e) {
            if (e.target === this) closeModal();
        });

        // Preview foto sebelum upload
        function previewFoto(event) {
            const file = event.target.files[0];
            if (!file) return;
            const reader = new FileReader();
            reader.onload = function(e) {
                const img = document.getElementById('previewImg');
                img.src = e.target.result;
                img.style.display = 'block';
                document.getElementById('uploadPlaceholder').style.display = 'none';
            };
            reader.readAsDataURL(file);
        }

        // Buka modal otomatis jika ada error validasi
        <?php if($errors->any()): ?>
            openModal();
        <?php endif; ?>
    </script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('Layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\siakad\resources\views/profil.blade.php ENDPATH**/ ?>