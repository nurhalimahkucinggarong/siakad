

<?php $__env->startSection('title', 'Dashboard'); ?>

<?php $__env->startSection('content'); ?>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=DM+Mono:wght@400;500&display=swap');

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        .font-mono-dm {
            font-family: 'DM Mono', monospace;
        }

        /* Gradient text */
        .text-gradient {
            background: linear-gradient(90deg, #6366f1, #3b82f6);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        /* Pulse dot animation */
        @keyframes pulse-dot {

            0%,
            100% {
                box-shadow: 0 0 0 0 rgba(239, 68, 68, .5);
            }

            50% {
                box-shadow: 0 0 0 5px rgba(239, 68, 68, 0);
            }
        }

        .animate-pulse-dot {
            animation: pulse-dot 2.2s infinite;
        }

        /* Notification panel slide */
        @keyframes notifSlide {
            from {
                opacity: 0;
                transform: translateY(-10px) scale(.97);
            }

            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        .notif-slide {
            animation: notifSlide .18s cubic-bezier(.34, 1.4, .64, 1);
        }

        /* Scrollbar */
        ::-webkit-scrollbar {
            width: 6px;
            height: 6px;
        }

        ::-webkit-scrollbar-track {
            background: #f0f4ff;
        }

        ::-webkit-scrollbar-thumb {
            background: #c7d2fe;
            border-radius: 3px;
        }

        /* Stat card accent bar */
        .stat-top-indigo::before {
            content: '';
            position: absolute;
            inset-x: 0;
            top: 0;
            height: 3px;
            background: linear-gradient(90deg, #6366f1, #818cf8);
            border-radius: 16px 16px 0 0;
        }

        .stat-top-blue::before {
            content: '';
            position: absolute;
            inset-x: 0;
            top: 0;
            height: 3px;
            background: linear-gradient(90deg, #3b82f6, #60a5fa);
            border-radius: 16px 16px 0 0;
        }

        .stat-top-emerald::before {
            content: '';
            position: absolute;
            inset-x: 0;
            top: 0;
            height: 3px;
            background: linear-gradient(90deg, #10b981, #34d399);
            border-radius: 16px 16px 0 0;
        }

        .stat-top-amber::before {
            content: '';
            position: absolute;
            inset-x: 0;
            top: 0;
            height: 3px;
            background: linear-gradient(90deg, #f59e0b, #fbbf24);
            border-radius: 16px 16px 0 0;
        }

        .stat-top-sky::before {
            content: '';
            position: absolute;
            inset-x: 0;
            top: 0;
            height: 3px;
            background: linear-gradient(90deg, #0ea5e9, #38bdf8);
            border-radius: 16px 16px 0 0;
        }

        .stat-top-violet::before {
            content: '';
            position: absolute;
            inset-x: 0;
            top: 0;
            height: 3px;
            background: linear-gradient(90deg, #8b5cf6, #a78bfa);
            border-radius: 16px 16px 0 0;
        }

        .stat-top-pink::before {
            content: '';
            position: absolute;
            inset-x: 0;
            top: 0;
            height: 3px;
            background: linear-gradient(90deg, #ec4899, #f472b6);
            border-radius: 16px 16px 0 0;
        }

        /* Nav card left accent */
        .nav-card-accent::before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            bottom: 0;
            width: 3px;
            background: var(--card-color, #6366f1);
            border-radius: 16px 0 0 16px;
            opacity: 0;
            transition: opacity .2s;
        }

        .nav-card-accent:hover::before {
            opacity: 1;
        }

        /* Banner top line */
        .banner-top::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: linear-gradient(90deg, transparent, #6366f1, #3b82f6, transparent);
            border-radius: 20px 20px 0 0;
        }

        /* Progress fills */
        .prog-indigo {
            background: linear-gradient(90deg, #6366f1, #818cf8);
        }

        .prog-blue {
            background: linear-gradient(90deg, #3b82f6, #60a5fa);
        }

        .prog-emerald {
            background: linear-gradient(90deg, #10b981, #34d399);
        }

        .prog-amber {
            background: linear-gradient(90deg, #f59e0b, #fbbf24);
        }

        .prog-sky {
            background: linear-gradient(90deg, #0ea5e9, #38bdf8);
        }

        .prog-violet {
            background: linear-gradient(90deg, #8b5cf6, #a78bfa);
        }

        .prog-pink {
            background: linear-gradient(90deg, #ec4899, #f472b6);
        }
    </style>

    
    <svg xmlns="http://www.w3.org/2000/svg" class="hidden">
        <symbol id="fi-users" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
            stroke-linejoin="round">
            <path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2" />
            <circle cx="9" cy="7" r="4" />
            <path d="M23 21v-2a4 4 0 00-3-3.87M16 3.13a4 4 0 010 7.75" />
        </symbol>
        <symbol id="fi-calendar" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
            stroke-linecap="round" stroke-linejoin="round">
            <rect x="3" y="4" width="18" height="18" rx="2" />
            <line x1="16" y1="2" x2="16" y2="6" />
            <line x1="8" y1="2" x2="8" y2="6" />
            <line x1="3" y1="10" x2="21" y2="10" />
        </symbol>
        <symbol id="fi-book" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
            stroke-linecap="round" stroke-linejoin="round">
            <path d="M4 19.5A2.5 2.5 0 016.5 17H20" />
            <path d="M6.5 2H20v20H6.5A2.5 2.5 0 014 19.5v-15A2.5 2.5 0 016.5 2z" />
        </symbol>
        <symbol id="fi-bell" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
            stroke-linecap="round" stroke-linejoin="round">
            <path d="M18 8A6 6 0 006 8c0 7-3 9-3 9h18s-3-2-3-9" />
            <path d="M13.73 21a2 2 0 01-3.46 0" />
        </symbol>
        <symbol id="fi-check" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
            stroke-linecap="round" stroke-linejoin="round">
            <polyline points="20 6 9 17 4 12" />
        </symbol>
        <symbol id="fi-star" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
            stroke-linecap="round" stroke-linejoin="round">
            <polygon
                points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2" />
        </symbol>
    </svg>

    <div class="max-w-screen-xl mx-auto px-7 pb-16 pt-7 relative">

        
        <div class="fixed -top-28 -left-20 w-[500px] h-[500px] rounded-full pointer-events-none z-0"
            style="background:radial-gradient(circle,rgba(99,102,241,.08) 0%,transparent 70%)"></div>

        
        <div class="flex items-start justify-between flex-wrap gap-3.5 mb-7 relative z-10">
            <div>
                <div
                    class="flex items-center gap-2 font-mono-dm text-[.62rem] font-bold tracking-[.18em] uppercase text-indigo-500 mb-1.5">
                    <span class="inline-block w-5 h-px bg-indigo-500 opacity-70 rounded"></span>
                    Sistem Informasi Akademik
                </div>
                <h1 class="text-[2.1rem] font-extrabold text-gray-900 tracking-tight leading-tight">
                    Dash<span class="text-gradient">board</span>
                </h1>
            </div>
            <div class="flex items-center gap-2.5">

                
                <?php $roleClass = Auth::user()->getRoleNames()->first() ?? 'admin'; ?>
                <?php
                    $roleStyles = [
                        'admin' => 'bg-indigo-50 text-indigo-600 border-indigo-300',
                        'guru' => 'bg-blue-50 text-blue-600 border-blue-300',
                        'wali_kelas' => 'bg-emerald-50 text-emerald-600 border-emerald-300',
                        'kepala_sekolah' => 'bg-amber-50 text-amber-600 border-amber-300',
                        'wali_murid' => 'bg-pink-50 text-pink-600 border-pink-300',
                    ];
                    $rs = $roleStyles[$roleClass] ?? 'bg-indigo-50 text-indigo-600 border-indigo-300';
                ?>
                <div
                    class="flex items-center gap-1.5 px-3.5 py-1.5 rounded-xl font-mono-dm text-[.68rem] font-bold border <?php echo e($rs); ?>">
                    ● <?php echo e(ucwords(str_replace('_', ' ', $roleClass))); ?>

                </div>

                
                <div class="relative" id="notifWrapper">
                    <button onclick="toggleNotif(event)" id="notifBtn" title="Notifikasi"
                        class="w-9 h-9 rounded-xl bg-white border flex items-center justify-center cursor-pointer relative transition-all duration-200
                               <?php echo e(isset($notifikasi) && $notifikasi->count() > 0
                                   ? 'border-red-300 text-red-500'
                                   : 'border-indigo-200 text-gray-400 hover:border-indigo-400 hover:text-indigo-500 hover:bg-indigo-50'); ?>

                               shadow-sm">
                        <svg width="16" height="16">
                            <use href="#fi-bell" />
                        </svg>
                        <?php if(isset($notifikasi) && $notifikasi->count() > 0): ?>
                            <span
                                class="absolute top-2 right-2 w-1.5 h-1.5 rounded-full bg-red-500 border-2 border-white animate-pulse-dot"></span>
                        <?php endif; ?>
                    </button>

                    
                    <div id="notifPanel"
                        class="hidden fixed w-[340px] bg-white border border-indigo-100 rounded-2xl z-[99999] overflow-hidden notif-slide"
                        style="box-shadow:0 20px 50px rgba(30,27,75,.18),0 0 0 1px rgba(99,102,241,.07)">
                        <div class="px-4 py-3 border-b border-indigo-50 flex items-center justify-between"
                            style="background:linear-gradient(135deg,rgba(30,27,75,.04) 0%,transparent 100%)">
                            <div class="flex items-center gap-1.5 text-[.78rem] font-extrabold text-gray-900">
                                <span
                                    class="inline-block w-0.5 h-3.5 rounded bg-gradient-to-b from-indigo-500 to-blue-500"></span>
                                Notifikasi
                            </div>
                            <?php if(isset($notifikasi) && $notifikasi->count() > 0): ?>
                                <span class="font-mono-dm text-[.6rem] font-bold text-white px-2 py-0.5 rounded-full"
                                    style="background:linear-gradient(135deg,#6366f1,#3b82f6)">
                                    <?php echo e($notifikasi->count()); ?> baru
                                </span>
                            <?php endif; ?>
                        </div>
                        <div class="max-h-[360px] overflow-y-auto">
                            <?php if(isset($notifikasi) && $notifikasi->count() > 0): ?>
                                <?php $__currentLoopData = $notifikasi; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $n): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <a href="<?php echo e($n['route']); ?>"
                                        class="flex items-start gap-2.5 px-4 py-2.5 border-b border-indigo-50 hover:bg-indigo-50/50 transition-colors duration-100 relative group no-underline"
                                        style="--item-color:<?php echo e($n['color']); ?>">
                                        <span
                                            class="absolute left-0 top-3 bottom-3 w-0.5 rounded-r opacity-0 group-hover:opacity-100 transition-opacity"
                                            style="background:<?php echo e($n['color']); ?>"></span>
                                        <div class="w-8 h-8 rounded-xl flex items-center justify-center flex-shrink-0"
                                            style="background:<?php echo e($n['bg']); ?>;color:<?php echo e($n['color']); ?>">
                                            <svg width="15" height="15">
                                                <use href="#fi-<?php echo e($n['icon']); ?>" />
                                            </svg>
                                        </div>
                                        <div class="flex-1 min-w-0">
                                            <div class="text-[.74rem] font-bold text-gray-900 truncate mb-0.5">
                                                <?php echo e($n['title']); ?></div>
                                            <div class="text-[.66rem] text-gray-600 leading-snug mb-1"><?php echo e($n['desc']); ?>

                                            </div>
                                            <div class="flex items-center gap-1.5">
                                                <span
                                                    class="flex items-center gap-0.5 font-mono-dm text-[.6rem] text-gray-400">
                                                    <svg width="9" height="9">
                                                        <use href="#fi-bell" />
                                                    </svg>
                                                    <?php echo e($n['time']); ?>

                                                </span>
                                                <span
                                                    class="font-mono-dm text-[.58rem] font-bold px-1.5 py-px rounded-lg bg-indigo-50 text-indigo-500 border border-indigo-100">
                                                    <?php echo e($n['menu']); ?>

                                                </span>
                                            </div>
                                        </div>
                                    </a>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            <?php else: ?>
                                <div class="py-9 text-center">
                                    <div
                                        class="w-11 h-11 rounded-xl bg-indigo-50 border border-indigo-100 flex items-center justify-center mx-auto mb-2.5 text-gray-400">
                                        <svg width="20" height="20">
                                            <use href="#fi-bell" />
                                        </svg>
                                    </div>
                                    <p class="text-[.75rem] text-gray-400 font-medium">Semua sudah tertangani</p>
                                </div>
                            <?php endif; ?>
                        </div>
                        <div class="px-4 py-2 border-t border-indigo-50 bg-indigo-50/30">
                            <a href="<?php echo e(route('aktivitas.index')); ?>"
                                class="flex items-center justify-center gap-1.5 text-[.7rem] font-bold text-indigo-500 no-underline px-2 py-1.5 rounded-lg hover:bg-indigo-100/60 transition-colors">
                                <svg width="12" height="12">
                                    <use href="#fi-check" />
                                </svg>
                                Lihat semua aktivitas
                            </a>
                        </div>
                    </div>
                </div>

                <div
                    class="flex items-center gap-2 font-mono-dm text-[.72rem] font-semibold text-blue-500 bg-white border border-indigo-200 rounded-xl px-4 py-2 shadow-sm">
                    <svg width="13" height="13">
                        <use href="#fi-calendar" />
                    </svg>
                    <?php echo e(\Carbon\Carbon::now()->isoFormat('dddd, D MMMM Y')); ?>

                </div>
            </div>
        </div>

        
        <div
            class="bg-white border border-indigo-100 rounded-2xl px-9 py-8 flex items-center justify-between overflow-hidden relative mb-7 z-[1] shadow-[0_4px_24px_rgba(99,102,241,.08)] banner-top">
            <div class="absolute inset-0 pointer-events-none"
                style="background:radial-gradient(ellipse at 80% 50%,rgba(99,102,241,.05) 0%,transparent 60%)"></div>
            <div class="flex-1 z-[1]">
                <div
                    class="flex items-center gap-2 font-mono-dm text-[.6rem] font-bold tracking-[.16em] uppercase text-indigo-500 mb-2">
                    <span class="inline-block w-4 h-px bg-indigo-500 rounded"></span>
                    Selamat Datang
                </div>
                <?php if (\Illuminate\Support\Facades\Blade::check('hasrole', 'admin')): ?>
                    <div class="text-[1.7rem] font-extrabold text-gray-900 tracking-tight leading-tight mb-1">Panel <span
                            class="text-gradient">Administrator</span></div>
                    <div class="text-[.9rem] font-bold text-blue-500 mb-2">SMKS AL-Muhajirin</div>
                    <div class="text-[.78rem] text-gray-500 mb-5 max-w-sm leading-relaxed">Kelola seluruh data akademik,
                        pengguna, dan konfigurasi sistem sekolah.</div>
                <?php endif; ?>
                <?php if (\Illuminate\Support\Facades\Blade::check('hasrole', 'guru')): ?>
                    <div class="text-[1.7rem] font-extrabold text-gray-900 tracking-tight leading-tight mb-1">Halo, <span
                            class="text-gradient"><?php echo e(Auth::user()->name); ?></span></div>
                    <div class="text-[.9rem] font-bold text-blue-500 mb-2">SMKS AL-Muhajirin</div>
                    <div class="text-[.78rem] text-gray-500 mb-5 max-w-sm leading-relaxed">Pantau jadwal mengajar, input
                        absensi, dan kelola nilai siswa Anda.</div>
                <?php endif; ?>
                <?php if (\Illuminate\Support\Facades\Blade::check('hasrole', 'wali_kelas')): ?>
                    <div class="text-[1.7rem] font-extrabold text-gray-900 tracking-tight leading-tight mb-1">Wali Kelas —
                        <span class="text-gradient"><?php echo e($kelasWali->nama_kelas ?? '-'); ?></span></div>
                    <div class="text-[.9rem] font-bold text-blue-500 mb-2">SMKS AL-Muhajirin</div>
                    <div class="text-[.78rem] text-gray-500 mb-5 max-w-sm leading-relaxed">Kelola data, absensi, dan raport
                        untuk kelas yang Anda ampu.</div>
                <?php endif; ?>
                <?php if (\Illuminate\Support\Facades\Blade::check('hasrole', 'kepala_sekolah')): ?>
                    <div class="text-[1.7rem] font-extrabold text-gray-900 tracking-tight leading-tight mb-1">Dashboard <span
                            class="text-gradient">Kepala Sekolah</span></div>
                    <div class="text-[.9rem] font-bold text-blue-500 mb-2">SMKS AL-Muhajirin</div>
                    <div class="text-[.78rem] text-gray-500 mb-5 max-w-sm leading-relaxed">Pantau seluruh aktivitas akademik
                        dan statistik sekolah secara real-time.</div>
                <?php endif; ?>
                <?php if (\Illuminate\Support\Facades\Blade::check('hasrole', 'wali_murid')): ?>
                    <div class="text-[1.7rem] font-extrabold text-gray-900 tracking-tight leading-tight mb-1">Halo, <span
                            class="text-gradient"><?php echo e(Auth::user()->name); ?></span></div>
                    <div class="text-[.9rem] font-bold text-blue-500 mb-2">SMKS AL-Muhajirin</div>
                    <div class="text-[.78rem] text-gray-500 mb-5 max-w-sm leading-relaxed">Pantau perkembangan akademik,
                        absensi, dan nilai anak Anda.</div>
                <?php endif; ?>
                <div class="flex gap-2 flex-wrap mt-4">
                    <div
                        class="flex items-center gap-1.5 font-mono-dm text-[.66rem] font-semibold text-gray-800 bg-indigo-50/60 border border-indigo-100 rounded-full px-3.5 py-1">
                        <span class="w-1.5 h-1.5 rounded-full bg-indigo-500 inline-block"></span>T.A.
                        <?php echo e($tahun); ?>/<?php echo e($tahun + 1); ?>

                    </div>
                    <div
                        class="flex items-center gap-1.5 font-mono-dm text-[.66rem] font-semibold text-gray-800 bg-indigo-50/60 border border-indigo-100 rounded-full px-3.5 py-1">
                        <span class="w-1.5 h-1.5 rounded-full bg-blue-500 inline-block"></span>Semester
                        <?php echo e(ucfirst($semester)); ?>

                    </div>
                    <div
                        class="flex items-center gap-1.5 font-mono-dm text-[.66rem] font-semibold text-gray-800 bg-indigo-50/60 border border-indigo-100 rounded-full px-3.5 py-1">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 inline-block"></span><?php echo e($today); ?>

                    </div>
                </div>
            </div>
            <div class="flex-shrink-0 ml-7 z-[1] opacity-85 hidden sm:block">
                <svg width="150" height="130" viewBox="0 0 170 150" fill="none">
                    <circle cx="85" cy="75" r="62" stroke="rgba(99,102,241,.2)" stroke-width="1"
                        stroke-dasharray="3 5" />
                    <circle cx="85" cy="75" r="48" fill="rgba(99,102,241,.04)" />
                    <ellipse cx="85" cy="62" rx="38" ry="9" fill="rgba(99,102,241,.15)" />
                    <ellipse cx="85" cy="60" rx="38" ry="9" fill="#6366f1"
                        opacity=".7" />
                    <rect x="62" y="37" width="46" height="28" rx="5" fill="#6366f1" />
                    <rect x="66" y="41" width="20" height="3" rx="1.5" fill="white" opacity=".2" />
                    <rect x="52" y="90" width="66" height="11" rx="3" fill="rgba(99,102,241,.4)" />
                    <rect x="48" y="102" width="74" height="11" rx="3" fill="rgba(99,102,241,.55)" />
                    <rect x="44" y="114" width="82" height="11" rx="3" fill="rgba(99,102,241,.7)" />
                </svg>
            </div>
        </div>

        
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-3.5 mb-6 relative z-[1]">

            <?php
                /* helper: stat card HTML */
                function statCard($color, $iconId, $label, $value, $sub, $progPct, $sm = false)
                {
                    $colors = [
                        'indigo' => [
                            'icon' => 'bg-indigo-100 text-indigo-500',
                            'top' => 'stat-top-indigo',
                            'prog' => 'prog-indigo',
                        ],
                        'blue' => [
                            'icon' => 'bg-blue-100 text-blue-500',
                            'top' => 'stat-top-blue',
                            'prog' => 'prog-blue',
                        ],
                        'emerald' => [
                            'icon' => 'bg-emerald-100 text-emerald-500',
                            'top' => 'stat-top-emerald',
                            'prog' => 'prog-emerald',
                        ],
                        'amber' => [
                            'icon' => 'bg-amber-100 text-amber-500',
                            'top' => 'stat-top-amber',
                            'prog' => 'prog-amber',
                        ],
                        'sky' => ['icon' => 'bg-sky-100 text-sky-500', 'top' => 'stat-top-sky', 'prog' => 'prog-sky'],
                        'violet' => [
                            'icon' => 'bg-violet-100 text-violet-500',
                            'top' => 'stat-top-violet',
                            'prog' => 'prog-violet',
                        ],
                        'pink' => [
                            'icon' => 'bg-pink-100 text-pink-500',
                            'top' => 'stat-top-pink',
                            'prog' => 'prog-pink',
                        ],
                    ];
                    $c = $colors[$color];
                    $valClass = $sm ? 'text-[1.3rem]' : 'text-[2.1rem]';
                }
            ?>

            <?php if (\Illuminate\Support\Facades\Blade::check('hasanyrole', 'admin|guru|kepala_sekolah')): ?>
                <div
                    class="bg-white rounded-2xl p-5 border border-indigo-50 relative overflow-hidden transition-all duration-200 hover:-translate-y-1 hover:shadow-[0_16px_40px_rgba(99,102,241,.12)] hover:border-indigo-200 cursor-default shadow-[0_2px_8px_rgba(99,102,241,.06)] stat-top-indigo">
                    <div class="w-10 h-10 rounded-xl flex items-center justify-center mb-3.5 bg-indigo-100 text-indigo-500">
                        <svg width="20" height="20">
                            <use href="#fi-users" />
                        </svg>
                    </div>
                    <div class="font-mono-dm text-[.6rem] font-bold tracking-widest uppercase text-gray-400 mb-1">Total Siswa
                    </div>
                    <div class="text-[2.1rem] font-extrabold text-gray-900 leading-none tracking-tighter"><?php echo e($totalSiswa); ?>

                    </div>
                    <div class="text-[.68rem] text-gray-500 mt-1.5">Terdaftar di sekolah</div>
                    <div class="mt-2.5 h-0.5 rounded bg-indigo-50 overflow-hidden">
                        <div class="h-full rounded prog-indigo" style="width:78%"></div>
                    </div>
                </div>
            <?php endif; ?>

            <?php if (\Illuminate\Support\Facades\Blade::check('hasrole', 'wali_murid')): ?>
                <div
                    class="bg-white rounded-2xl p-5 border border-indigo-50 relative overflow-hidden transition-all duration-200 hover:-translate-y-1 hover:shadow-[0_16px_40px_rgba(236,72,153,.12)] hover:border-pink-200 cursor-default shadow-[0_2px_8px_rgba(99,102,241,.06)] stat-top-pink">
                    <div class="w-10 h-10 rounded-xl flex items-center justify-center mb-3.5 bg-pink-100 text-pink-500">
                        <svg width="20" height="20">
                            <use href="#fi-users" />
                        </svg>
                    </div>
                    <div class="font-mono-dm text-[.6rem] font-bold tracking-widest uppercase text-gray-400 mb-1">Anak Saya
                    </div>
                    <div class="text-[1.3rem] font-extrabold text-gray-900 leading-none tracking-tight">
                        <?php echo e($anakSiswa->nama_lengkap ?? '-'); ?></div>
                    <div class="text-[.68rem] text-gray-500 mt-1.5">Kelas: <?php echo e($anakSiswa->kelas->nama_kelas ?? '-'); ?></div>
                    <div class="mt-2.5 h-0.5 rounded bg-pink-50 overflow-hidden">
                        <div class="h-full rounded prog-pink" style="width:100%"></div>
                    </div>
                </div>
            <?php endif; ?>

            <?php if (\Illuminate\Support\Facades\Blade::check('hasrole', 'guru')): ?>
                <div
                    class="bg-white rounded-2xl p-5 border border-indigo-50 relative overflow-hidden transition-all duration-200 hover:-translate-y-1 hover:shadow-[0_16px_40px_rgba(139,92,246,.12)] hover:border-violet-200 cursor-default shadow-[0_2px_8px_rgba(99,102,241,.06)] stat-top-violet">
                    <div class="w-10 h-10 rounded-xl flex items-center justify-center mb-3.5 bg-violet-100 text-violet-500">
                        <svg width="20" height="20">
                            <use href="#fi-book" />
                        </svg>
                    </div>
                    <div class="font-mono-dm text-[.6rem] font-bold tracking-widest uppercase text-gray-400 mb-1">Mapel Diampu
                    </div>
                    <div class="text-[2.1rem] font-extrabold text-gray-900 leading-none tracking-tighter">
                        <?php echo e($totalMapelDiapu ?? 0); ?></div>
                    <div class="text-[.68rem] text-gray-500 mt-1.5">Semester <?php echo e(ucfirst($semester)); ?></div>
                    <div class="mt-2.5 h-0.5 rounded bg-violet-50 overflow-hidden">
                        <div class="h-full rounded prog-violet" style="width:<?php echo e(min(($totalMapelDiapu ?? 0) * 20, 100)); ?>%"></div>
                    </div>
                </div>
            <?php endif; ?>

            <?php if (\Illuminate\Support\Facades\Blade::check('hasanyrole', 'admin|wali_kelas|kepala_sekolah')): ?>
                <div
                    class="bg-white rounded-2xl p-5 border border-indigo-50 relative overflow-hidden transition-all duration-200 hover:-translate-y-1 hover:shadow-[0_16px_40px_rgba(59,130,246,.12)] hover:border-blue-200 cursor-default shadow-[0_2px_8px_rgba(99,102,241,.06)] stat-top-blue">
                    <div class="w-10 h-10 rounded-xl flex items-center justify-center mb-3.5 bg-blue-100 text-blue-500">
                        <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2"
                            viewBox="0 0 24 24">
                            <path d="M3 9l9-7 9 7v11a2 2 0 01-2 2H5a2 2 0 01-2-2z" />
                            <polyline points="9 22 9 12 15 12 15 22" />
                        </svg>
                    </div>
                    <div class="font-mono-dm text-[.6rem] font-bold tracking-widest uppercase text-gray-400 mb-1">Total Kelas
                    </div>
                    <div class="text-[2.1rem] font-extrabold text-gray-900 leading-none tracking-tighter"><?php echo e($totalKelas); ?>

                    </div>
                    <div class="text-[.68rem] text-gray-500 mt-1.5">Kelas aktif</div>
                    <div class="mt-2.5 h-0.5 rounded bg-blue-50 overflow-hidden">
                        <div class="h-full rounded prog-blue" style="width:60%"></div>
                    </div>
                </div>
            <?php endif; ?>

            <?php if (\Illuminate\Support\Facades\Blade::check('hasanyrole', 'admin|wali_kelas|kepala_sekolah')): ?>
                <div
                    class="bg-white rounded-2xl p-5 border border-indigo-50 relative overflow-hidden transition-all duration-200 hover:-translate-y-1 hover:shadow-[0_16px_40px_rgba(16,185,129,.12)] hover:border-emerald-200 cursor-default shadow-[0_2px_8px_rgba(99,102,241,.06)] stat-top-emerald">
                    <div class="w-10 h-10 rounded-xl flex items-center justify-center mb-3.5 bg-emerald-100 text-emerald-500">
                        <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2"
                            viewBox="0 0 24 24">
                            <path d="M16 21v-2a4 4 0 00-4-4H6a4 4 0 00-4 4v2" />
                            <circle cx="9" cy="7" r="4" />
                            <line x1="19" y1="8" x2="19" y2="14" />
                            <line x1="22" y1="11" x2="16" y2="11" />
                        </svg>
                    </div>
                    <div class="font-mono-dm text-[.6rem] font-bold tracking-widest uppercase text-gray-400 mb-1">Siswa
                        Laki-laki</div>
                    <div class="text-[2.1rem] font-extrabold text-gray-900 leading-none tracking-tighter"><?php echo e($totalLaki); ?>

                    </div>
                    <div class="text-[.68rem] text-gray-500 mt-1.5">Dari total siswa</div>
                    <div class="mt-2.5 h-0.5 rounded bg-emerald-50 overflow-hidden">
                        <div class="h-full rounded prog-emerald"
                            style="width:<?php echo e($totalSiswa > 0 ? round(($totalLaki / $totalSiswa) * 100) : 0); ?>%"></div>
                    </div>
                </div>
            <?php endif; ?>

            <?php if (\Illuminate\Support\Facades\Blade::check('hasanyrole', 'admin|wali_kelas|kepala_sekolah')): ?>
                <div
                    class="bg-white rounded-2xl p-5 border border-indigo-50 relative overflow-hidden transition-all duration-200 hover:-translate-y-1 hover:shadow-[0_16px_40px_rgba(245,158,11,.12)] hover:border-amber-200 cursor-default shadow-[0_2px_8px_rgba(99,102,241,.06)] stat-top-amber">
                    <div class="w-10 h-10 rounded-xl flex items-center justify-center mb-3.5 bg-amber-100 text-amber-500">
                        <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2"
                            viewBox="0 0 24 24">
                            <path d="M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2" />
                            <circle cx="12" cy="7" r="4" />
                        </svg>
                    </div>
                    <div class="font-mono-dm text-[.6rem] font-bold tracking-widest uppercase text-gray-400 mb-1">Siswa
                        Perempuan</div>
                    <div class="text-[2.1rem] font-extrabold text-gray-900 leading-none tracking-tighter">
                        <?php echo e($totalPerempuan); ?></div>
                    <div class="text-[.68rem] text-gray-500 mt-1.5">Dari total siswa</div>
                    <div class="mt-2.5 h-0.5 rounded bg-amber-50 overflow-hidden">
                        <div class="h-full rounded prog-amber"
                            style="width:<?php echo e($totalSiswa > 0 ? round(($totalPerempuan / $totalSiswa) * 100) : 0); ?>%"></div>
                    </div>
                </div>
            <?php endif; ?>

            <?php if (\Illuminate\Support\Facades\Blade::check('hasanyrole', 'admin|wali_kelas|kepala_sekolah')): ?>
                <div
                    class="bg-white rounded-2xl p-5 border border-indigo-50 relative overflow-hidden transition-all duration-200 hover:-translate-y-1 hover:shadow-[0_16px_40px_rgba(139,92,246,.12)] hover:border-violet-200 cursor-default shadow-[0_2px_8px_rgba(99,102,241,.06)] stat-top-violet">
                    <div class="w-10 h-10 rounded-xl flex items-center justify-center mb-3.5 bg-violet-100 text-violet-500">
                        <svg width="20" height="20">
                            <use href="#fi-book" />
                        </svg>
                    </div>
                    <div class="font-mono-dm text-[.6rem] font-bold tracking-widest uppercase text-gray-400 mb-1">Pembelajaran
                    </div>
                    <div class="text-[2.1rem] font-extrabold text-gray-900 leading-none tracking-tighter">
                        <?php echo e($totalPembelajaran); ?></div>
                    <div class="text-[.68rem] text-gray-500 mt-1.5">Semester <?php echo e(ucfirst($semester)); ?> <?php echo e($tahun); ?>

                    </div>
                    <div class="mt-2.5 h-0.5 rounded bg-violet-50 overflow-hidden">
                        <div class="h-full rounded prog-violet" style="width:<?php echo e(min($totalPembelajaran * 5, 100)); ?>%"></div>
                    </div>
                </div>
            <?php endif; ?>

            <?php if (\Illuminate\Support\Facades\Blade::check('hasanyrole', 'admin|wali_kelas|guru|kepala_sekolah')): ?>
                <div
                    class="bg-white rounded-2xl p-5 border border-indigo-50 relative overflow-hidden transition-all duration-200 hover:-translate-y-1 hover:shadow-[0_16px_40px_rgba(14,165,233,.12)] hover:border-sky-200 cursor-default shadow-[0_2px_8px_rgba(99,102,241,.06)] stat-top-sky">
                    <div class="w-10 h-10 rounded-xl flex items-center justify-center mb-3.5 bg-sky-100 text-sky-500">
                        <svg width="20" height="20">
                            <use href="#fi-calendar" />
                        </svg>
                    </div>
                    <div class="font-mono-dm text-[.6rem] font-bold tracking-widest uppercase text-gray-400 mb-1">Jadwal Kelas
                    </div>
                    <div class="text-[2.1rem] font-extrabold text-gray-900 leading-none tracking-tighter"><?php echo e($pctJadwal); ?>%
                    </div>
                    <div class="text-[.68rem] text-gray-500 mt-1.5"><?php echo e($totalSlotTerisi); ?>/<?php echo e($totalSlotMax); ?> slot terisi
                    </div>
                    <div class="mt-2.5 h-0.5 rounded bg-sky-50 overflow-hidden">
                        <div class="h-full rounded prog-sky" style="width:<?php echo e($pctJadwal); ?>%"></div>
                    </div>
                </div>
            <?php endif; ?>

            <?php if (\Illuminate\Support\Facades\Blade::check('hasrole', 'wali_murid')): ?>
                <div
                    class="bg-white rounded-2xl p-5 border border-indigo-50 relative overflow-hidden transition-all duration-200 hover:-translate-y-1 hover:shadow-[0_16px_40px_rgba(16,185,129,.12)] hover:border-emerald-200 cursor-default shadow-[0_2px_8px_rgba(99,102,241,.06)] stat-top-emerald">
                    <div class="w-10 h-10 rounded-xl flex items-center justify-center mb-3.5 bg-emerald-100 text-emerald-500">
                        <svg width="20" height="20">
                            <use href="#fi-check" />
                        </svg>
                    </div>
                    <div class="font-mono-dm text-[.6rem] font-bold tracking-widest uppercase text-gray-400 mb-1">Kehadiran
                        Anak</div>
                    <div class="text-[2.1rem] font-extrabold text-gray-900 leading-none tracking-tighter">
                        <?php echo e($pctHadirAnak ?? 0); ?>%</div>
                    <div class="text-[.68rem] text-gray-500 mt-1.5"><?php echo e($totalHadirAnak ?? 0); ?> hari hadir</div>
                    <div class="mt-2.5 h-0.5 rounded bg-emerald-50 overflow-hidden">
                        <div class="h-full rounded prog-emerald" style="width:<?php echo e($pctHadirAnak ?? 0); ?>%"></div>
                    </div>
                </div>
                <div
                    class="bg-white rounded-2xl p-5 border border-indigo-50 relative overflow-hidden transition-all duration-200 hover:-translate-y-1 hover:shadow-[0_16px_40px_rgba(245,158,11,.12)] hover:border-amber-200 cursor-default shadow-[0_2px_8px_rgba(99,102,241,.06)] stat-top-amber">
                    <div class="w-10 h-10 rounded-xl flex items-center justify-center mb-3.5 bg-amber-100 text-amber-500">
                        <svg width="20" height="20">
                            <use href="#fi-star" />
                        </svg>
                    </div>
                    <div class="font-mono-dm text-[.6rem] font-bold tracking-widest uppercase text-gray-400 mb-1">Rata-rata
                        Nilai</div>
                    <div class="text-[2.1rem] font-extrabold text-gray-900 leading-none tracking-tighter">
                        <?php echo e($rataRataNilaiAnak ?? '-'); ?></div>
                    <div class="text-[.68rem] text-gray-500 mt-1.5">Semester <?php echo e(ucfirst($semester)); ?></div>
                    <div class="mt-2.5 h-0.5 rounded bg-amber-50 overflow-hidden">
                        <div class="h-full rounded prog-amber"
                            style="width:<?php echo e(isset($rataRataNilaiAnak) ? min($rataRataNilaiAnak, 100) : 0); ?>%"></div>
                    </div>
                </div>
            <?php endif; ?>

        </div>


        
        <div class="grid grid-cols-1 lg:grid-cols-[1fr_300px] gap-4 relative z-[1]">

            
            <div class="space-y-4">

                <?php if (\Illuminate\Support\Facades\Blade::check('hasanyrole', 'admin|wali_kelas|kepala_sekolah')): ?>
                    
                    <div
                        class="bg-white rounded-2xl border border-indigo-50 overflow-hidden shadow-[0_2px_8px_rgba(99,102,241,.06)]">
                        <div class="px-5 py-4 border-b border-indigo-50 flex items-center justify-between">
                            <div class="flex items-center gap-2 text-[.8rem] font-bold text-gray-900">
                                <span class="w-1.5 h-1.5 rounded-full flex-shrink-0"
                                    style="background:linear-gradient(135deg,#6366f1,#3b82f6)"></span>
                                <?php if (\Illuminate\Support\Facades\Blade::check('hasrole', 'wali_kelas')): ?>
                                    Siswa Kelas <?php echo e($kelasWali->nama_kelas ?? ''); ?>

                                <?php else: ?>
                                    Siswa Terbaru Ditambahkan
                                <?php endif; ?>
                            </div>
                            <a href="<?php echo e(route('siswa.index')); ?>"
                                class="text-[.68rem] font-bold text-indigo-500 no-underline px-2.5 py-1 rounded-lg bg-indigo-50 border border-indigo-100 hover:bg-indigo-100 transition-colors">Lihat
                                Semua →</a>
                        </div>
                        <?php if($siswasTerbaru->isEmpty()): ?>
                            <div class="text-center py-8 text-[.76rem] text-gray-400">Belum ada data siswa</div>
                        <?php else: ?>
                            <div class="overflow-x-auto">
                                <table class="w-full border-collapse">
                                    <thead>
                                        <tr>
                                            <th
                                                class="font-mono-dm text-[.6rem] font-bold tracking-widest uppercase text-gray-400 px-4 py-2 text-left bg-gray-50 border-b border-indigo-50">
                                                Siswa</th>
                                            <th
                                                class="font-mono-dm text-[.6rem] font-bold tracking-widest uppercase text-gray-400 px-4 py-2 text-left bg-gray-50 border-b border-indigo-50">
                                                NISN</th>
                                            <th
                                                class="font-mono-dm text-[.6rem] font-bold tracking-widest uppercase text-gray-400 px-4 py-2 text-left bg-gray-50 border-b border-indigo-50">
                                                Kelas</th>
                                            <th
                                                class="font-mono-dm text-[.6rem] font-bold tracking-widest uppercase text-gray-400 px-4 py-2 text-left bg-gray-50 border-b border-indigo-50">
                                                Jenis Kelamin</th>
                                            <th class="bg-gray-50 border-b border-indigo-50 px-4 py-2"></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php $__currentLoopData = $siswasTerbaru; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <tr class="hover:bg-gray-50 transition-colors">
                                                <td
                                                    class="px-4 py-2.5 text-[.76rem] text-gray-600 border-b border-indigo-50/50 align-middle">
                                                    <div class="flex items-center gap-2.5">
                                                        <div
                                                            class="w-7 h-7 rounded-full flex items-center justify-center text-[.7rem] font-bold text-white flex-shrink-0
                                                    <?php echo e($s->jenis_kelamin == 'laki-laki' ? 'bg-gradient-to-br from-indigo-500 to-indigo-400' : 'bg-gradient-to-br from-pink-500 to-rose-500'); ?>">
                                                            <?php echo e(strtoupper(substr($s->nama_lengkap, 0, 1))); ?>

                                                        </div>
                                                        <div>
                                                            <div class="font-semibold text-gray-900"><?php echo e($s->nama_lengkap); ?>

                                                            </div>
                                                            <div class="font-mono-dm text-[.64rem] text-gray-400">
                                                                <?php echo e($s->niss); ?></div>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td
                                                    class="px-4 py-2.5 font-mono-dm text-[.72rem] text-gray-500 border-b border-indigo-50/50">
                                                    <?php echo e($s->nisn ?? '-'); ?></td>
                                                <td
                                                    class="px-4 py-2.5 text-[.76rem] text-gray-600 border-b border-indigo-50/50">
                                                    <?php echo e($s->kelas->nama_kelas ?? '-'); ?></td>
                                                <td class="px-4 py-2.5 border-b border-indigo-50/50">
                                                    <span
                                                        class="inline-block px-2 py-0.5 rounded-full text-[.62rem] font-bold
                                                <?php echo e($s->jenis_kelamin == 'laki-laki' ? 'bg-indigo-50 text-violet-600 border border-indigo-200' : 'bg-pink-50 text-pink-600 border border-pink-200'); ?>">
                                                        <?php echo e(ucfirst($s->jenis_kelamin)); ?>

                                                    </span>
                                                </td>
                                                <td class="px-4 py-2.5 border-b border-indigo-50/50">
                                                    <a href="<?php echo e(route('siswa.show', $s->id)); ?>"
                                                        class="text-[.68rem] font-bold text-indigo-500 no-underline">Detail
                                                        →</a>
                                                </td>
                                            </tr>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>

                <?php if (\Illuminate\Support\Facades\Blade::check('hasrole', 'guru')): ?>
                    
                    <div
                        class="bg-white rounded-2xl border border-indigo-50 overflow-hidden shadow-[0_2px_8px_rgba(99,102,241,.06)]">
                        <div class="px-5 py-4 border-b border-indigo-50 flex items-center justify-between">
                            <div class="flex items-center gap-2 text-[.8rem] font-bold text-gray-900">
                                <span class="w-1.5 h-1.5 rounded-full flex-shrink-0"
                                    style="background:linear-gradient(135deg,#6366f1,#3b82f6)"></span>
                                Jadwal Mengajar Hari Ini — <?php echo e($today); ?>

                            </div>
                            <a href="<?php echo e(route('jadwal-kelas.index')); ?>"
                                class="text-[.68rem] font-bold text-indigo-500 no-underline px-2.5 py-1 rounded-lg bg-indigo-50 border border-indigo-100 hover:bg-indigo-100 transition-colors">Semua
                                →</a>
                        </div>
                        <?php if(isset($jadwalGuruHariIni) && $jadwalGuruHariIni->isEmpty()): ?>
                            <div class="py-8 text-center">
                                <svg width="36" height="36" class="mx-auto mb-2.5 opacity-25">
                                    <use href="#fi-calendar" />
                                </svg>
                                <p class="text-[.76rem] text-gray-400">Tidak ada jadwal mengajar hari ini</p>
                            </div>
                        <?php else: ?>
                            <div class="py-3">
                                <?php $__currentLoopData = $jadwalGuruHariIni ?? collect(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $kelasId => $slots): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <?php $namaKelas = $slots->first()->kelas->nama_kelas ?? '-'; ?>
                                    <div class="mx-3.5 mb-3 border border-indigo-100 rounded-xl overflow-hidden">
                                        <div
                                            class="flex items-center justify-between px-3.5 py-2 bg-indigo-50/50 border-b border-indigo-100">
                                            <span
                                                class="text-[.76rem] font-extrabold text-gray-900"><?php echo e($namaKelas); ?></span>
                                            <span
                                                class="font-mono-dm text-[.63rem] font-bold text-indigo-500 bg-indigo-100/70 px-2 py-0.5 rounded-lg"><?php echo e($slots->count()); ?>

                                                JP</span>
                                        </div>
                                        <?php $__currentLoopData = $slots->sortBy('jamPelajaran.ke'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $slot): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <div
                                                class="flex items-center gap-2.5 px-3.5 py-1.5 border-t border-indigo-50 text-[.72rem] hover:bg-gray-50 transition-colors">
                                                <span
                                                    class="font-mono-dm text-[.62rem] font-bold text-indigo-500 w-7 flex-shrink-0">JP<?php echo e($slot->jamPelajaran->ke ?? '-'); ?></span>
                                                <span
                                                    class="font-mono-dm text-[.62rem] text-gray-400 w-20 flex-shrink-0"><?php echo e(substr($slot->jamPelajaran->jam_mulai ?? '', 0, 5)); ?>–<?php echo e(substr($slot->jamPelajaran->jam_selesai ?? '', 0, 5)); ?></span>
                                                <span
                                                    class="font-bold text-gray-900 flex-1 text-[.73rem]"><?php echo e($slot->mataPelajaran->nama_mapel ?? '-'); ?></span>
                                                <a href="<?php echo e(route('absensi.siswa.index')); ?>"
                                                    class="text-[.62rem] font-bold text-emerald-500 no-underline bg-emerald-50 px-2 py-0.5 rounded-lg border border-emerald-200">Absensi</a>
                                            </div>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </div>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </div>
                        <?php endif; ?>
                    </div>

                    
                    <div
                        class="bg-white rounded-2xl border border-indigo-50 overflow-hidden shadow-[0_2px_8px_rgba(99,102,241,.06)]">
                        <div class="px-5 py-4 border-b border-indigo-50 flex items-center justify-between">
                            <div class="flex items-center gap-2 text-[.8rem] font-bold text-gray-900">
                                <span class="w-1.5 h-1.5 rounded-full flex-shrink-0"
                                    style="background:linear-gradient(135deg,#6366f1,#3b82f6)"></span>
                                Absensi Terbaru (Input Saya)
                            </div>
                            <a href="<?php echo e(route('absensi.siswa.index')); ?>"
                                class="text-[.68rem] font-bold text-indigo-500 no-underline px-2.5 py-1 rounded-lg bg-indigo-50 border border-indigo-100 hover:bg-indigo-100 transition-colors">Kelola
                                →</a>
                        </div>
                        <?php if(isset($absensiTerbaruGuru) && $absensiTerbaruGuru->isEmpty()): ?>
                            <div class="py-8 text-center text-[.76rem] text-gray-400">Belum ada absensi yang diinput</div>
                        <?php else: ?>
                            <div class="overflow-x-auto">
                                <table class="w-full border-collapse">
                                    <thead>
                                        <tr>
                                            <th
                                                class="font-mono-dm text-[.6rem] font-bold tracking-widest uppercase text-gray-400 px-4 py-2 text-left bg-gray-50 border-b border-indigo-50">
                                                Siswa</th>
                                            <th
                                                class="font-mono-dm text-[.6rem] font-bold tracking-widest uppercase text-gray-400 px-4 py-2 text-left bg-gray-50 border-b border-indigo-50">
                                                Kelas</th>
                                            <th
                                                class="font-mono-dm text-[.6rem] font-bold tracking-widest uppercase text-gray-400 px-4 py-2 text-left bg-gray-50 border-b border-indigo-50">
                                                Tgl</th>
                                            <th
                                                class="font-mono-dm text-[.6rem] font-bold tracking-widest uppercase text-gray-400 px-4 py-2 text-left bg-gray-50 border-b border-indigo-50">
                                                Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php $__currentLoopData = $absensiTerbaruGuru ?? collect(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ab): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <?php $s = $ab->status ?? '-'; ?>
                                            <tr class="hover:bg-gray-50 transition-colors">
                                                <td
                                                    class="px-4 py-2.5 font-semibold text-gray-900 text-[.76rem] border-b border-indigo-50/50">
                                                    <?php echo e($ab->siswa->nama_lengkap ?? '-'); ?></td>
                                                <td
                                                    class="px-4 py-2.5 text-[.76rem] text-gray-600 border-b border-indigo-50/50">
                                                    <?php echo e($ab->siswa->kelas->nama_kelas ?? '-'); ?></td>
                                                <td
                                                    class="px-4 py-2.5 font-mono-dm text-[.7rem] text-gray-500 border-b border-indigo-50/50">
                                                    <?php echo e(\Carbon\Carbon::parse($ab->tanggal)->format('d/m')); ?></td>
                                                <td class="px-4 py-2.5 border-b border-indigo-50/50">
                                                    <span
                                                        class="inline-block px-2 py-0.5 rounded-full text-[.62rem] font-bold
                                                <?php echo e($s == 'hadir'
                                                    ? 'bg-emerald-50 text-emerald-600 border border-emerald-200'
                                                    : ($s == 'izin'
                                                        ? 'bg-blue-50 text-blue-600 border border-blue-200'
                                                        : ($s == 'sakit'
                                                            ? 'bg-amber-50 text-amber-600 border border-amber-200'
                                                            : 'bg-red-50 text-red-600 border border-red-200'))); ?>">
                                                        <?php echo e(ucfirst($s)); ?>

                                                    </span>
                                                </td>
                                            </tr>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>

                <?php if (\Illuminate\Support\Facades\Blade::check('hasrole', 'wali_murid')): ?>
                    
                    <div
                        class="bg-white rounded-2xl border border-indigo-50 overflow-hidden shadow-[0_2px_8px_rgba(99,102,241,.06)]">
                        <div class="px-5 py-4 border-b border-indigo-50 flex items-center justify-between">
                            <div class="flex items-center gap-2 text-[.8rem] font-bold text-gray-900">
                                <span class="w-1.5 h-1.5 rounded-full flex-shrink-0"
                                    style="background:linear-gradient(135deg,#6366f1,#3b82f6)"></span>
                                Jadwal Anak Hari Ini — <?php echo e($today); ?>

                            </div>
                            <a href="<?php echo e(route('jadwal-kelas.index')); ?>"
                                class="text-[.68rem] font-bold text-indigo-500 no-underline px-2.5 py-1 rounded-lg bg-indigo-50 border border-indigo-100 hover:bg-indigo-100 transition-colors">Semua
                                →</a>
                        </div>
                        <?php if(isset($jadwalAnakHariIni) && $jadwalAnakHariIni->isEmpty()): ?>
                            <div class="py-8 text-center">
                                <svg width="36" height="36" class="mx-auto mb-2.5 opacity-25">
                                    <use href="#fi-calendar" />
                                </svg>
                                <p class="text-[.76rem] text-gray-400">Tidak ada jadwal hari ini</p>
                            </div>
                        <?php else: ?>
                            <div class="py-3">
                                <?php $__currentLoopData = $jadwalAnakHariIni ?? collect(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $kelasId => $slots): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <?php $namaKelas = $slots->first()->kelas->nama_kelas ?? '-'; ?>
                                    <div class="mx-3.5 mb-3 border border-indigo-100 rounded-xl overflow-hidden">
                                        <div
                                            class="flex items-center justify-between px-3.5 py-2 bg-indigo-50/50 border-b border-indigo-100">
                                            <span
                                                class="text-[.76rem] font-extrabold text-gray-900"><?php echo e($namaKelas); ?></span>
                                            <span
                                                class="font-mono-dm text-[.63rem] font-bold text-indigo-500 bg-indigo-100/70 px-2 py-0.5 rounded-lg"><?php echo e($slots->count()); ?>

                                                JP</span>
                                        </div>
                                        <?php $__currentLoopData = $slots->sortBy('jamPelajaran.ke'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $slot): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <div
                                                class="flex items-center gap-2.5 px-3.5 py-1.5 border-t border-indigo-50 text-[.72rem] hover:bg-gray-50 transition-colors">
                                                <span
                                                    class="font-mono-dm text-[.62rem] font-bold text-indigo-500 w-7 flex-shrink-0">JP<?php echo e($slot->jamPelajaran->ke ?? '-'); ?></span>
                                                <span
                                                    class="font-mono-dm text-[.62rem] text-gray-400 w-20 flex-shrink-0"><?php echo e(substr($slot->jamPelajaran->jam_mulai ?? '', 0, 5)); ?>–<?php echo e(substr($slot->jamPelajaran->jam_selesai ?? '', 0, 5)); ?></span>
                                                <span
                                                    class="font-bold text-gray-900 flex-1 text-[.73rem]"><?php echo e($slot->mataPelajaran->nama_mapel ?? '-'); ?></span>
                                                <span
                                                    class="text-[.65rem] text-gray-500"><?php echo e($slot->guru->nama ?? '-'); ?></span>
                                            </div>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </div>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </div>
                        <?php endif; ?>
                    </div>

                    
                    <div
                        class="bg-white rounded-2xl border border-indigo-50 overflow-hidden shadow-[0_2px_8px_rgba(99,102,241,.06)]">
                        <div class="px-5 py-4 border-b border-indigo-50">
                            <div class="flex items-center gap-2 text-[.8rem] font-bold text-gray-900">
                                <span class="w-1.5 h-1.5 rounded-full flex-shrink-0"
                                    style="background:linear-gradient(135deg,#6366f1,#3b82f6)"></span>
                                Rekap Absensi Anak
                            </div>
                        </div>
                        <div class="p-5">
                            <div class="grid grid-cols-4 gap-2.5 mb-4">
                                <?php
                                    $statuses = [
                                        'hadir' => [
                                            'label' => 'Hadir',
                                            'color' => 'text-emerald-500',
                                            'bg' => 'bg-emerald-50',
                                            'border' => 'border-emerald-100',
                                        ],
                                        'izin' => [
                                            'label' => 'Izin',
                                            'color' => 'text-blue-500',
                                            'bg' => 'bg-blue-50',
                                            'border' => 'border-blue-100',
                                        ],
                                        'sakit' => [
                                            'label' => 'Sakit',
                                            'color' => 'text-amber-500',
                                            'bg' => 'bg-amber-50',
                                            'border' => 'border-amber-100',
                                        ],
                                        'alpha' => [
                                            'label' => 'Alpha',
                                            'color' => 'text-red-500',
                                            'bg' => 'bg-red-50',
                                            'border' => 'border-red-100',
                                        ],
                                    ];
                                ?>
                                <?php $__currentLoopData = $statuses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $st): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <div class="<?php echo e($st['bg']); ?> border <?php echo e($st['border']); ?> rounded-xl p-3 text-center">
                                        <div class="text-[1.4rem] font-extrabold <?php echo e($st['color']); ?>">
                                            <?php echo e($rekapAbsensiAnak[$key] ?? 0); ?></div>
                                        <div class="font-mono-dm text-[.63rem] text-gray-400 mt-0.5"><?php echo e($st['label']); ?></div>
                                    </div>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>

                <?php if (\Illuminate\Support\Facades\Blade::check('hasanyrole', 'admin|wali_kelas|kepala_sekolah')): ?>
                    
                    <div
                        class="bg-white rounded-2xl border border-indigo-50 overflow-hidden shadow-[0_2px_8px_rgba(99,102,241,.06)]">
                        <div class="px-5 py-4 border-b border-indigo-50 flex items-center justify-between">
                            <div class="flex items-center gap-2 text-[.8rem] font-bold text-gray-900">
                                <span class="w-1.5 h-1.5 rounded-full flex-shrink-0"
                                    style="background:linear-gradient(135deg,#6366f1,#3b82f6)"></span>
                                Jadwal Hari Ini — <?php echo e($today); ?>

                            </div>
                            <a href="<?php echo e(route('jadwal-kelas.index')); ?>"
                                class="text-[.68rem] font-bold text-indigo-500 no-underline px-2.5 py-1 rounded-lg bg-indigo-50 border border-indigo-100 hover:bg-indigo-100 transition-colors">Lihat
                                Semua →</a>
                        </div>
                        <?php if($jadwalHariIni->isEmpty()): ?>
                            <div class="py-8 text-center">
                                <svg width="36" height="36" class="mx-auto mb-2.5 opacity-25">
                                    <use href="#fi-calendar" />
                                </svg>
                                <p class="text-[.76rem] text-gray-400">Tidak ada jadwal hari ini atau belum digenerate.</p>
                            </div>
                        <?php else: ?>
                            <div class="py-3">
                                <?php $__currentLoopData = $jadwalHariIni; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $kelasId => $slots): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <?php $namaKelas = $slots->first()->kelas->nama_kelas ?? '-'; ?>
                                    <div class="mx-3.5 mb-3 border border-indigo-100 rounded-xl overflow-hidden">
                                        <div
                                            class="flex items-center justify-between px-3.5 py-2 bg-indigo-50/50 border-b border-indigo-100">
                                            <span
                                                class="text-[.76rem] font-extrabold text-gray-900"><?php echo e($namaKelas); ?></span>
                                            <span
                                                class="font-mono-dm text-[.63rem] font-bold text-indigo-500 bg-indigo-100/70 px-2 py-0.5 rounded-lg"><?php echo e($slots->count()); ?>

                                                JP</span>
                                        </div>
                                        <?php $__currentLoopData = $slots->sortBy('jamPelajaran.ke'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $slot): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <div
                                                class="flex items-center gap-2.5 px-3.5 py-1.5 border-t border-indigo-50 text-[.72rem] hover:bg-gray-50 transition-colors">
                                                <span
                                                    class="font-mono-dm text-[.62rem] font-bold text-indigo-500 w-7 flex-shrink-0">JP<?php echo e($slot->jamPelajaran->ke ?? '-'); ?></span>
                                                <span
                                                    class="font-mono-dm text-[.62rem] text-gray-400 w-20 flex-shrink-0"><?php echo e(substr($slot->jamPelajaran->jam_mulai ?? '', 0, 5)); ?>–<?php echo e(substr($slot->jamPelajaran->jam_selesai ?? '', 0, 5)); ?></span>
                                                <span
                                                    class="font-bold text-gray-900 flex-1 text-[.73rem]"><?php echo e($slot->mataPelajaran->nama_mapel ?? '-'); ?></span>
                                                <span
                                                    class="text-[.65rem] text-gray-500"><?php echo e($slot->guru->nama ?? '-'); ?></span>
                                            </div>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </div>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>

            </div>

            
            <div class="space-y-3.5">

                <?php if (\Illuminate\Support\Facades\Blade::check('hasanyrole', 'admin|wali_kelas|kepala_sekolah')): ?>
                    
                    <div
                        class="bg-white rounded-2xl border border-indigo-50 overflow-hidden shadow-[0_2px_8px_rgba(99,102,241,.06)]">
                        <div class="px-5 py-4 border-b border-indigo-50 flex items-center justify-between">
                            <div class="flex items-center gap-2 text-[.8rem] font-bold text-gray-900">
                                <span class="w-1.5 h-1.5 rounded-full flex-shrink-0"
                                    style="background:linear-gradient(135deg,#6366f1,#3b82f6)"></span>
                                Daftar Kelas
                            </div>
                            <span
                                class="font-mono-dm text-[.66rem] font-bold text-indigo-500 bg-indigo-50 px-2.5 py-0.5 rounded-full border border-indigo-100"><?php echo e($totalKelas); ?>

                                Kelas</span>
                        </div>
                        <?php $__empty_1 = true; $__currentLoopData = $kelas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <div
                                class="flex items-center justify-between px-5 py-2.5 border-b border-indigo-50/60 hover:bg-gray-50 transition-colors last:border-0">
                                <div>
                                    <div class="text-[.8rem] font-bold text-gray-900"><?php echo e($k->nama_kelas); ?></div>
                                    <div class="font-mono-dm text-[.64rem] text-gray-400"><?php echo e($k->jurusan ?? ''); ?> ·
                                        <?php echo e($k->tahun_ajaran ?? ''); ?></div>
                                </div>
                                <span
                                    class="font-mono-dm text-[.68rem] font-bold text-indigo-500 bg-indigo-50 px-2.5 py-0.5 rounded-full border border-indigo-100"><?php echo e($k->siswa_count ?? 0); ?>

                                    siswa</span>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <div class="py-8 text-center text-[.76rem] text-gray-400">Belum ada kelas</div>
                        <?php endif; ?>
                    </div>


                <?php endif; ?>

                <?php if (\Illuminate\Support\Facades\Blade::check('hasrole', 'guru')): ?>
                    
                    <div
                        class="bg-white rounded-2xl border border-indigo-50 overflow-hidden shadow-[0_2px_8px_rgba(99,102,241,.06)]">
                        <div class="px-5 py-4 border-b border-indigo-50 flex items-center justify-between">
                            <div class="flex items-center gap-2 text-[.8rem] font-bold text-gray-900">
                                <span class="w-1.5 h-1.5 rounded-full flex-shrink-0"
                                    style="background:linear-gradient(135deg,#6366f1,#3b82f6)"></span>
                                Pembelajaran Saya
                            </div>
                            <a href="<?php echo e(route('raport.guru.index')); ?>"
                                class="text-[.68rem] font-bold text-indigo-500 no-underline px-2.5 py-1 rounded-lg bg-indigo-50 border border-indigo-100 hover:bg-indigo-100 transition-colors">Input
                                Nilai →</a>
                        </div>
                        <?php $__empty_1 = true; $__currentLoopData = $pembelajaranGuru ?? collect(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <div
                                class="flex items-center justify-between px-5 py-2.5 border-b border-indigo-50/60 hover:bg-gray-50 transition-colors last:border-0">
                                <div>
                                    <div class="text-[.8rem] font-bold text-gray-900">
                                        <?php echo e($p->mataPelajaran->nama_mapel ?? '-'); ?></div>
                                    <div class="font-mono-dm text-[.64rem] text-gray-400"><?php echo e($p->kelas->nama_kelas ?? '-'); ?>

                                        · <?php echo e(ucfirst($semester)); ?></div>
                                </div>
                                <a href="<?php echo e(route('raport.guru.input', $p->id)); ?>"
                                    class="text-[.62rem] font-bold text-indigo-500 no-underline bg-indigo-50 px-2 py-0.5 rounded-lg border border-indigo-100">Nilai</a>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <div class="py-8 text-center text-[.76rem] text-gray-400">Tidak ada pembelajaran aktif</div>
                        <?php endif; ?>
                    </div>

                    
                    <div
                        class="bg-white rounded-2xl border border-indigo-50 overflow-hidden shadow-[0_2px_8px_rgba(99,102,241,.06)]">
                        <div class="px-5 py-4 border-b border-indigo-50 flex items-center justify-between">
                            <div class="flex items-center gap-2 text-[.8rem] font-bold text-gray-900">
                                <span class="w-1.5 h-1.5 rounded-full flex-shrink-0"
                                    style="background:linear-gradient(135deg,#6366f1,#3b82f6)"></span>
                                Absensi Saya Hari Ini
                            </div>
                            <a href="<?php echo e(route('absensi.guru.index')); ?>"
                                class="text-[.68rem] font-bold text-indigo-500 no-underline px-2.5 py-1 rounded-lg bg-indigo-50 border border-indigo-100 hover:bg-indigo-100 transition-colors">Kelola
                                →</a>
                        </div>
                        <div class="p-4 text-center">
                            <?php if(isset($absensiGuruHariIni)): ?>
                                <span
                                    class="inline-block px-4 py-1.5 rounded-full text-[.78rem] font-bold
                                <?php echo e($absensiGuruHariIni->status == 'hadir'
                                    ? 'bg-emerald-50 text-emerald-600 border border-emerald-200'
                                    : ($absensiGuruHariIni->status == 'izin'
                                        ? 'bg-blue-50 text-blue-600 border border-blue-200'
                                        : 'bg-amber-50 text-amber-600 border border-amber-200')); ?>">
                                    <?php echo e(ucfirst($absensiGuruHariIni->status)); ?>

                                </span>
                            <?php else: ?>
                                <p class="text-[.76rem] text-gray-400 mb-2.5">Belum diabsen hari ini</p>
                                <a href="<?php echo e(route('absensi.guru.index')); ?>"
                                    class="inline-block text-[.72rem] font-bold text-emerald-500 no-underline px-4 py-1.5 bg-emerald-50 rounded-xl border border-emerald-200">Input
                                    Absensi →</a>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endif; ?>

                <?php if (\Illuminate\Support\Facades\Blade::check('hasrole', 'wali_murid')): ?>
                    
                    <div
                        class="bg-white rounded-2xl border border-indigo-50 overflow-hidden shadow-[0_2px_8px_rgba(99,102,241,.06)]">
                        <div class="px-5 py-4 border-b border-indigo-50">
                            <div class="flex items-center gap-2 text-[.8rem] font-bold text-gray-900">
                                <span class="w-1.5 h-1.5 rounded-full flex-shrink-0"
                                    style="background:linear-gradient(135deg,#6366f1,#3b82f6)"></span>
                                Info Kelas Anak
                            </div>
                        </div>
                        <?php if(isset($kelasAnak)): ?>
                            <div class="p-5">
                                <div class="text-center mb-3.5">
                                    <div class="text-[1.8rem] font-extrabold text-gray-900"><?php echo e($kelasAnak->nama_kelas); ?>

                                    </div>
                                    <div class="font-mono-dm text-[.72rem] text-gray-400"><?php echo e($kelasAnak->jurusan ?? ''); ?>

                                    </div>
                                </div>
                                <div class="border-t border-indigo-50 pt-3.5 space-y-2">
                                    <div class="flex justify-between text-[.72rem]">
                                        <span class="text-gray-500">Wali Kelas</span>
                                        <span class="font-bold text-gray-900"><?php echo e($kelasAnak->waliKelas->nama ?? '-'); ?></span>
                                    </div>
                                    <div class="flex justify-between text-[.72rem]">
                                        <span class="text-gray-500">Jumlah Siswa</span>
                                        <span
                                            class="font-bold text-indigo-500 font-mono-dm"><?php echo e($kelasAnak->siswas_count ?? 0); ?>

                                            siswa</span>
                                    </div>
                                    <div class="flex justify-between text-[.72rem]">
                                        <span class="text-gray-500">Tahun Ajaran</span>
                                        <span
                                            class="font-bold text-gray-900"><?php echo e($tahun); ?>/<?php echo e($tahun + 1); ?></span>
                                    </div>
                                </div>
                            </div>
                        <?php else: ?>
                            <div class="py-8 text-center text-[.76rem] text-gray-400">Data kelas belum tersedia</div>
                        <?php endif; ?>
                    </div>

                    
                    <div
                        class="bg-white rounded-2xl border border-indigo-50 overflow-hidden shadow-[0_2px_8px_rgba(99,102,241,.06)]">
                        <div class="px-5 py-4 border-b border-indigo-50">
                            <div class="flex items-center gap-2 text-[.8rem] font-bold text-gray-900">
                                <span class="w-1.5 h-1.5 rounded-full flex-shrink-0"
                                    style="background:linear-gradient(135deg,#6366f1,#3b82f6)"></span>
                                Akses Cepat
                            </div>
                        </div>
                        <div class="p-3.5 space-y-2">
                            <?php if(isset($anakSiswa)): ?>
                                <a href="<?php echo e(route('raport-wali-kelas.cetak', $anakSiswa->id)); ?>?semester=ganjil&tahun_ajaran=<?php echo e(date('Y')); ?>"
                                    class="flex items-center justify-between px-3.5 py-2.5 bg-indigo-50/50 border border-indigo-100 rounded-xl no-underline hover:bg-indigo-100/60 transition-colors">
                                    <span class="text-[.76rem] font-bold text-gray-900">📄 Cetak Raport</span>
                                    <span class="text-[.68rem] text-indigo-500">→</span>
                                </a>
                            <?php endif; ?>
                            <a href="<?php echo e(route('jadwal-kelas.index')); ?>"
                                class="flex items-center justify-between px-3.5 py-2.5 bg-sky-50/50 border border-sky-100 rounded-xl no-underline hover:bg-sky-100/60 transition-colors">
                                <span class="text-[.76rem] font-bold text-gray-900">📅 Jadwal Kelas</span>
                                <span class="text-[.68rem] text-sky-500">→</span>
                            </a>
                        </div>
                    </div>
                <?php endif; ?>

            </div>
        </div>

        
        <div class="mt-7 relative z-[1]">
            <div class="flex items-center gap-3 mb-4.5">
                <div class="w-0.5 h-5 rounded" style="background:linear-gradient(180deg,#6366f1,#3b82f6)"></div>
                <h2 class="text-[.9rem] font-extrabold text-gray-900 tracking-tight m-0">Menu Navigasi</h2>
                <span class="font-mono-dm text-[.65rem] text-gray-400">— akses cepat semua fitur</span>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-3.5">

                
                <a href="<?php echo e(route('profil.index')); ?>"
                    class="bg-white rounded-2xl border border-indigo-50 px-5 py-5 flex items-center gap-4 no-underline transition-all duration-200 hover:-translate-y-0.5 hover:shadow-[0_16px_40px_rgba(99,102,241,.12)] hover:border-indigo-200 hover:bg-gray-50 shadow-[0_2px_8px_rgba(99,102,241,.06)] relative overflow-hidden nav-card-accent"
                    style="--card-color:#8b5cf6">
                    <div
                        class="w-14 h-14 rounded-2xl flex items-center justify-center flex-shrink-0 bg-violet-100 text-violet-500 transition-transform duration-200 group-hover:scale-105">
                        <svg width="28" height="28" viewBox="0 0 512 512" fill="currentColor">
                            <path
                                d="M68.983,382.642l171.35,98.928a32.082,32.082,0,0,0,32,0l171.352-98.929a32.093,32.093,0,0,0,16-27.713V157.071a32.092,32.092,0,0,0-16-27.713L272.334,30.429a32.086,32.086,0,0,0-32,0L68.983,129.358a32.09,32.09,0,0,0-16,27.713V354.929A32.09,32.09,0,0,0,68.983,382.642ZM272.333,67.38l155.351,89.691V334.449L272.333,246.642ZM256.282,274.327l157.155,88.828-157.1,90.7L99.179,363.125ZM84.983,157.071,240.333,67.38v179.2L84.983,334.39Z" />
                        </svg>
                    </div>
                    <div class="flex-1 min-w-0">
                        <div class="text-[.88rem] font-bold text-gray-900 mb-0.5">Profil</div>
                        <div class="text-[.7rem] text-gray-400 truncate">Info &amp; identitas akun</div>
                    </div>
                    <div
                        class="text-gray-400 flex-shrink-0 ml-auto transition-all duration-200 group-hover:text-violet-500 group-hover:translate-x-1">
                        →</div>
                </a>

                <?php if (\Illuminate\Support\Facades\Blade::check('hasanyrole', 'admin|guru|kepala_sekolah')): ?>
                    <a href="<?php echo e(route('guru.index')); ?>"
                        class="bg-white rounded-2xl border border-indigo-50 px-5 py-5 flex items-center gap-4 no-underline transition-all duration-200 hover:-translate-y-0.5 hover:shadow-[0_16px_40px_rgba(59,130,246,.12)] hover:border-blue-200 hover:bg-gray-50 shadow-[0_2px_8px_rgba(99,102,241,.06)] relative overflow-hidden nav-card-accent"
                        style="--card-color:#3b82f6">
                        <div
                            class="w-14 h-14 rounded-2xl flex items-center justify-center flex-shrink-0 bg-blue-100 text-blue-500">
                            <svg width="28" height="28" fill="none" stroke="currentColor" stroke-width="2"
                                viewBox="0 0 24 24">
                                <path d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                            </svg>
                        </div>
                        <div class="flex-1 min-w-0">
                            <div class="text-[.88rem] font-bold text-gray-900 mb-0.5">Data Guru</div>
                            <div class="text-[.7rem] text-gray-400 truncate">Kelola data tenaga pengajar</div>
                        </div>
                        <div class="text-gray-400 flex-shrink-0 ml-auto">→</div>
                    </a>
                <?php endif; ?>

                <?php if (\Illuminate\Support\Facades\Blade::check('hasanyrole', 'admin|kepala_sekolah|wali_kelas|wali_murid')): ?>
                    <a href="<?php echo e(route('siswa.index')); ?>"
                        class="bg-white rounded-2xl border border-indigo-50 px-5 py-5 flex items-center gap-4 no-underline transition-all duration-200 hover:-translate-y-0.5 hover:shadow-[0_16px_40px_rgba(99,102,241,.12)] hover:border-indigo-200 hover:bg-gray-50 shadow-[0_2px_8px_rgba(99,102,241,.06)] relative overflow-hidden nav-card-accent"
                        style="--card-color:#6366f1">
                        <div
                            class="w-14 h-14 rounded-2xl flex items-center justify-center flex-shrink-0 bg-indigo-100 text-indigo-500">
                            <svg width="28" height="28" fill="none" stroke="currentColor" stroke-width="2"
                                viewBox="0 0 24 24">
                                <path
                                    d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                        </div>
                        <div class="flex-1 min-w-0">
                            <div class="text-[.88rem] font-bold text-gray-900 mb-0.5">Data Siswa</div>
                            <div class="text-[.7rem] text-gray-400 truncate">
                                <?php if (\Illuminate\Support\Facades\Blade::check('hasrole', 'wali_murid')): ?>
                                    Lihat data anak
                                <?php else: ?>
                                    Kelola data seluruh siswa
                                <?php endif; ?>
                            </div>
                        </div>
                        <div class="text-gray-400 flex-shrink-0 ml-auto">→</div>
                    </a>
                <?php endif; ?>

                <?php if (\Illuminate\Support\Facades\Blade::check('hasanyrole', 'admin|kepala_sekolah|wali_kelas')): ?>
                    <a href="<?php echo e(route('pembelajaran.index')); ?>"
                        class="bg-white rounded-2xl border border-indigo-50 px-5 py-5 flex items-center gap-4 no-underline transition-all duration-200 hover:-translate-y-0.5 hover:shadow-[0_16px_40px_rgba(139,92,246,.12)] hover:border-violet-200 hover:bg-gray-50 shadow-[0_2px_8px_rgba(99,102,241,.06)] relative overflow-hidden nav-card-accent"
                        style="--card-color:#8b5cf6">
                        <div
                            class="w-14 h-14 rounded-2xl flex items-center justify-center flex-shrink-0 bg-violet-100 text-violet-500">
                            <svg width="28" height="28" fill="none" stroke="currentColor" stroke-width="2"
                                viewBox="0 0 24 24">
                                <path
                                    d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13" />
                            </svg>
                        </div>
                        <div class="flex-1 min-w-0">
                            <div class="text-[.88rem] font-bold text-gray-900 mb-0.5">Pembelajaran</div>
                            <div class="text-[.7rem] text-gray-400 truncate">Data mapel &amp; guru pengampu</div>
                        </div>
                        <div class="text-gray-400 flex-shrink-0 ml-auto">→</div>
                    </a>
                <?php endif; ?>

                <a href="<?php echo e(route('absensi.siswa.index')); ?>"
                    class="bg-white rounded-2xl border border-indigo-50 px-5 py-5 flex items-center gap-4 no-underline transition-all duration-200 hover:-translate-y-0.5 hover:shadow-[0_16px_40px_rgba(16,185,129,.12)] hover:border-emerald-200 hover:bg-gray-50 shadow-[0_2px_8px_rgba(99,102,241,.06)] relative overflow-hidden nav-card-accent"
                    style="--card-color:#10b981">
                    <div
                        class="w-14 h-14 rounded-2xl flex items-center justify-center flex-shrink-0 bg-emerald-100 text-emerald-500">
                        <svg width="28" height="28" fill="none" stroke="currentColor" stroke-width="2"
                            viewBox="0 0 24 24">
                            <path
                                d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                        </svg>
                    </div>
                    <div class="flex-1 min-w-0">
                        <div class="text-[.88rem] font-bold text-gray-900 mb-0.5">Absensi Siswa</div>
                        <div class="text-[.7rem] text-gray-400 truncate">Rekap kehadiran siswa</div>
                    </div>
                    <div class="text-gray-400 flex-shrink-0 ml-auto">→</div>
                </a>

                <?php if (\Illuminate\Support\Facades\Blade::check('hasanyrole', 'admin|guru|kepala_sekolah')): ?>
                    <a href="<?php echo e(route('absensi.guru.index')); ?>"
                        class="bg-white rounded-2xl border border-indigo-50 px-5 py-5 flex items-center gap-4 no-underline transition-all duration-200 hover:-translate-y-0.5 hover:shadow-[0_16px_40px_rgba(245,158,11,.12)] hover:border-amber-200 hover:bg-gray-50 shadow-[0_2px_8px_rgba(99,102,241,.06)] relative overflow-hidden nav-card-accent"
                        style="--card-color:#f59e0b">
                        <div
                            class="w-14 h-14 rounded-2xl flex items-center justify-center flex-shrink-0 bg-amber-100 text-amber-500">
                            <svg width="28" height="28" fill="none" stroke="currentColor" stroke-width="2"
                                viewBox="0 0 24 24">
                                <path
                                    d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                            </svg>
                        </div>
                        <div class="flex-1 min-w-0">
                            <div class="text-[.88rem] font-bold text-gray-900 mb-0.5">Absensi Guru</div>
                            <div class="text-[.7rem] text-gray-400 truncate">Rekap kehadiran guru</div>
                        </div>
                        <div class="text-gray-400 flex-shrink-0 ml-auto">→</div>
                    </a>
                <?php endif; ?>

                <a href="<?php echo e(route('jadwal-kelas.index')); ?>"
                    class="bg-white rounded-2xl border border-indigo-50 px-5 py-5 flex items-center gap-4 no-underline transition-all duration-200 hover:-translate-y-0.5 hover:shadow-[0_16px_40px_rgba(14,165,233,.12)] hover:border-sky-200 hover:bg-gray-50 shadow-[0_2px_8px_rgba(99,102,241,.06)] relative overflow-hidden nav-card-accent"
                    style="--card-color:#0ea5e9">
                    <div
                        class="w-14 h-14 rounded-2xl flex items-center justify-center flex-shrink-0 bg-sky-100 text-sky-500">
                        <svg width="28" height="28" fill="none" stroke="currentColor" stroke-width="2"
                            viewBox="0 0 24 24">
                            <path
                                d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                    </div>
                    <div class="flex-1 min-w-0">
                        <div class="text-[.88rem] font-bold text-gray-900 mb-0.5">Jadwal Kelas</div>
                        <div class="text-[.7rem] text-gray-400 truncate">Jadwal pelajaran per kelas</div>
                    </div>
                    <div class="text-gray-400 flex-shrink-0 ml-auto">→</div>
                </a>



                <?php if (\Illuminate\Support\Facades\Blade::check('hasanyrole', 'admin|guru|kepala_sekolah|wali_kelas')): ?>
                    <a href="<?php echo e(route('raport.guru.index')); ?>"
                        class="bg-white rounded-2xl border border-indigo-50 px-5 py-5 flex items-center gap-4 no-underline transition-all duration-200 hover:-translate-y-0.5 hover:shadow-[0_16px_40px_rgba(99,102,241,.12)] hover:border-indigo-200 hover:bg-gray-50 shadow-[0_2px_8px_rgba(99,102,241,.06)] relative overflow-hidden nav-card-accent"
                        style="--card-color:#6366f1">
                        <div
                            class="w-14 h-14 rounded-2xl flex items-center justify-center flex-shrink-0 bg-indigo-100 text-indigo-500">
                            <svg width="28" height="28" fill="none" stroke="currentColor" stroke-width="2"
                                viewBox="0 0 24 24">
                                <path
                                    d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                                <path d="M9 12h6M9 16h4" />
                            </svg>
                        </div>
                        <div class="flex-1 min-w-0">
                            <div class="text-[.88rem] font-bold text-gray-900 mb-0.5">Raport Guru</div>
                            <div class="text-[.7rem] text-gray-400 truncate">Input &amp; kelola nilai siswa</div>
                        </div>
                        <div class="text-gray-400 flex-shrink-0 ml-auto">→</div>
                    </a>
                <?php endif; ?>

                <?php if (\Illuminate\Support\Facades\Blade::check('hasanyrole', 'admin|wali_kelas|kepala_sekolah|wali_murid')): ?>
                    <a href="<?php echo e(route('raport-wali-kelas.index')); ?>"
                        class="bg-white rounded-2xl border border-indigo-50 px-5 py-5 flex items-center gap-4 no-underline transition-all duration-200 hover:-translate-y-0.5 hover:shadow-[0_16px_40px_rgba(16,185,129,.12)] hover:border-emerald-200 hover:bg-gray-50 shadow-[0_2px_8px_rgba(99,102,241,.06)] relative overflow-hidden nav-card-accent"
                        style="--card-color:#10b981">
                        <div
                            class="w-14 h-14 rounded-2xl flex items-center justify-center flex-shrink-0 bg-emerald-100 text-emerald-500">
                            <svg width="28" height="28" fill="none" stroke="currentColor" stroke-width="2"
                                viewBox="0 0 24 24">
                                <path
                                    d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                                <path d="M9 12h6M9 16h4" />
                                <circle cx="17" cy="17" r="4" />
                                <path d="M15.5 17l1 1 2-2" />
                            </svg>
                        </div>
                        <div class="flex-1 min-w-0">
                            <div class="text-[.88rem] font-bold text-gray-900 mb-0.5">
                                <?php if (\Illuminate\Support\Facades\Blade::check('hasrole', 'wali_murid')): ?>
                                    Raport Anak
                                <?php else: ?>
                                    Raport Wali Kelas
                                <?php endif; ?>
                            </div>
                            <div class="text-[.7rem] text-gray-400 truncate">
                                <?php if (\Illuminate\Support\Facades\Blade::check('hasrole', 'wali_murid')): ?>
                                    Lihat &amp; cetak raport
                                <?php else: ?>
                                    Cetak &amp; kelola raport kelas
                                <?php endif; ?>
                            </div>
                        </div>
                        <div class="text-gray-400 flex-shrink-0 ml-auto">→</div>
                    </a>
                <?php endif; ?>

                <?php if (\Illuminate\Support\Facades\Blade::check('hasanyrole', 'admin|wali_kelas')): ?>
                    <a href="<?php echo e(route('rekapitulasi.index')); ?>"
                        class="bg-white rounded-2xl border border-indigo-50 px-5 py-5 flex items-center gap-4 no-underline transition-all duration-200 hover:-translate-y-0.5 hover:shadow-[0_16px_40px_rgba(236,72,153,.12)] hover:border-pink-200 hover:bg-gray-50 shadow-[0_2px_8px_rgba(99,102,241,.06)] relative overflow-hidden nav-card-accent"
                        style="--card-color:#ec4899">
                        <div
                            class="w-14 h-14 rounded-2xl flex items-center justify-center flex-shrink-0 bg-pink-100 text-pink-500">
                            <svg width="28" height="28" fill="none" stroke="currentColor" stroke-width="2"
                                viewBox="0 0 24 24">
                                <path
                                    d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                            </svg>
                        </div>
                        <div class="flex-1 min-w-0">
                            <div class="text-[.88rem] font-bold text-gray-900 mb-0.5">Rekapitulasi</div>
                            <div class="text-[.7rem] text-gray-400 truncate">Laporan &amp; statistik data</div>
                        </div>
                        <div class="text-gray-400 flex-shrink-0 ml-auto">→</div>
                    </a>

                    <a href="<?php echo e(route('aktivitas.index')); ?>"
                        class="bg-white rounded-2xl border border-indigo-50 px-5 py-5 flex items-center gap-4 no-underline transition-all duration-200 hover:-translate-y-0.5 hover:shadow-[0_16px_40px_rgba(14,165,233,.12)] hover:border-sky-200 hover:bg-gray-50 shadow-[0_2px_8px_rgba(99,102,241,.06)] relative overflow-hidden nav-card-accent"
                        style="--card-color:#0ea5e9">
                        <div
                            class="w-14 h-14 rounded-2xl flex items-center justify-center flex-shrink-0 bg-sky-100 text-sky-500">
                            <svg width="28" height="28" fill="none" stroke="currentColor" stroke-width="2"
                                viewBox="0 0 24 24">
                                <path d="M12 8v4l3 3" />
                                <circle cx="12" cy="12" r="9" />
                            </svg>
                        </div>
                        <div class="flex-1 min-w-0">
                            <div class="text-[.88rem] font-bold text-gray-900 mb-0.5">Log Aktivitas</div>
                            <div class="text-[.7rem] text-gray-400 truncate">Riwayat aktivitas sistem</div>
                        </div>
                        <div class="text-gray-400 flex-shrink-0 ml-auto">→</div>
                    </a>
                <?php endif; ?>

            </div>
        </div>

    </div>

    <script>
        function toggleNotif(event) {
            event.stopPropagation();
            var panel = document.getElementById('notifPanel');
            if (!panel.classList.contains('hidden')) {
                panel.classList.add('hidden');
                return;
            }
            positionPanel();
            panel.classList.remove('hidden');
        }

        function positionPanel() {
            var panel = document.getElementById('notifPanel');
            var btn = document.getElementById('notifBtn');
            var rect = btn.getBoundingClientRect();
            var gap = 8,
                panelH = 440;
            var top = rect.bottom + window.scrollY + gap;
            if (window.innerHeight - rect.bottom < panelH) top = rect.top + window.scrollY - panelH - gap;
            panel.style.top = top + 'px';
            panel.style.right = (window.innerWidth - rect.right) + 'px';
        }
        document.addEventListener('click', function(e) {
            var wrapper = document.getElementById('notifWrapper');
            var panel = document.getElementById('notifPanel');
            if (!wrapper || !panel) return;
            if (!wrapper.contains(e.target)) panel.classList.add('hidden');
        });
        ['scroll', 'resize'].forEach(function(ev) {
            window.addEventListener(ev, function() {
                var panel = document.getElementById('notifPanel');
                if (panel && !panel.classList.contains('hidden')) positionPanel();
            }, {
                passive: true
            });
        });
    </script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('Layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\siakad\resources\views/dashboard.blade.php ENDPATH**/ ?>