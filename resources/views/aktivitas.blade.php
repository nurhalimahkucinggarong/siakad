@extends('Layouts.app')

@section('title', 'Log Aktivitas')

@section('content')
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');

        .akt-wrap {
            font-family: 'Plus Jakarta Sans', sans-serif;
            min-height: 100vh;
            background: #f0f4ff;
            padding: 28px 24px 48px;
        }

        /* ── Header ── */
        .akt-header {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 28px;
        }

        .akt-header-left p {
            font-size: .7rem;
            font-weight: 700;
            letter-spacing: .12em;
            text-transform: uppercase;
            color: #6366f1;
            margin-bottom: 4px;
        }

        .akt-header-left h1 {
            font-size: 1.9rem;
            font-weight: 800;
            color: #1e1b4b;
            line-height: 1.15;
        }

        .underline-bar {
            width: 44px;
            height: 3.5px;
            background: linear-gradient(90deg, #6366f1, #3b82f6);
            border-radius: 4px;
            margin-top: 7px;
        }

        .back-btn {
            display: flex;
            align-items: center;
            gap: 8px;
            background: white;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            padding: 9px 16px;
            font-size: .76rem;
            font-weight: 700;
            color: #374151;
            text-decoration: none;
            transition: all .15s;
            box-shadow: 0 1px 4px rgba(0, 0, 0, .04);
        }

        .back-btn:hover {
            border-color: #6366f1;
            color: #6366f1;
            background: #f5f3ff;
        }

        /* ── Main Layout ── */
        .akt-grid {
            display: grid;
            grid-template-columns: 1fr 300px;
            gap: 20px;
            align-items: start;
        }

        @media(max-width: 1024px) {
            .akt-grid {
                grid-template-columns: 1fr;
            }
        }

        /* ── Summary Cards ── */
        .summary-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(130px, 1fr));
            gap: 12px;
            margin-bottom: 20px;
        }

        .summary-card {
            background: white;
            border-radius: 14px;
            padding: 14px 16px;
            border: 1px solid #e5e7eb;
            box-shadow: 0 2px 8px rgba(0, 0, 0, .04);
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .summary-icon {
            width: 38px;
            height: 38px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .summary-val {
            font-size: 1.5rem;
            font-weight: 800;
            color: #111827;
            line-height: 1;
        }

        .summary-lbl {
            font-size: .63rem;
            font-weight: 600;
            color: #9ca3af;
            margin-top: 2px;
            text-transform: uppercase;
            letter-spacing: .06em;
        }

        /* ── Filter Bar ── */
        .filter-bar {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
            margin-bottom: 16px;
        }

        .filter-btn {
            background: white;
            border: 1px solid #e5e7eb;
            border-radius: 20px;
            padding: 5px 14px;
            font-size: .72rem;
            font-weight: 600;
            color: #6b7280;
            cursor: pointer;
            transition: all .15s;
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        .filter-btn:hover,
        .filter-btn.active {
            background: #6366f1;
            border-color: #6366f1;
            color: white;
        }

        /* ── Timeline Panel ── */
        .timeline-panel {
            background: white;
            border-radius: 18px;
            border: 1px solid #e5e7eb;
            box-shadow: 0 2px 10px rgba(0, 0, 0, .05);
            overflow: hidden;
        }

        .timeline-head {
            padding: 16px 22px 13px;
            border-bottom: 1px solid #f3f4f6;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .timeline-title {
            font-size: .88rem;
            font-weight: 800;
            color: #1e1b4b;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .timeline-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: linear-gradient(135deg, #6366f1, #3b82f6);
        }

        .timeline-count {
            font-size: .72rem;
            font-weight: 700;
            color: #6366f1;
            background: #eef2ff;
            padding: 3px 10px;
            border-radius: 20px;
        }

        .timeline-body {
            padding: 4px 0;
        }

        /* ── Timeline Item sebagai link ── */
        a.tl-item {
            display: flex;
            align-items: flex-start;
            gap: 14px;
            padding: 13px 22px;
            border-bottom: 1px solid #f9fafb;
            transition: background .1s;
            text-decoration: none;
            cursor: pointer;
        }

        a.tl-item:last-child {
            border-bottom: none;
        }

        a.tl-item:hover {
            background: #f5f3ff;
        }

        .tl-icon {
            width: 40px;
            height: 40px;
            border-radius: 11px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            margin-top: 1px;
        }

        .tl-content {
            flex: 1;
            min-width: 0;
        }

        .tl-title {
            font-size: .81rem;
            font-weight: 700;
            color: #111827;
            margin-bottom: 2px;
        }

        .tl-desc {
            font-size: .71rem;
            color: #6b7280;
            margin-bottom: 4px;
        }

        .tl-footer {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .tl-time {
            font-size: .64rem;
            color: #9ca3af;
            display: flex;
            align-items: center;
            gap: 4px;
        }

        .tl-menu-badge {
            font-size: .62rem;
            font-weight: 600;
            color: #6366f1;
            background: #eef2ff;
            padding: 1px 7px;
            border-radius: 10px;
        }

        .tl-arrow {
            margin-left: auto;
            color: #d1d5db;
            transition: color .15s, transform .15s;
            flex-shrink: 0;
        }

        a.tl-item:hover .tl-arrow {
            color: #6366f1;
            transform: translateX(3px);
        }

        .empty-log {
            text-align: center;
            padding: 48px 16px;
            color: #9ca3af;
            font-size: .82rem;
        }

        /* ── Notifikasi Panel (kanan) ── */
        .notif-panel {
            background: white;
            border-radius: 18px;
            border: 1px solid #e5e7eb;
            box-shadow: 0 2px 10px rgba(0, 0, 0, .05);
            overflow: hidden;
            position: sticky;
            top: 20px;
        }

        .notif-panel-head {
            padding: 15px 18px 12px;
            border-bottom: 1px solid #f3f4f6;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .notif-panel-title {
            font-size: .85rem;
            font-weight: 800;
            color: #1e1b4b;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .notif-panel-badge {
            font-size: .65rem;
            font-weight: 700;
            background: #ef4444;
            color: white;
            padding: 2px 8px;
            border-radius: 20px;
        }

        a.notif-row {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            padding: 11px 18px;
            border-bottom: 1px solid #f9fafb;
            text-decoration: none;
            transition: background .1s;
        }

        a.notif-row:last-child {
            border-bottom: none;
        }

        a.notif-row:hover {
            background: #f5f3ff;
        }

        .notif-row-icon {
            width: 34px;
            height: 34px;
            border-radius: 9px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .notif-row-title {
            font-size: .76rem;
            font-weight: 700;
            color: #111827;
            margin-bottom: 2px;
            line-height: 1.3;
        }

        .notif-row-desc {
            font-size: .67rem;
            color: #6b7280;
        }

        .notif-row-menu {
            font-size: .61rem;
            font-weight: 600;
            color: #6366f1;
            background: #eef2ff;
            padding: 1px 6px;
            border-radius: 8px;
            margin-top: 3px;
            display: inline-block;
        }

        .notif-empty {
            text-align: center;
            padding: 24px 16px;
            font-size: .76rem;
            color: #9ca3af;
        }
    </style>

    {{-- Feather Icons SVG Sprite --}}
    <svg xmlns="http://www.w3.org/2000/svg" style="display:none">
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
        <symbol id="fi-grid" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
            stroke-linecap="round" stroke-linejoin="round">
            <rect x="3" y="3" width="7" height="7" />
            <rect x="14" y="3" width="7" height="7" />
            <rect x="14" y="14" width="7" height="7" />
            <rect x="3" y="14" width="7" height="7" />
        </symbol>
        <symbol id="fi-clipboard" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
            stroke-linecap="round" stroke-linejoin="round">
            <path d="M16 4h2a2 2 0 012 2v14a2 2 0 01-2 2H6a2 2 0 01-2-2V6a2 2 0 012-2h2" />
            <rect x="8" y="2" width="8" height="4" rx="1" />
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
        <symbol id="fi-arrow-right" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
            stroke-linecap="round" stroke-linejoin="round">
            <line x1="5" y1="12" x2="19" y2="12" />
            <polyline points="12 5 19 12 12 19" />
        </symbol>
        <symbol id="fi-clock" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
            stroke-linecap="round" stroke-linejoin="round">
            <circle cx="12" cy="12" r="10" />
            <polyline points="12 6 12 12 16 14" />
        </symbol>
        <symbol id="fi-chevron-left" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
            stroke-linecap="round" stroke-linejoin="round">
            <polyline points="15 18 9 12 15 6" />
        </symbol>
    </svg>

    <div class="akt-wrap">

        {{-- Header --}}
        <div class="akt-header">
            <div class="akt-header-left">
                <p>Sistem Informasi Akademik</p>
                <h1>Log Aktivitas</h1>
                <div class="underline-bar"></div>
            </div>
            <a href="{{ route('dashboard.index') }}" class="back-btn">
                <svg width="14" height="14">
                    <use href="#fi-chevron-left" />
                </svg>
                Kembali ke Dashboard
            </a>
        </div>

        {{-- Summary Cards --}}
        <div class="summary-grid">
            <div class="summary-card">
                <div class="summary-icon" style="background:#eef2ff;color:#6366f1">
                    <svg width="18" height="18">
                        <use href="#fi-users" />
                    </svg>
                </div>
                <div>
                    <div class="summary-val">{{ $summary['siswa'] }}</div>
                    <div class="summary-lbl">Siswa</div>
                </div>
            </div>
            <div class="summary-card">
                <div class="summary-icon" style="background:#fffbeb;color:#f59e0b">
                    <svg width="18" height="18">
                        <use href="#fi-calendar" />
                    </svg>
                </div>
                <div>
                    <div class="summary-val">{{ $summary['jadwal'] }}</div>
                    <div class="summary-lbl">Jadwal</div>
                </div>
            </div>
            <div class="summary-card">
                <div class="summary-icon" style="background:#ecfdf5;color:#10b981">
                    <svg width="18" height="18">
                        <use href="#fi-clipboard" />
                    </svg>
                </div>
                <div>
                    <div class="summary-val">{{ $summary['absensi'] }}</div>
                    <div class="summary-lbl">Absensi</div>
                </div>
            </div>
            <div class="summary-card">
                <div class="summary-icon" style="background:#fdf2f8;color:#ec4899">
                    <svg width="18" height="18">
                        <use href="#fi-book" />
                    </svg>
                </div>
                <div>
                    <div class="summary-val">{{ $summary['raport'] }}</div>
                    <div class="summary-lbl">Raport</div>
                </div>
            </div>
            <div class="summary-card">
                <div class="summary-icon" style="background:#e0e7ff;color:#4338ca">
                    <svg width="18" height="18">
                        <use href="#fi-bell" />
                    </svg>
                </div>
                <div>
                    <div class="summary-val">{{ $summary['total'] }}</div>
                    <div class="summary-lbl">Total Log</div>
                </div>
            </div>
        </div>

        {{-- Main Grid --}}
        <div class="akt-grid">

            {{-- KIRI: Timeline --}}
            <div>
                {{-- Filter Bar --}}
                <div class="filter-bar">
                    <button class="filter-btn active" onclick="filterLogs('semua', this)">Semua</button>
                    @foreach ($menuList as $menu)
                        <button class="filter-btn"
                            onclick="filterLogs('{{ Str::slug($menu) }}', this)">{{ $menu }}</button>
                    @endforeach
                </div>

                <div class="timeline-panel">
                    <div class="timeline-head">
                        <div class="timeline-title">
                            <div class="timeline-dot"></div>
                            Semua Aktivitas
                        </div>
                        <span class="timeline-count" id="logCount">{{ $logs->count() }} entri</span>
                    </div>
                    <div class="timeline-body" id="timelineBody">
                        @forelse($logs as $log)
                            <a href="{{ $log['route'] }}" class="tl-item" data-menu="{{ Str::slug($log['menu']) }}">
                                <div class="tl-icon" style="background:{{ $log['bg'] }};color:{{ $log['color'] }}">
                                    <svg width="16" height="16">
                                        <use href="#fi-{{ $log['icon'] }}" />
                                    </svg>
                                </div>
                                <div class="tl-content">
                                    <div class="tl-title">{{ $log['title'] }}</div>
                                    <div class="tl-desc">{{ $log['desc'] }}</div>
                                    <div class="tl-footer">
                                        <div class="tl-time">
                                            <svg width="10" height="10">
                                                <use href="#fi-clock" />
                                            </svg>
                                            {{ $log['time'] }}
                                        </div>
                                        <span class="tl-menu-badge">{{ $log['menu'] }}</span>
                                    </div>
                                </div>
                                <div class="tl-arrow">
                                    <svg width="14" height="14">
                                        <use href="#fi-arrow-right" />
                                    </svg>
                                </div>
                            </a>
                        @empty
                            <div class="empty-log">
                                <svg width="40" height="40"
                                    style="margin:0 auto 10px;display:block;color:#c7d2fe">
                                    <use href="#fi-bell" />
                                </svg>
                                Belum ada aktivitas yang tercatat.
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>

            {{-- KANAN: Notifikasi Panel --}}
            <div>
                <div class="notif-panel">
                    <div class="notif-panel-head">
                        <div class="notif-panel-title">
                            <svg width="15" height="15" style="color:#6366f1">
                                <use href="#fi-bell" />
                            </svg>
                            Notifikasi Aktif
                        </div>
                        @if (isset($notifikasi) && $notifikasi->count() > 0)
                            <span class="notif-panel-badge">{{ $notifikasi->count() }}</span>
                        @endif
                    </div>

                    @if (isset($notifikasi) && $notifikasi->count() > 0)
                        @foreach ($notifikasi as $n)
                            <a href="{{ $n['route'] }}" class="notif-row">
                                <div class="notif-row-icon"
                                    style="background:{{ $n['bg'] }};color:{{ $n['color'] }}">
                                    <svg width="14" height="14">
                                        <use href="#fi-{{ $n['icon'] }}" />
                                    </svg>
                                </div>
                                <div style="flex:1;min-width:0">
                                    <div class="notif-row-title">{{ $n['title'] }}</div>
                                    <div class="notif-row-desc">{{ $n['desc'] }}</div>
                                    <span class="notif-row-menu">{{ $n['menu'] }}</span>
                                </div>
                            </a>
                        @endforeach
                    @else
                        <div class="notif-empty">
                            <svg width="28" height="28" style="margin:0 auto 8px;display:block;color:#c7d2fe">
                                <use href="#fi-bell" />
                            </svg>
                            Tidak ada notifikasi aktif
                        </div>
                    @endif
                </div>
            </div>

        </div>{{-- /akt-grid --}}

    </div>{{-- /akt-wrap --}}

    <script>
        function filterLogs(menu, btn) {
            // Update tombol aktif
            document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
            btn.classList.add('active');

            // Filter item
            const items = document.querySelectorAll('.tl-item');
            let visible = 0;
            items.forEach(item => {
                if (menu === 'semua' || item.dataset.menu === menu) {
                    item.style.display = 'flex';
                    visible++;
                } else {
                    item.style.display = 'none';
                }
            });

            // Update count
            document.getElementById('logCount').textContent = visible + ' entri';
        }
    </script>

@endsection
