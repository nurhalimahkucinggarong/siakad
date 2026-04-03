@extends('Layouts.app')

@section('title', 'Dashboard')

@section('content')
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');

        .dash-wrap {
            font-family: 'Plus Jakarta Sans', sans-serif;
            min-height: 100vh;
            background: #f0f4ff;
            padding: 28px 24px 48px;
        }

        /* ── Header ── */
        .dash-header {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 24px;
        }

        .dash-header-left p {
            font-size: .7rem;
            font-weight: 700;
            letter-spacing: .12em;
            text-transform: uppercase;
            color: #6366f1;
            margin-bottom: 4px;
        }

        .dash-header-left h1 {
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

        .dash-date {
            background: white;
            border: 1px solid #e0e7ff;
            border-radius: 12px;
            padding: 9px 17px;
            font-size: .78rem;
            font-weight: 600;
            color: #4338ca;
            display: flex;
            align-items: center;
            gap: 8px;
            box-shadow: 0 1px 4px rgba(99, 102, 241, .08);
        }

        .notif-btn {
            width: 38px;
            height: 38px;
            border-radius: 10px;
            background: white;
            border: 1px solid #e5e7eb;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            position: relative;
            box-shadow: 0 1px 4px rgba(0, 0, 0, .05);
        }

        .notif-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: #ef4444;
            position: absolute;
            top: 7px;
            right: 7px;
            border: 2px solid white;
        }

        /* ── Welcome Banner ── */
        .welcome-banner {
            background: white;
            border: 1px solid #e0e7ff;
            border-radius: 20px;
            padding: 30px 34px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            overflow: hidden;
            position: relative;
            box-shadow: 0 2px 10px rgba(99, 102, 241, .08);
            margin-bottom: 24px;
        }

        .welcome-banner::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #6366f1, #3b82f6, #818cf8);
            border-radius: 20px 20px 0 0;
        }

        .wb-eyebrow {
            font-size: .68rem;
            font-weight: 700;
            letter-spacing: .12em;
            text-transform: uppercase;
            color: #6366f1;
            margin-bottom: 7px;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .wb-eyebrow::before {
            content: '';
            display: inline-block;
            width: 18px;
            height: 2px;
            background: linear-gradient(90deg, #6366f1, #3b82f6);
            border-radius: 2px;
        }

        .wb-title {
            font-size: 1.55rem;
            font-weight: 800;
            color: #1e1b4b;
            line-height: 1.2;
            margin-bottom: 5px;
        }

        .wb-title span {
            background: linear-gradient(90deg, #6366f1, #3b82f6);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .wb-school {
            font-size: .9rem;
            font-weight: 700;
            color: #4338ca;
            margin-bottom: 7px;
        }

        .wb-desc {
            font-size: .8rem;
            color: #6b7280;
            margin-bottom: 18px;
            max-width: 380px;
            line-height: 1.5;
        }

        .wb-badges {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
        }

        .wb-badge {
            background: #eef2ff;
            border: 1px solid #c7d2fe;
            border-radius: 20px;
            padding: 5px 14px;
            font-size: .7rem;
            font-weight: 600;
            color: #4338ca;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .wb-badge-dot {
            width: 6px;
            height: 6px;
            border-radius: 50%;
            display: inline-block;
        }

        /* ── Stat Cards ── */
        .stat-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 16px;
            margin-bottom: 22px;
        }

        .stat-card {
            background: white;
            border-radius: 16px;
            padding: 20px 20px 16px;
            border: 1px solid #e5e7eb;
            box-shadow: 0 2px 8px rgba(0, 0, 0, .04);
            position: relative;
            overflow: hidden;
            transition: transform .2s, box-shadow .2s;
        }

        .stat-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 24px rgba(0, 0, 0, .09);
        }

        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3.5px;
        }

        .stat-card.indigo::before {
            background: linear-gradient(90deg, #6366f1, #818cf8);
        }

        .stat-card.blue::before {
            background: linear-gradient(90deg, #3b82f6, #60a5fa);
        }

        .stat-card.emerald::before {
            background: linear-gradient(90deg, #10b981, #34d399);
        }

        .stat-card.amber::before {
            background: linear-gradient(90deg, #f59e0b, #fbbf24);
        }

        .stat-card.sky::before {
            background: linear-gradient(90deg, #0ea5e9, #38bdf8);
        }

        .stat-card.violet::before {
            background: linear-gradient(90deg, #7c3aed, #a78bfa);
        }

        .stat-icon {
            width: 42px;
            height: 42px;
            border-radius: 11px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 12px;
        }

        .stat-card.indigo .stat-icon {
            background: #eef2ff;
            color: #6366f1;
        }

        .stat-card.blue .stat-icon {
            background: #eff6ff;
            color: #3b82f6;
        }

        .stat-card.emerald.stat-icon {
            background: #ecfdf5;
            color: #10b981;
        }

        .stat-card.amber .stat-icon {
            background: #fffbeb;
            color: #f59e0b;
        }

        .stat-card.sky .stat-icon {
            background: #e0f2fe;
            color: #0ea5e9;
        }

        .stat-card.violet .stat-icon {
            background: #ede9fe;
            color: #7c3aed;
        }

        .stat-card.emerald .stat-icon {
            background: #ecfdf5;
            color: #10b981;
        }

        .stat-card.amber .stat-icon {
            background: #fffbeb;
            color: #f59e0b;
        }

        .stat-card.sky .stat-icon {
            background: #e0f2fe;
            color: #0ea5e9;
        }

        .stat-card.violet .stat-icon {
            background: #ede9fe;
            color: #7c3aed;
        }

        .stat-label {
            font-size: .67rem;
            font-weight: 700;
            letter-spacing: .07em;
            text-transform: uppercase;
            color: #9ca3af;
            margin-bottom: 3px;
        }

        .stat-value {
            font-size: 2rem;
            font-weight: 800;
            color: #111827;
            line-height: 1;
        }

        .stat-sub {
            font-size: .72rem;
            color: #6b7280;
            margin-top: 5px;
        }

        .prog-bar {
            background: #f3f4f6;
            border-radius: 4px;
            height: 4px;
            overflow: hidden;
            margin-top: 8px;
        }

        .prog-fill {
            height: 100%;
            border-radius: 4px;
        }

        /* ── Quick Actions ── */
        .quick-actions {
            display: flex;
            gap: 10px;
            margin-bottom: 22px;
            flex-wrap: wrap;
        }

        .qa-btn {
            background: white;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            padding: 9px 16px;
            font-size: .76rem;
            font-weight: 700;
            color: #374151;
            display: flex;
            align-items: center;
            gap: 7px;
            cursor: pointer;
            transition: all .15s;
            box-shadow: 0 1px 4px rgba(0, 0, 0, .04);
            font-family: 'Plus Jakarta Sans', sans-serif;
            text-decoration: none;
        }

        .qa-btn:hover {
            border-color: #6366f1;
            color: #6366f1;
            background: #f5f3ff;
        }

        .qa-dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
        }

        /* ── Main Grid ── */
        .main-grid {
            display: grid;
            grid-template-columns: 1fr 310px;
            gap: 20px;
        }

        @media(max-width:1024px) {
            .main-grid {
                grid-template-columns: 1fr;
            }
        }

        /* ── Panel ── */
        .panel {
            background: white;
            border-radius: 16px;
            border: 1px solid #e5e7eb;
            box-shadow: 0 2px 8px rgba(0, 0, 0, .04);
            overflow: hidden;
        }

        .panel-head {
            padding: 16px 20px 13px;
            border-bottom: 1px solid #f3f4f6;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .panel-title {
            font-size: .85rem;
            font-weight: 700;
            color: #1e1b4b;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .panel-title-dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: linear-gradient(135deg, #6366f1, #3b82f6);
        }

        .panel-link {
            font-size: .72rem;
            font-weight: 600;
            color: #6366f1;
            text-decoration: none;
            padding: 4px 10px;
            border-radius: 8px;
            background: #eef2ff;
            transition: background .15s;
        }

        .panel-link:hover {
            background: #e0e7ff;
        }

        /* ── Table ── */
        .siswa-table {
            width: 100%;
            border-collapse: collapse;
        }

        .siswa-table th {
            font-size: .65rem;
            font-weight: 700;
            letter-spacing: .06em;
            text-transform: uppercase;
            color: #9ca3af;
            padding: 9px 16px;
            text-align: left;
            background: #f9fafb;
            border-bottom: 1px solid #f3f4f6;
        }

        .siswa-table td {
            padding: 11px 16px;
            font-size: .8rem;
            color: #374151;
            border-bottom: 1px solid #f9fafb;
            vertical-align: middle;
        }

        .siswa-table tr:last-child td {
            border-bottom: none;
        }

        .siswa-table tbody tr:hover td {
            background: #f9fafb;
        }

        .avatar {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: .74rem;
            font-weight: 700;
            color: white;
            flex-shrink: 0;
        }

        .avatar-l {
            background: linear-gradient(135deg, #6366f1, #8b5cf6);
        }

        .avatar-p {
            background: linear-gradient(135deg, #ec4899, #f43f5e);
        }

        .badge {
            display: inline-block;
            padding: 2px 9px;
            border-radius: 20px;
            font-size: .67rem;
            font-weight: 600;
        }

        .badge-l {
            background: #eef2ff;
            color: #6366f1;
        }

        .badge-p {
            background: #fdf2f8;
            color: #db2777;
        }

        /* ── Chart ── */
        .chart-wrap {
            padding: 18px 20px;
        }

        .chart-bars {
            display: flex;
            align-items: flex-end;
            gap: 6px;
            height: 120px;
            margin-top: 10px;
        }

        .bar-group {
            flex: 1;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 3px;
        }

        .bar {
            width: 100%;
            border-radius: 5px 5px 0 0;
            transition: opacity .2s;
            min-height: 4px;
        }

        .bar:hover {
            opacity: .75;
        }

        .bar-label {
            font-size: .62rem;
            font-weight: 600;
            color: #9ca3af;
            text-align: center;
            margin-top: 3px;
        }

        .bar-value {
            font-size: .62rem;
            font-weight: 700;
            color: #6366f1;
        }

        /* ── Kelas List ── */
        .kelas-list {
            padding: 4px 0;
        }

        .kelas-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 11px 20px;
            border-bottom: 1px solid #f9fafb;
            transition: background .15s;
        }

        .kelas-item:last-child {
            border-bottom: none;
        }

        .kelas-item:hover {
            background: #f9fafb;
        }

        .kelas-name {
            font-size: .82rem;
            font-weight: 700;
            color: #1e1b4b;
        }

        .kelas-jurusan {
            font-size: .68rem;
            color: #9ca3af;
            margin-top: 1px;
        }

        .kelas-count {
            font-size: .74rem;
            font-weight: 700;
            color: #6366f1;
            background: #eef2ff;
            padding: 3px 10px;
            border-radius: 20px;
        }

        /* ── Jadwal Hari Ini ── */
        .jadwal-today-wrap {
            padding: 4px 0;
        }

        .jadwal-today-kelas {
            margin: 0 12px 10px;
            border: 1px solid #e0e7ff;
            border-radius: 12px;
            overflow: hidden;
        }

        .jt-kelas-head {
            background: linear-gradient(135deg, #eef2ff, #e0e7ff);
            padding: 8px 14px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .jt-kelas-name {
            font-size: .78rem;
            font-weight: 800;
            color: #3730a3;
        }

        .jt-kelas-ct {
            font-size: .68rem;
            font-weight: 700;
            color: #6366f1;
            background: rgba(99, 102, 241, .12);
            padding: 2px 8px;
            border-radius: 10px;
        }

        .jt-slot {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 7px 14px;
            border-top: 1px solid #f1f5f9;
            font-size: .76rem;
            transition: background .1s;
        }

        .jt-slot:hover {
            background: #f9fafb;
        }

        .jt-jp {
            font-size: .68rem;
            font-weight: 700;
            color: #6366f1;
            width: 28px;
            flex-shrink: 0;
        }

        .jt-jam {
            font-size: .65rem;
            color: #9ca3af;
            width: 80px;
            flex-shrink: 0;
        }

        .jt-mapel {
            font-weight: 700;
            color: #1e1b4b;
            flex: 1;
            font-size: .76rem;
        }

        .jt-guru {
            font-size: .68rem;
            color: #6b7280;
        }

        /* ── Section head ── */
        .menu-section {
            margin-top: 26px;
        }

        .section-head {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 15px;
        }

        .section-bar {
            width: 4px;
            height: 20px;
            background: linear-gradient(180deg, #6366f1, #3b82f6);
            border-radius: 4px;
        }

        .section-title {
            font-size: .9rem;
            font-weight: 800;
            color: #1e1b4b;
            margin: 0;
        }

        .section-sub {
            font-size: .68rem;
            color: #9ca3af;
            font-weight: 500;
        }

        /* ── Menu Nav ── */
        .menu-nav-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
            gap: 16px;
        }

        .menu-nav-card {
            background: white;
            border-radius: 18px;
            border: 1px solid #e5e7eb;
            box-shadow: 0 2px 8px rgba(0, 0, 0, .04);
            padding: 22px 24px;
            display: flex;
            align-items: center;
            gap: 18px;
            text-decoration: none;
            transition: transform .2s, box-shadow .2s, border-color .2s;
            position: relative;
            overflow: hidden;
        }

        .menu-nav-card::after {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            bottom: 0;
            width: 4px;
            background: var(--card-color);
            border-radius: 18px 0 0 18px;
            opacity: 0;
            transition: opacity .2s;
        }

        .menu-nav-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 30px rgba(0, 0, 0, .11);
            border-color: var(--card-color);
        }

        .menu-nav-card:hover::after {
            opacity: 1;
        }

        .menu-nav-icon {
            width: 62px;
            height: 62px;
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .menu-nav-title {
            font-size: .95rem;
            font-weight: 700;
            color: #111827;
            margin-bottom: 4px;
        }

        .menu-nav-desc {
            font-size: .78rem;
            color: #9ca3af;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .menu-nav-arrow {
            font-size: 1.1rem;
            color: #d1d5db;
            transition: color .2s, transform .2s;
            flex-shrink: 0;
        }

        .menu-nav-card:hover .menu-nav-arrow {
            color: var(--card-color);
            transform: translateX(4px);
        }

        .empty-state {
            text-align: center;
            padding: 30px 16px;
            color: #9ca3af;
            font-size: .8rem;
        }

        /* ── Notifikasi Dropdown ── */
        .notif-wrapper {
            position: relative;
        }

        .notif-dropdown {
            display: none;
            position: absolute;
            top: calc(100% + 10px);
            right: 0;
            width: 340px;
            background: white;
            border: 1px solid #e0e7ff;
            border-radius: 16px;
            box-shadow: 0 12px 40px rgba(99, 102, 241, .15);
            z-index: 999;
            overflow: hidden;
            animation: notifFadeIn .18s ease;
        }

        @keyframes notifFadeIn {
            from {
                opacity: 0;
                transform: translateY(-6px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .notif-dropdown.open {
            display: block;
        }

        .notif-dd-head {
            padding: 14px 16px 10px;
            border-bottom: 1px solid #f3f4f6;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .notif-dd-title {
            font-size: .82rem;
            font-weight: 800;
            color: #1e1b4b;
        }

        .notif-dd-badge {
            background: #6366f1;
            color: white;
            font-size: .65rem;
            font-weight: 700;
            padding: 2px 8px;
            border-radius: 20px;
        }

        .notif-dd-body {
            max-height: 360px;
            overflow-y: auto;
        }

        /* ── Notif item sebagai link ── */
        a.notif-item {
            display: flex;
            align-items: flex-start;
            gap: 11px;
            padding: 12px 16px;
            border-bottom: 1px solid #f9fafb;
            transition: background .1s;
            text-decoration: none;
            cursor: pointer;
        }

        a.notif-item:last-child {
            border-bottom: none;
        }

        a.notif-item:hover {
            background: #f5f3ff;
        }

        .notif-item-icon {
            width: 36px;
            height: 36px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .notif-item-title {
            font-size: .78rem;
            font-weight: 700;
            color: #111827;
            margin-bottom: 2px;
        }

        .notif-item-desc {
            font-size: .68rem;
            color: #6b7280;
        }

        .notif-item-time {
            font-size: .63rem;
            color: #9ca3af;
            margin-top: 3px;
            display: flex;
            align-items: center;
            gap: 4px;
        }

        .notif-item-menu {
            font-size: .62rem;
            font-weight: 600;
            color: #6366f1;
            background: #eef2ff;
            padding: 1px 7px;
            border-radius: 10px;
            margin-left: auto;
            white-space: nowrap;
            align-self: flex-start;
            margin-top: 2px;
        }

        .notif-dd-empty {
            text-align: center;
            padding: 28px 16px;
            font-size: .78rem;
            color: #9ca3af;
        }

        .notif-dd-footer {
            padding: 10px 16px;
            border-top: 1px solid #f3f4f6;
            text-align: center;
        }

        .notif-dd-footer a {
            font-size: .73rem;
            font-weight: 700;
            color: #6366f1;
            text-decoration: none;
        }
    </style>

    {{-- ── Feather Icons SVG Sprite (inline, ringan) ── --}}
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
    </svg>

    <div class="dash-wrap">

        {{-- Header --}}
        <div class="dash-header">
            <div class="dash-header-left">
                <p>Sistem Informasi Akademik</p>
                <h1>Dashboard</h1>
                <div class="underline-bar"></div>
            </div>
            <div style="display:flex;align-items:center;gap:10px;">

                {{-- ── Tombol Notifikasi + Dropdown ── --}}
                <div class="notif-wrapper">
                    <div class="notif-btn" id="notifBtn" onclick="toggleNotif()">
                        <svg width="16" height="16">
                            <use href="#fi-bell" />
                        </svg>
                        @if (isset($notifikasi) && $notifikasi->count() > 0)
                            <div class="notif-dot"></div>
                        @endif
                    </div>

                    <div class="notif-dropdown" id="notifDropdown">
                        <div class="notif-dd-head">
                            <span class="notif-dd-title">Notifikasi</span>
                            @if (isset($notifikasi) && $notifikasi->count() > 0)
                                <span class="notif-dd-badge">{{ $notifikasi->count() }} item</span>
                            @endif
                        </div>
                        <div class="notif-dd-body">
                            @if (isset($notifikasi) && $notifikasi->count() > 0)
                                @foreach ($notifikasi as $n)
                                    {{-- ✅ Tiap notif sekarang <a> yang bisa diklik --}}
                                    <a href="{{ $n['route'] }}" class="notif-item">
                                        <div class="notif-item-icon"
                                            style="background:{{ $n['bg'] }};color:{{ $n['color'] }}">
                                            <svg width="16" height="16">
                                                <use href="#fi-{{ $n['icon'] }}" />
                                            </svg>
                                        </div>
                                        <div style="flex:1;min-width:0">
                                            <div class="notif-item-title">{{ $n['title'] }}</div>
                                            <div class="notif-item-desc">{{ $n['desc'] }}</div>
                                            <div class="notif-item-time">
                                                <svg width="10" height="10">
                                                    <use href="#fi-bell" />
                                                </svg>
                                                {{ $n['time'] }}
                                            </div>
                                        </div>
                                        <span class="notif-item-menu">{{ $n['menu'] }}</span>
                                    </a>
                                @endforeach
                            @else
                                <div class="notif-dd-empty">
                                    <svg width="32" height="32"
                                        style="margin:0 auto 8px;display:block;color:#c7d2fe">
                                        <use href="#fi-bell" />
                                    </svg>
                                    Semua beres, tidak ada notifikasi
                                </div>
                            @endif
                        </div>
                        <div class="notif-dd-footer">
                            <a href="{{ route('aktivitas.index') }}">Lihat semua aktivitas →</a>
                        </div>
                    </div>
                </div>
                {{-- ── End Notifikasi ── --}}

                <div class="dash-date">
                    <svg width="14" height="14">
                        <use href="#fi-calendar" />
                    </svg>
                    {{ \Carbon\Carbon::now()->isoFormat('dddd, D MMMM Y') }}
                </div>
            </div>
        </div>

        {{-- Welcome Banner --}}
        <div class="welcome-banner">
            <div style="flex:1;z-index:1;">
                <div class="wb-eyebrow">Sistem Informasi Akademik</div>
                <div class="wb-title">Selamat <span>Datang</span></div>
                <div class="wb-school">SMKS AL-Muhajirin</div>
                <div class="wb-desc">Pantau dan kelola seluruh data akademik sekolah dengan mudah</div>
                <div class="wb-badges">
                    <div class="wb-badge"><span class="wb-badge-dot" style="background:#6366f1"></span>Tahun Ajaran
                        {{ $tahun }}/{{ $tahun + 1 }}</div>
                    <div class="wb-badge"><span class="wb-badge-dot" style="background:#3b82f6"></span>Semester
                        {{ ucfirst($semester) }}</div>
                    <div class="wb-badge"><span class="wb-badge-dot"
                            style="background:#10b981"></span>{{ $today }}</div>
                </div>
            </div>
            <div style="flex-shrink:0;margin-left:28px;z-index:1;">
                <svg width="155" height="138" viewBox="0 0 170 150" fill="none">
                    <circle cx="85" cy="75" r="62" stroke="#e0e7ff" stroke-width="1.5"
                        stroke-dasharray="4 4" />
                    <circle cx="85" cy="75" r="48" fill="#eef2ff" opacity=".5" />
                    <ellipse cx="85" cy="62" rx="38" ry="9" fill="#6366f1"
                        opacity=".15" />
                    <ellipse cx="85" cy="60" rx="38" ry="9" fill="#4338ca" />
                    <rect x="62" y="37" width="46" height="28" rx="5" fill="#6366f1" />
                    <rect x="66" y="41" width="20" height="3" rx="1.5" fill="white" opacity=".25" />
                    <rect x="52" y="90" width="66" height="11" rx="3" fill="#818cf8" />
                    <rect x="48" y="102" width="74" height="11" rx="3" fill="#6366f1" />
                    <rect x="44" y="114" width="82" height="11" rx="3" fill="#4338ca" />
                </svg>
            </div>
        </div>

        {{-- Stat Cards --}}
        <div class="stat-grid">
            <div class="stat-card indigo">
                <div class="stat-icon">
                    <svg width="20" height="20">
                        <use href="#fi-users" />
                    </svg>
                </div>
                <div class="stat-label">Total Siswa</div>
                <div class="stat-value">{{ $totalSiswa }}</div>
                <div class="stat-sub">Terdaftar di sekolah</div>
                <div class="prog-bar">
                    <div class="prog-fill" style="width:78%;background:linear-gradient(90deg,#6366f1,#818cf8)"></div>
                </div>
            </div>

            <div class="stat-card blue">
                <div class="stat-icon">
                    <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2"
                        viewBox="0 0 24 24">
                        <path d="M3 9l9-7 9 7v11a2 2 0 01-2 2H5a2 2 0 01-2-2z" />
                        <polyline points="9 22 9 12 15 12 15 22" />
                    </svg>
                </div>
                <div class="stat-label">Total Kelas</div>
                <div class="stat-value">{{ $totalKelas }}</div>
                <div class="stat-sub">Kelas aktif</div>
                <div class="prog-bar">
                    <div class="prog-fill" style="width:60%;background:linear-gradient(90deg,#3b82f6,#60a5fa)"></div>
                </div>
            </div>

            <div class="stat-card emerald">
                <div class="stat-icon">
                    <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2"
                        viewBox="0 0 24 24">
                        <path d="M16 21v-2a4 4 0 00-4-4H6a4 4 0 00-4 4v2" />
                        <circle cx="9" cy="7" r="4" />
                        <line x1="19" y1="8" x2="19" y2="14" />
                        <line x1="22" y1="11" x2="16" y2="11" />
                    </svg>
                </div>
                <div class="stat-label">Siswa Laki-laki</div>
                <div class="stat-value">{{ $totalLaki }}</div>
                <div class="stat-sub">Dari total siswa</div>
                <div class="prog-bar">
                    <div class="prog-fill"
                        style="width:{{ $totalSiswa > 0 ? round(($totalLaki / $totalSiswa) * 100) : 0 }}%;background:linear-gradient(90deg,#10b981,#34d399)">
                    </div>
                </div>
            </div>

            <div class="stat-card amber">
                <div class="stat-icon">
                    <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2"
                        viewBox="0 0 24 24">
                        <path d="M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2" />
                        <circle cx="12" cy="7" r="4" />
                    </svg>
                </div>
                <div class="stat-label">Siswa Perempuan</div>
                <div class="stat-value">{{ $totalPerempuan }}</div>
                <div class="stat-sub">Dari total siswa</div>
                <div class="prog-bar">
                    <div class="prog-fill"
                        style="width:{{ $totalSiswa > 0 ? round(($totalPerempuan / $totalSiswa) * 100) : 0 }}%;background:linear-gradient(90deg,#f59e0b,#fbbf24)">
                    </div>
                </div>
            </div>

            <div class="stat-card violet">
                <div class="stat-icon">
                    <svg width="20" height="20">
                        <use href="#fi-book" />
                    </svg>
                </div>
                <div class="stat-label">Pembelajaran</div>
                <div class="stat-value">{{ $totalPembelajaran }}</div>
                <div class="stat-sub">Semester {{ ucfirst($semester) }} {{ $tahun }}</div>
                <div class="prog-bar">
                    <div class="prog-fill"
                        style="width:{{ min($totalPembelajaran * 5, 100) }}%;background:linear-gradient(90deg,#7c3aed,#a78bfa)">
                    </div>
                </div>
            </div>

            <div class="stat-card sky">
                <div class="stat-icon">
                    <svg width="20" height="20">
                        <use href="#fi-calendar" />
                    </svg>
                </div>
                <div class="stat-label">Jadwal Kelas</div>
                <div class="stat-value">{{ $pctJadwal }}%</div>
                <div class="stat-sub">{{ $totalSlotTerisi }}/{{ $totalSlotMax }} slot terisi</div>
                <div class="prog-bar">
                    <div class="prog-fill"
                        style="width:{{ $pctJadwal }}%;background:linear-gradient(90deg,#0ea5e9,#38bdf8)"></div>
                </div>
            </div>
        </div>

        {{-- Quick Actions --}}
        <div class="quick-actions">
            <a href="{{ route('siswa.create') }}" class="qa-btn"><span class="qa-dot"
                    style="background:#6366f1"></span>Tambah Siswa</a>
            <a href="{{ route('absensi.siswa.index') }}" class="qa-btn"><span class="qa-dot"
                    style="background:#10b981"></span>Input Absensi</a>
            <a href="{{ route('raport-wali-kelas.index') }}" class="qa-btn"><span class="qa-dot"
                    style="background:#f59e0b"></span>Cetak Raport</a>
            <a href="{{ route('jadwal-kelas.index') }}" class="qa-btn"><span class="qa-dot"
                    style="background:#0ea5e9"></span>Jadwal Kelas</a>
            <a href="{{ route('pembelajaran.index') }}" class="qa-btn"><span class="qa-dot"
                    style="background:#7c3aed"></span>Pembelajaran</a>
            <a href="{{ route('rekapitulasi.index') }}" class="qa-btn"><span class="qa-dot"
                    style="background:#ec4899"></span>Unduh Rekap</a>
            <a href="{{ route('mapel.index') }}" class="qa-btn"><span class="qa-dot"
                    style="background:#f59e0b"></span>Mata Pelajaran</a>
            <a href="{{ route('guru.index') }}" class="qa-btn"><span class="qa-dot"
                    style="background:#3b82f6"></span>Data Guru</a>
            <a href="{{ route('aktivitas.index') }}" class="qa-btn"><span class="qa-dot"
                    style="background:#0ea5e9"></span>Log Aktivitas</a>
        </div>

        {{-- Main Grid --}}
        <div class="main-grid">

            {{-- KIRI --}}
            <div>
                {{-- Tabel Siswa Terbaru --}}
                <div class="panel">
                    <div class="panel-head">
                        <div class="panel-title">
                            <div class="panel-title-dot"></div>Siswa Terbaru Ditambahkan
                        </div>
                        <a href="{{ route('siswa.index') }}" class="panel-link">Lihat Semua →</a>
                    </div>
                    @if ($siswasTerbaru->isEmpty())
                        <div class="empty-state">Belum ada data siswa</div>
                    @else
                        <div style="overflow-x:auto">
                            <table class="siswa-table">
                                <thead>
                                    <tr>
                                        <th>Siswa</th>
                                        <th>NISN</th>
                                        <th>Kelas</th>
                                        <th>Jenis Kelamin</th>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($siswasTerbaru as $s)
                                        <tr>
                                            <td>
                                                <div style="display:flex;align-items:center;gap:10px">
                                                    <div
                                                        class="avatar {{ $s->jenis_kelamin == 'laki-laki' ? 'avatar-l' : 'avatar-p' }}">
                                                        {{ strtoupper(substr($s->nama_lengkap, 0, 1)) }}
                                                    </div>
                                                    <div>
                                                        <div style="font-weight:600;color:#111827">{{ $s->nama_lengkap }}
                                                        </div>
                                                        <div style="font-size:.68rem;color:#9ca3af">{{ $s->niss }}
                                                        </div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>{{ $s->nisn ?? '-' }}</td>
                                            <td>{{ $s->di_kelas ?? '-' }}</td>
                                            <td>
                                                <span
                                                    class="badge {{ $s->jenis_kelamin == 'laki-laki' ? 'badge-l' : 'badge-p' }}">
                                                    {{ ucfirst($s->jenis_kelamin) }}
                                                </span>
                                            </td>
                                            <td>
                                                <a href="{{ route('siswa.show', $s->id) }}"
                                                    style="font-size:.72rem;font-weight:600;color:#6366f1;text-decoration:none">Detail
                                                    →</a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>

                {{-- Grafik Siswa per Kelas --}}
                <div class="panel" style="margin-top:18px">
                    <div class="panel-head">
                        <div class="panel-title">
                            <div class="panel-title-dot"></div>Grafik Siswa per Kelas
                        </div>
                    </div>
                    <div class="chart-wrap">
                        @if ($siswaPerKelas->isEmpty())
                            <div class="empty-state">Belum ada data kelas</div>
                        @else
                            <div class="chart-bars">
                                @php $maxSiswa = $siswaPerKelas->max('total') ?: 1; @endphp
                                @foreach ($siswaPerKelas as $item)
                                    @php $h = ($item->total / $maxSiswa) * 100; @endphp
                                    <div class="bar-group">
                                        <div class="bar-value">{{ $item->total }}</div>
                                        <div class="bar"
                                            style="height:{{ $h }}%;background:linear-gradient(180deg,#6366f1,#3b82f6)"
                                            title="{{ $item->di_kelas }}: {{ $item->total }} siswa"></div>
                                        <div class="bar-label">{{ $item->di_kelas }}</div>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>
                </div>

                {{-- Jadwal Hari Ini --}}
                <div class="panel" style="margin-top:18px">
                    <div class="panel-head">
                        <div class="panel-title">
                            <div class="panel-title-dot"></div>Jadwal Hari Ini — {{ $today }}
                        </div>
                        <a href="{{ route('jadwal-kelas.index') }}" class="panel-link">Lihat Semua →</a>
                    </div>
                    @if ($jadwalHariIni->isEmpty())
                        <div class="empty-state">
                            <svg width="36" height="36" style="margin:0 auto 8px;display:block;color:#c7d2fe">
                                <use href="#fi-calendar" />
                            </svg>
                            Tidak ada jadwal hari ini atau belum digenerate.
                        </div>
                    @else
                        <div class="jadwal-today-wrap" style="padding:12px 0">
                            @foreach ($jadwalHariIni as $kelasId => $slots)
                                @php $namaKelas = $slots->first()->kelas->nama_kelas ?? '-'; @endphp
                                <div class="jadwal-today-kelas">
                                    <div class="jt-kelas-head">
                                        <span class="jt-kelas-name">{{ $namaKelas }}</span>
                                        <span class="jt-kelas-ct">{{ $slots->count() }} JP</span>
                                    </div>
                                    @foreach ($slots->sortBy('jamPelajaran.ke') as $slot)
                                        <div class="jt-slot">
                                            <span class="jt-jp">JP{{ $slot->jamPelajaran->ke ?? '-' }}</span>
                                            <span
                                                class="jt-jam">{{ substr($slot->jamPelajaran->jam_mulai ?? '', 0, 5) }}–{{ substr($slot->jamPelajaran->jam_selesai ?? '', 0, 5) }}</span>
                                            <span class="jt-mapel">{{ $slot->mataPelajaran->nama ?? '-' }}</span>
                                            <span class="jt-guru">{{ $slot->guru->nama ?? '-' }}</span>
                                        </div>
                                    @endforeach
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>

            {{-- KANAN --}}
            <div>
                {{-- Daftar Kelas --}}
                <div class="panel">
                    <div class="panel-head">
                        <div class="panel-title">
                            <div class="panel-title-dot"></div>Daftar Kelas
                        </div>
                        <span
                            style="font-size:.72rem;font-weight:700;color:#6366f1;background:#eef2ff;padding:3px 10px;border-radius:20px">
                            {{ $totalKelas }} Kelas
                        </span>
                    </div>
                    <div class="kelas-list">
                        @forelse($kelas as $k)
                            <div class="kelas-item">
                                <div>
                                    <div class="kelas-name">{{ $k->nama_kelas }}</div>
                                    <div class="kelas-jurusan">{{ $k->jurusan ?? '' }} · {{ $k->tahun_ajaran ?? '' }}
                                    </div>
                                </div>
                                <div class="kelas-count">{{ $k->siswas_count ?? 0 }} siswa</div>
                            </div>
                        @empty
                            <div class="empty-state">Belum ada kelas</div>
                        @endforelse
                    </div>
                </div>

                {{-- Progress Jadwal per Kelas --}}
                <div class="panel" style="margin-top:16px">
                    <div class="panel-head">
                        <div class="panel-title">
                            <div class="panel-title-dot"></div>Progress Jadwal Kelas
                        </div>
                        <span
                            style="font-size:.72rem;font-weight:700;color:#0ea5e9;background:#e0f2fe;padding:3px 10px;border-radius:20px">
                            {{ $pctJadwal }}% terisi
                        </span>
                    </div>
                    <div style="padding:12px 16px">
                        @forelse($kelas as $k)
                            <div style="margin-bottom:10px">
                                <div
                                    style="display:flex;justify-content:space-between;font-size:.72rem;font-weight:600;color:#374151;margin-bottom:4px">
                                    <span>{{ $k->nama_kelas }}</span>
                                    <span style="color:#0ea5e9">{{ $k->siswas_count ?? 0 }} siswa</span>
                                </div>
                                <div style="background:#e0f2fe;border-radius:4px;height:5px;overflow:hidden">
                                    <div
                                        style="height:100%;border-radius:4px;background:linear-gradient(90deg,#0ea5e9,#38bdf8);width:{{ $k->siswas_count > 0 ? min(100, round(($k->siswas_count / 40) * 100)) : 0 }}%;transition:width .4s">
                                    </div>
                                </div>
                            </div>
                        @empty
                            <p style="font-size:.78rem;color:#9ca3af;text-align:center;padding:16px 0">Belum ada kelas</p>
                        @endforelse
                        <a href="{{ route('jadwal-kelas.index') }}"
                            style="display:block;text-align:center;margin-top:10px;font-size:.75rem;font-weight:700;color:#0ea5e9;text-decoration:none;padding:8px;background:#e0f2fe;border-radius:8px;transition:background .15s"
                            onmouseover="this.style.background='#bae6fd'" onmouseout="this.style.background='#e0f2fe'">
                            Lihat Jadwal Lengkap →
                        </a>
                    </div>
                </div>
            </div>

        </div>{{-- /main-grid --}}

        {{-- ── Menu Navigasi ── --}}
        {{-- PENTING: Semua .menu-nav-card harus SEJAJAR di dalam .menu-nav-grid, tidak nested --}}
        <div class="menu-section">
            <div class="section-head">
                <div class="section-bar"></div>
                <h2 class="section-title">Menu Navigasi</h2>
                <span class="section-sub">Akses cepat ke semua fitur</span>
            </div>
            <div class="menu-nav-grid">

                <a href="{{ route('profil.index') }}" class="menu-nav-card" style="--card-color:#8b5cf6">
                    <div class="menu-nav-icon" style="background:#ede9fe;color:#8b5cf6">
                        <svg width="30" height="30" viewBox="0 0 512 512" fill="currentColor">
                            <path
                                d="M68.983,382.642l171.35,98.928a32.082,32.082,0,0,0,32,0l171.352-98.929a32.093,32.093,0,0,0,16-27.713V157.071a32.092,32.092,0,0,0-16-27.713L272.334,30.429a32.086,32.086,0,0,0-32,0L68.983,129.358a32.09,32.09,0,0,0-16,27.713V354.929A32.09,32.09,0,0,0,68.983,382.642ZM272.333,67.38l155.351,89.691V334.449L272.333,246.642ZM256.282,274.327l157.155,88.828-157.1,90.7L99.179,363.125ZM84.983,157.071,240.333,67.38v179.2L84.983,334.39Z" />
                        </svg>
                    </div>
                    <div style="flex:1;min-width:0">
                        <div class="menu-nav-title">Profil Sekolah</div>
                        <div class="menu-nav-desc">Info & identitas sekolah</div>
                    </div>
                    <div class="menu-nav-arrow">→</div>
                </a>

                <a href="{{ route('guru.index') }}" class="menu-nav-card" style="--card-color:#3b82f6">
                    <div class="menu-nav-icon" style="background:#dbeafe;color:#3b82f6">
                        <svg width="30" height="30" fill="none" stroke="currentColor" stroke-width="2"
                            viewBox="0 0 24 24">
                            <path d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                        </svg>
                    </div>
                    <div style="flex:1;min-width:0">
                        <div class="menu-nav-title">Data Guru</div>
                        <div class="menu-nav-desc">Kelola data tenaga pengajar</div>
                    </div>
                    <div class="menu-nav-arrow">→</div>
                </a>

                <a href="{{ route('siswa.index') }}" class="menu-nav-card" style="--card-color:#6366f1">
                    <div class="menu-nav-icon" style="background:#e0e7ff;color:#6366f1">
                        <svg width="30" height="30" fill="none" stroke="currentColor" stroke-width="2"
                            viewBox="0 0 24 24">
                            <path
                                d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                    </div>
                    <div style="flex:1;min-width:0">
                        <div class="menu-nav-title">Data Siswa</div>
                        <div class="menu-nav-desc">Kelola data seluruh siswa</div>
                    </div>
                    <div class="menu-nav-arrow">→</div>
                </a>

                <a href="{{ route('pembelajaran.index') }}" class="menu-nav-card" style="--card-color:#7c3aed">
                    <div class="menu-nav-icon" style="background:#ede9fe;color:#7c3aed">
                        <svg width="30" height="30" fill="none" stroke="currentColor" stroke-width="2"
                            viewBox="0 0 24 24">
                            <path
                                d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13" />
                        </svg>
                    </div>
                    <div style="flex:1;min-width:0">
                        <div class="menu-nav-title">Pembelajaran</div>
                        <div class="menu-nav-desc">Data mapel & guru pengampu</div>
                    </div>
                    <div class="menu-nav-arrow">→</div>
                </a>

                <a href="{{ route('absensi.siswa.index') }}" class="menu-nav-card" style="--card-color:#10b981">
                    <div class="menu-nav-icon" style="background:#d1fae5;color:#10b981">
                        <svg width="30" height="30" fill="none" stroke="currentColor" stroke-width="2"
                            viewBox="0 0 24 24">
                            <path
                                d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                        </svg>
                    </div>
                    <div style="flex:1;min-width:0">
                        <div class="menu-nav-title">Absensi Siswa</div>
                        <div class="menu-nav-desc">Rekap kehadiran siswa</div>
                    </div>
                    <div class="menu-nav-arrow">→</div>
                </a>

                <a href="{{ route('absensi.guru.index') }}" class="menu-nav-card" style="--card-color:#f59e0b">
                    <div class="menu-nav-icon" style="background:#fffbeb;color:#f59e0b">
                        <svg width="30" height="30" fill="none" stroke="currentColor" stroke-width="2"
                            viewBox="0 0 24 24">
                            <path
                                d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                        </svg>
                    </div>
                    <div style="flex:1;min-width:0">
                        <div class="menu-nav-title">Absensi Guru</div>
                        <div class="menu-nav-desc">Rekap kehadiran guru</div>
                    </div>
                    <div class="menu-nav-arrow">→</div>
                </a>

                <a href="{{ route('jadwal-kelas.index') }}" class="menu-nav-card" style="--card-color:#0ea5e9">
                    <div class="menu-nav-icon" style="background:#e0f2fe;color:#0ea5e9">
                        <svg width="30" height="30" fill="none" stroke="currentColor" stroke-width="2"
                            viewBox="0 0 24 24">
                            <path
                                d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                    </div>
                    <div style="flex:1;min-width:0">
                        <div class="menu-nav-title">Jadwal Kelas</div>
                        <div class="menu-nav-desc">Jadwal pelajaran per kelas</div>
                    </div>
                    <div class="menu-nav-arrow">→</div>
                </a>

                <a href="{{ route('mapel.index') }}" class="menu-nav-card" style="--card-color:#f59e0b">
                    <div class="menu-nav-icon" style="background:#fffbeb;color:#f59e0b">
                        <svg width="30" height="30" fill="none" stroke="currentColor" stroke-width="2"
                            viewBox="0 0 24 24">
                            <path
                                d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13" />
                        </svg>
                    </div>
                    <div style="flex:1;min-width:0">
                        <div class="menu-nav-title">Mata Pelajaran</div>
                        <div class="menu-nav-desc">Kelola daftar mata pelajaran</div>
                    </div>
                    <div class="menu-nav-arrow">→</div>
                </a>

                <a href="{{ route('raport.guru.index') }}" class="menu-nav-card" style="--card-color:#6366f1">
                    <div class="menu-nav-icon" style="background:#eef2ff;color:#6366f1">
                        <svg width="30" height="30" fill="none" stroke="currentColor" stroke-width="2"
                            viewBox="0 0 24 24">
                            <path
                                d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                            <path d="M9 12h6M9 16h4" />
                        </svg>
                    </div>
                    <div style="flex:1;min-width:0">
                        <div class="menu-nav-title">Raport Guru</div>
                        <div class="menu-nav-desc">Input & kelola nilai siswa</div>
                    </div>
                    <div class="menu-nav-arrow">→</div>
                </a>

                <a href="{{ route('raport-wali-kelas.index') }}" class="menu-nav-card" style="--card-color:#10b981">
                    <div class="menu-nav-icon" style="background:#ecfdf5;color:#10b981">
                        <svg width="30" height="30" fill="none" stroke="currentColor" stroke-width="2"
                            viewBox="0 0 24 24">
                            <path
                                d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                            <path d="M9 12h6M9 16h4" />
                            <circle cx="17" cy="17" r="4" />
                            <path d="M15.5 17l1 1 2-2" />
                        </svg>
                    </div>
                    <div style="flex:1;min-width:0">
                        <div class="menu-nav-title">Raport Wali Kelas</div>
                        <div class="menu-nav-desc">Cetak & kelola raport kelas</div>
                    </div>
                    <div class="menu-nav-arrow">→</div>
                </a>

                <a href="{{ route('rekapitulasi.index') }}" class="menu-nav-card" style="--card-color:#ec4899">
                    <div class="menu-nav-icon" style="background:#fce7f3;color:#ec4899">
                        <svg width="30" height="30" fill="none" stroke="currentColor" stroke-width="2"
                            viewBox="0 0 24 24">
                            <path
                                d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                        </svg>
                    </div>
                    <div style="flex:1;min-width:0">
                        <div class="menu-nav-title">Rekapitulasi</div>
                        <div class="menu-nav-desc">Laporan & statistik data</div>
                    </div>
                    <div class="menu-nav-arrow">→</div>
                </a>

                <a href="{{ route('aktivitas.index') }}" class="menu-nav-card" style="--card-color:#0ea5e9">
                    <div class="menu-nav-icon" style="background:#e0f2fe;color:#0ea5e9">
                        <svg width="30" height="30" fill="none" stroke="currentColor" stroke-width="2"
                            viewBox="0 0 24 24">
                            <path d="M12 8v4l3 3" />
                            <circle cx="12" cy="12" r="9" />
                        </svg>
                    </div>
                    <div style="flex:1;min-width:0">
                        <div class="menu-nav-title">Log Aktivitas</div>
                        <div class="menu-nav-desc">Riwayat aktivitas sistem</div>
                    </div>
                    <div class="menu-nav-arrow">→</div>
                </a>

            </div>
        </div>

    </div>{{-- /dash-wrap --}}

    <script>
        function toggleNotif() {
            document.getElementById('notifDropdown').classList.toggle('open');
        }
        document.addEventListener('click', function(e) {
            const wrapper = document.querySelector('.notif-wrapper');
            if (wrapper && !wrapper.contains(e.target)) {
                document.getElementById('notifDropdown').classList.remove('open');
            }
        });
    </script>

@endsection
