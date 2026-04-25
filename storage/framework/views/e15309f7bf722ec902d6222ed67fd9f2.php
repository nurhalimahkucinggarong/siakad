<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
    <title><?php echo $__env->yieldContent('title', 'Siakad'); ?></title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');

        * {
            box-sizing: border-box;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: #f0f4ff;
            margin: 0;
            padding: 0;
        }

        /* ──────────────────────────────────────
           SIDEBAR
        ────────────────────────────────────── */
        .sidebar {
            background: linear-gradient(170deg, #1e1b4b 0%, #312e81 50%, #1e40af 100%);
            width: 245px;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            position: fixed;
            left: 0;
            top: 0;
            bottom: 0;
            z-index: 200;
            box-shadow: 4px 0 32px rgba(30, 27, 75, .25);
            transition: transform .25s ease;
        }

        .sidebar.collapsed {
            transform: translateX(-245px);
        }

        .sidebar-logo {
            padding: 22px 18px 16px;
            border-bottom: 1px solid rgba(255, 255, 255, .08);
        }

        .sidebar-nav {
            flex: 1;
            padding: 12px 10px;
            overflow-y: auto;
            scrollbar-width: thin;
            scrollbar-color: rgba(255, 255, 255, .1) transparent;
        }

        .sidebar-nav::-webkit-scrollbar {
            width: 4px;
        }

        .sidebar-nav::-webkit-scrollbar-thumb {
            background: rgba(255, 255, 255, .1);
            border-radius: 4px;
        }

        .nav-section-label {
            font-size: .6rem;
            font-weight: 700;
            color: rgba(255, 255, 255, .3);
            text-transform: uppercase;
            letter-spacing: .12em;
            padding: 10px 12px 4px;
            margin-top: 4px;
        }

        .nav-item {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 9px 12px;
            border-radius: 11px;
            color: rgba(255, 255, 255, .65);
            font-size: .83rem;
            font-weight: 500;
            transition: all .18s ease;
            text-decoration: none;
            margin-bottom: 2px;
            cursor: pointer;
            width: 100%;
            border: none;
            background: transparent;
            text-align: left;
            position: relative;
        }

        .nav-item:hover {
            background: rgba(255, 255, 255, .1);
            color: #fff;
            transform: translateX(2px);
        }

        .nav-item.active {
            background: rgba(255, 255, 255, .15);
            color: #fff;
            box-shadow: 0 2px 12px rgba(0, 0, 0, .15);
        }

        .nav-item.active::before {
            content: '';
            position: absolute;
            left: 0;
            top: 8px;
            bottom: 8px;
            width: 3px;
            background: linear-gradient(180deg, #a5b4fc, #60a5fa);
            border-radius: 0 3px 3px 0;
        }

        .nav-item svg {
            width: 17px;
            height: 17px;
            flex-shrink: 0;
            opacity: .85;
        }

        .chevron {
            margin-left: auto;
            font-size: 9px;
            opacity: .45;
            transition: transform .22s ease;
            display: inline-block;
            pointer-events: none;
        }

        .chevron.open {
            transform: rotate(180deg);
        }

        .submenu {
            display: none;
            margin-left: 14px;
            margin-top: 2px;
            border-left: 2px solid rgba(255, 255, 255, .1);
            padding-left: 8px;
        }

        .submenu .nav-item {
            font-size: .79rem;
            padding: 8px 10px;
            border-radius: 9px;
        }

        .sidebar-footer {
            padding: 10px 10px 18px;
            border-top: 1px solid rgba(255, 255, 255, .08);
        }

        .sidebar-user-card {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 9px 12px;
            border-radius: 11px;
            margin-bottom: 4px;
            transition: background .2s;
        }

        .sidebar-user-card:hover {
            background: rgba(255, 255, 255, .06);
        }

        .user-avatar-icon {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            background: rgba(255, 255, 255, .12);
            border: 1.5px solid rgba(255, 255, 255, .2);
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .user-avatar-icon svg {
            width: 20px;
            height: 20px;
            stroke: rgba(255, 255, 255, .75);
            fill: none;
            stroke-width: 1.75;
        }

        .user-info {
            min-width: 0;
            flex: 1;
        }

        .user-name {
            font-size: .79rem;
            font-weight: 700;
            color: #fff;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .user-role {
            font-size: .67rem;
            color: rgba(255, 255, 255, .38);
            margin-top: 1px;
        }

        .logout-btn {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 9px 12px;
            border-radius: 11px;
            color: rgba(255, 180, 180, .8);
            font-size: .83rem;
            font-weight: 500;
            transition: all .2s;
            text-decoration: none;
            width: 100%;
            border: none;
            background: transparent;
            text-align: left;
            cursor: pointer;
        }

        .logout-btn:hover {
            background: rgba(239, 68, 68, .15);
            color: #fca5a5;
        }

        .logout-btn svg {
            width: 17px;
            height: 17px;
            flex-shrink: 0;
        }

        /* ──────────────────────────────────────
           TOMBOL HAMBURGER DRAGGABLE
        ────────────────────────────────────── */
        #sidebarToggleBtn {
            position: fixed;
            z-index: 99999;
            width: 38px;
            height: 38px;
            border-radius: 10px;
            background: rgba(30, 27, 75, 0.5);
            border: 1.5px solid rgba(165, 180, 252, 0.28);
            cursor: grab;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 5px;
            padding: 0;
            user-select: none;
            touch-action: none;
            transition: background .15s;
        }

        #sidebarToggleBtn:hover {
            background: rgba(30, 27, 75, 0.82);
        }

        #sidebarToggleBtn:active {
            cursor: grabbing;
        }

        #sidebarToggleBtn .bar {
            display: block;
            width: 18px;
            height: 2px;
            background: rgba(255, 255, 255, 0.88);
            border-radius: 2px;
            pointer-events: none;
        }

        /* Overlay */
        .sidebar-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, .4);
            z-index: 150;
            cursor: pointer;
        }

        .sidebar-overlay.show {
            display: block;
        }

        /* ──────────────────────────────────────
           MAIN CONTENT
        ────────────────────────────────────── */
        .with-sidebar {
            display: flex;
        }

        .main-content {
            margin-left: 245px;
            min-height: 100vh;
            flex: 1;
            transition: margin-left .25s ease;
        }

        .main-content.expanded {
            margin-left: 0;
        }
    </style>
</head>

<?php $isGuest = !auth()->check(); ?>

<body class="<?php echo e($isGuest ? '' : 'with-sidebar'); ?>">

    <?php if(auth()->guard()->check()): ?>
        <div class="sidebar-overlay" id="sidebarOverlay"></div>

        <button id="sidebarToggleBtn" type="button" aria-label="Toggle Sidebar">
            <span class="bar"></span>
            <span class="bar"></span>
            <span class="bar"></span>
        </button>
    <?php endif; ?>

    <?php if(auth()->guard()->check()): ?>
        <aside class="sidebar" id="mainSidebar">

            <div class="sidebar-logo">
                <div style="display:flex;align-items:center;gap:12px;">
                    <img src="<?php echo e(asset('images/logosmk.png')); ?>" alt="Logo"
                        style="width:42px;height:42px;border-radius:10px;object-fit:cover;background:rgba(255,255,255,0.1);">
                    <div>
                        <h2 style="color:white;font-weight:800;font-size:0.85rem;line-height:1.2;margin:0;">SMKS
                            Al-Muhajirin</h2>

                    </div>
                </div>
            </div>

            <nav class="sidebar-nav">

                <p class="nav-section-label">Menu Utama</p>


                <a href="<?php echo e(route('profil.index')); ?>" class="nav-item <?php echo e(request()->routeIs('profil.*') ? 'active' : ''); ?>">
                    <svg viewBox="0 0 512 512" fill="currentColor">
                        <path
                            d="M68.983,382.642l171.35,98.928a32.082,32.082,0,0,0,32,0l171.352-98.929a32.093,32.093,0,0,0,16-27.713V157.071a32.092,32.092,0,0,0-16-27.713L272.334,30.429a32.086,32.086,0,0,0-32,0L68.983,129.358a32.09,32.09,0,0,0-16,27.713V354.929A32.09,32.09,0,0,0,68.983,382.642ZM272.333,67.38l155.351,89.691V334.449L272.333,246.642ZM256.282,274.327l157.155,88.828-157.1,90.7L99.179,363.125ZM84.983,157.071,240.333,67.38v179.2L84.983,334.39Z" />
                    </svg>
                    Profil
                </a>

                <a href="<?php echo e(route('dashboard.index')); ?>"
                    class="nav-item <?php echo e(request()->routeIs('dashboard.*') ? 'active' : ''); ?>">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                    </svg>
                    Dashboard
                </a>

                <p class="nav-section-label" style="margin-top:8px;">Akademik</p>
                <?php
                    $dataActive = request()->routeIs('guru.*', 'siswa.*');
                    $absensiActive = request()->routeIs('absensi.*');
                    $raportActive = request()->routeIs('raport.*', 'raport-wali-kelas.*');
                ?>

                <button type="button" onclick="toggleDropdown('data')" class="nav-item <?php echo e($dataActive ? 'active' : ''); ?>">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 6h16M4 10h16M4 14h16M4 18h16" />
                    </svg>
                    Data
                    <span class="chevron <?php echo e($dataActive ? 'open' : ''); ?>" id="chevron-data">▼</span>
                </button>
                <div id="submenu-data" class="submenu" style="<?php echo e($dataActive ? 'display:block;' : ''); ?>">
                    <?php if (\Illuminate\Support\Facades\Blade::check('hasanyrole', 'admin|guru|kepala_sekolah')): ?>
                        <a href="<?php echo e(route('guru.index')); ?>"
                            class="nav-item <?php echo e(request()->routeIs('guru.*') ? 'active' : ''); ?>">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                            </svg>
                            Data Guru
                        </a>
                    <?php endif; ?>
                    <?php if (\Illuminate\Support\Facades\Blade::check('hasanyrole', 'admin|wali_kelas|kepala_sekolah|wali_murid')): ?>
                        <a href="<?php echo e(route('siswa.index')); ?>"
                            class="nav-item <?php echo e(request()->routeIs('siswa.*') ? 'active' : ''); ?>">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                            Data Siswa
                        </a>
                    <?php endif; ?>
                </div>
                <?php if (\Illuminate\Support\Facades\Blade::check('hasanyrole', 'admin|wali_kelas|kepala_sekolah')): ?>
                    <a href="<?php echo e(route('pembelajaran.index')); ?>"
                        class="nav-item <?php echo e(request()->routeIs('pembelajaran.*') ? 'active' : ''); ?>">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                        </svg>
                        Pembelajaran
                    </a>
                <?php endif; ?>

                <button type="button" onclick="toggleDropdown('absensi')"
                    class="nav-item <?php echo e($absensiActive ? 'active' : ''); ?>">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                    </svg>
                    Absensi
                    <span class="chevron <?php echo e($absensiActive ? 'open' : ''); ?>" id="chevron-absensi">▼</span>
                </button>
                <div id="submenu-absensi" class="submenu" style="<?php echo e($absensiActive ? 'display:block;' : ''); ?>">

                    <a href="<?php echo e(route('absensi.siswa.index')); ?>"
                        class="nav-item <?php echo e(request()->routeIs('absensi.siswa.*') ? 'active' : ''); ?>">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            s
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                        Absensi Siswa
                    </a>
                    <?php if (\Illuminate\Support\Facades\Blade::check('hasanyrole', 'admin|kepala_sekolah|guru')): ?>
                        <a href="<?php echo e(route('absensi.guru.index')); ?>"
                            class="nav-item <?php echo e(request()->routeIs('absensi.guru.*') ? 'active' : ''); ?>">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                            </svg>
                            Absensi Guru
                        </a>
                    <?php endif; ?>
                </div>
                <button type="button" onclick="toggleDropdown('raport')"
                    class="nav-item <?php echo e($raportActive ? 'active' : ''); ?>">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    Raport
                    <span class="chevron <?php echo e($raportActive ? 'open' : ''); ?>" id="chevron-raport">▼</span>
                </button>
                <div id="submenu-raport" class="submenu" style="<?php echo e($raportActive ? 'display:block;' : ''); ?>">
                    <?php if (\Illuminate\Support\Facades\Blade::check('hasanyrole', 'admin|kepala_sekolah|guru|wali_kelas|wali_murid')): ?>
                        <a href="<?php echo e(route('raport.guru.index')); ?>"
                            class="nav-item <?php echo e(request()->routeIs('raport.guru.*') ? 'active' : ''); ?>">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                            </svg>
                            Raport Guru
                        </a>
                    <?php endif; ?>
                    <?php if (\Illuminate\Support\Facades\Blade::check('hasanyrole', 'admin|kepala_sekolah|wali_kelas|wali_murid')): ?>
                        <a href="<?php echo e(auth()->user()->hasRole('wali_murid') && auth()->user()->siswa_id
                            ? route('raport-wali-kelas.index', auth()->user()->siswa_id) .
                                '?' .
                                http_build_query(['semester' => 'ganjil', 'tahun_ajaran' => date('Y')])
                            : route('raport-wali-kelas.index')); ?>"
                            class="nav-item <?php echo e(request()->routeIs('raport-wali-kelas.*') ? 'active' : ''); ?>">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                            Raport Wali Kelas
                        </a>
                    <?php endif; ?>
                </div>

                
                <a href="<?php echo e(route('jadwal-kelas.index')); ?>"
                    class="nav-item <?php echo e(request()->routeIs('jadwal_kelas.*') ? 'active' : ''); ?>">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                    Jadwal
                </a>
                <?php if (\Illuminate\Support\Facades\Blade::check('hasanyrole', 'admin|wali_kelas')): ?>
                    <p class="nav-section-label" style="margin-top:8px;">Lainnya</p>
                <?php endif; ?>
                <?php if (\Illuminate\Support\Facades\Blade::check('hasanyrole', 'admin|wali_kelas')): ?>
                    <a href="<?php echo e(route('rekapitulasi.index')); ?>"
                        class="nav-item <?php echo e(request()->routeIs('rekapitulasi.*') ? 'active' : ''); ?>">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                        </svg>
                        Rekapitulasi
                    </a>
                <?php endif; ?>
            </nav>

            <div class="sidebar-footer">
                <div class="sidebar-user-card">
                    <div class="user-avatar-icon">
                        <svg viewBox="0 0 24 24">
                            <path d="M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2" />
                            <circle cx="12" cy="7" r="4" />
                        </svg>
                    </div>
                    <div class="user-info">
                        <div class="user-name"><?php echo e(auth()->user()->name ?? 'Pengguna'); ?></div>
                        <div class="user-role"><?php echo e(ucfirst(str_replace('_', ' ', auth()->user()->role ?? ''))); ?></div>
                    </div>
                </div>
                <form method="POST" action="<?php echo e(route('logout')); ?>">
                    <?php echo csrf_field(); ?>
                    <button type="submit" class="logout-btn">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                        </svg>
                        Logout
                    </button>
                </form>
            </div>

        </aside>
    <?php endif; ?>

    <main class="<?php echo e(auth()->check() ? 'main-content flex-1' : 'w-full'); ?>" id="mainContent">
        <?php echo $__env->yieldContent('content'); ?>
    </main>

    <script>
        function toggleSidebar() {
            var sidebar = document.getElementById('mainSidebar');
            var content = document.getElementById('mainContent');
            var overlay = document.getElementById('sidebarOverlay');
            if (!sidebar) return;
            var isNowCollapsed = sidebar.classList.toggle('collapsed');
            if (content) content.classList.toggle('expanded', isNowCollapsed);
            if (overlay) {
                if (isNowCollapsed && window.innerWidth < 768) overlay.classList.add('show');
                else overlay.classList.remove('show');
            }
        }

        function closeSidebar() {
            var sidebar = document.getElementById('mainSidebar');
            var content = document.getElementById('mainContent');
            var overlay = document.getElementById('sidebarOverlay');
            if (!sidebar) return;
            sidebar.classList.add('collapsed');
            if (content) content.classList.add('expanded');
            if (overlay) overlay.classList.remove('show');
        }

        var _ov = document.getElementById('sidebarOverlay');
        if (_ov) _ov.addEventListener('click', closeSidebar);

        var SM = {};

        (function initSubmenus() {
            ['data', 'absensi', 'raport'].forEach(function(k) {
                var el = document.getElementById('submenu-' + k);
                if (!el) return;
                // Baca state awal dari inline style yang di-render PHP
                SM[k] = el.style.display === 'block';
            });
        })();

        function toggleDropdown(k) {
            var el = document.getElementById('submenu-' + k);
            var chv = document.getElementById('chevron-' + k);
            if (!el) return;
            SM[k] = !SM[k];
            el.style.display = SM[k] ? 'block' : 'none';
            if (chv) chv.classList.toggle('open', SM[k]);
        }

        (function() {
            var btn = document.getElementById('sidebarToggleBtn');
            if (!btn) return;

            var pressing = false;
            var moved = false;
            var THR = 6;
            var sx, sy, ox, oy;

            var px = 258,
                py = 14;
            try {
                var sv = JSON.parse(localStorage.getItem('_hbp') || 'null');
                if (sv && sv.x != null) {
                    px = Math.max(4, Math.min(sv.x, window.innerWidth - 42));
                    py = Math.max(4, Math.min(sv.y, window.innerHeight - 42));
                }
            } catch (err) {}
            btn.style.left = px + 'px';
            btn.style.top = py + 'px';

            function savePos() {
                try {
                    localStorage.setItem('_hbp', JSON.stringify({
                        x: parseInt(btn.style.left),
                        y: parseInt(btn.style.top)
                    }));
                } catch (err) {}
            }

            function applyPos(cx, cy) {
                btn.style.left = Math.max(4, Math.min(window.innerWidth - 42, cx - ox)) + 'px';
                btn.style.top = Math.max(4, Math.min(window.innerHeight - 42, cy - oy)) + 'px';
            }

            /* ── MOUSE ── */
            btn.addEventListener('mousedown', function(e) {
                if (e.button !== 0) return;
                pressing = true;
                moved = false;
                var r = btn.getBoundingClientRect();
                sx = e.clientX;
                sy = e.clientY;
                ox = e.clientX - r.left;
                oy = e.clientY - r.top;
                e.preventDefault();
            });

            document.addEventListener('mousemove', function(e) {
                if (!pressing) return;
                if (!moved && Math.abs(e.clientX - sx) < THR && Math.abs(e.clientY - sy) < THR) return;
                moved = true;
                applyPos(e.clientX, e.clientY);
            });

            document.addEventListener('mouseup', function() {
                if (!pressing) return;
                pressing = false;
                if (moved) {
                    savePos();
                } else {
                    toggleSidebar();
                }
                moved = false;
            });

            /* ── TOUCH ── */
            btn.addEventListener('touchstart', function(e) {
                pressing = true;
                moved = false;
                var t = e.touches[0];
                var r = btn.getBoundingClientRect();
                sx = t.clientX;
                sy = t.clientY;
                ox = t.clientX - r.left;
                oy = t.clientY - r.top;
                e.preventDefault();
            }, {
                passive: false
            });

            document.addEventListener('touchmove', function(e) {
                if (!pressing) return;
                var t = e.touches[0];
                if (!moved && Math.abs(t.clientX - sx) < THR && Math.abs(t.clientY - sy) < THR) return;
                moved = true;
                applyPos(t.clientX, t.clientY);
                e.preventDefault();
            }, {
                passive: false
            });

            document.addEventListener('touchend', function() {
                if (!pressing) return;
                pressing = false;
                if (moved) {
                    savePos();
                } else {
                    toggleSidebar();
                }
                moved = false;
            });
        })();
    </script>

    <?php echo $__env->yieldPushContent('scripts'); ?>
</body>

</html>
<?php /**PATH C:\laragon\www\siakad\resources\views/layouts/app.blade.php ENDPATH**/ ?>