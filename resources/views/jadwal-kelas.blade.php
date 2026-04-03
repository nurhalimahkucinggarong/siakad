@extends('layouts.app')

@section('title', 'Jadwal Per Kelas')

@section('content')
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=JetBrains+Mono:wght@400;500;600&display=swap');

        *,
        *::before,
        *::after {
            box-sizing: border-box;
        }

        .jk-page {
            font-family: 'Plus Jakarta Sans', sans-serif;
            min-height: 100vh;
            background: #f0f4ff;
            padding: 28px;
        }

        /* ── Header ── */
        .jk-eyebrow {
            font-size: .68rem;
            font-weight: 700;
            letter-spacing: .14em;
            text-transform: uppercase;
            color: #6366f1;
            margin-bottom: 6px;
        }

        .jk-title {
            font-size: 2rem;
            font-weight: 800;
            color: #1e1b4b;
            line-height: 1.1;
            margin-bottom: 8px;
        }

        .jk-bar {
            width: 44px;
            height: 4px;
            background: linear-gradient(90deg, #6366f1, #3b82f6);
            border-radius: 4px;
            margin-bottom: 6px;
        }

        .jk-meta {
            font-size: .82rem;
            color: #6b7280;
        }

        .jk-meta strong {
            color: #1e1b4b;
        }

        /* ── Buttons ── */
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 9px 18px;
            border-radius: 10px;
            font-size: .8rem;
            font-weight: 700;
            font-family: inherit;
            cursor: pointer;
            border: none;
            transition: all .2s;
            text-decoration: none;
            white-space: nowrap;
        }

        .btn svg {
            width: 14px;
            height: 14px;
            stroke: currentColor;
            fill: none;
            stroke-width: 2;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .btn-indigo {
            background: linear-gradient(135deg, #6366f1, #3b82f6);
            color: #fff;
            box-shadow: 0 4px 12px rgba(99, 102, 241, .3);
        }

        .btn-indigo:hover {
            transform: translateY(-1px);
            box-shadow: 0 6px 18px rgba(99, 102, 241, .4);
        }

        .btn-ghost {
            background: #fff;
            color: #374151;
            border: 1.5px solid #e5e7eb;
        }

        .btn-ghost:hover {
            background: #f9fafb;
        }

        .btn-red {
            background: #fff1f2;
            color: #dc2626;
            border: 1px solid #fecaca;
            font-size: .78rem;
            padding: 8px 14px;
        }

        .btn-red:hover {
            background: #fee2e2;
        }

        /* ── Toolbar ── */
        .jk-toolbar {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 10px;
            margin: 20px 0;
        }

        .jk-select {
            padding: 8px 12px;
            border: 1.5px solid #e0e7ff;
            border-radius: 10px;
            font-size: .8rem;
            font-family: inherit;
            color: #1e1b4b;
            background: #fff;
            outline: none;
            cursor: pointer;
            transition: border-color .2s;
        }

        .jk-select:focus {
            border-color: #6366f1;
        }

        /* ── Alert ── */
        .alert {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            padding: 13px 16px;
            border-radius: 12px;
            margin-bottom: 16px;
            font-size: .82rem;
            animation: fadeUp .25s ease both;
        }

        .alert svg {
            width: 16px;
            height: 16px;
            flex-shrink: 0;
            margin-top: 1px;
            stroke: currentColor;
            fill: none;
            stroke-width: 2;
        }

        .alert-green {
            background: #ecfdf5;
            border: 1px solid #a7f3d0;
            color: #065f46;
        }

        .alert-red {
            background: #fff1f2;
            border: 1px solid #fecaca;
            color: #991b1b;
        }

        @keyframes fadeUp {
            from {
                opacity: 0;
                transform: translateY(6px)
            }

            to {
                opacity: 1;
                transform: translateY(0)
            }
        }

        /* ── Nav pills ── */
        .jk-nav {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-bottom: 24px;
        }

        .jk-pill {
            padding: 6px 16px;
            border-radius: 20px;
            font-size: .78rem;
            font-weight: 700;
            background: #fff;
            border: 1.5px solid #e0e7ff;
            color: #6366f1;
            cursor: pointer;
            text-decoration: none;
            transition: all .2s;
        }

        .jk-pill:hover,
        .jk-pill.active {
            background: linear-gradient(135deg, #6366f1, #3b82f6);
            color: #fff;
            border-color: transparent;
            box-shadow: 0 4px 10px rgba(99, 102, 241, .25);
        }

        /* ── Generate panel ── */
        .gen-panel {
            background: #fff;
            border: 1.5px solid #e0e7ff;
            border-radius: 18px;
            overflow: hidden;
            margin-bottom: 24px;
            box-shadow: 0 2px 10px rgba(99, 102, 241, .07);
        }

        .gen-hd {
            background: linear-gradient(135deg, #1e3a8a, #3730a3);
            padding: 14px 20px;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .gen-hd-title {
            color: #fff;
            font-weight: 700;
            font-size: .88rem;
        }

        .gen-hd-sub {
            color: #bfdbfe;
            font-size: .72rem;
            margin-top: 2px;
        }

        .gen-body {
            padding: 16px 20px;
            font-size: .82rem;
            color: #4b5563;
            line-height: 1.8;
        }

        .gen-body p {
            margin: 0;
        }

        .gen-ft {
            padding: 12px 20px;
            background: #f8faff;
            border-top: 1px solid #e0e7ff;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 10px;
        }

        /* ── Kelas section ── */
        .kelas-section {
            background: #fff;
            border: 1.5px solid #e0e7ff;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(99, 102, 241, .07);
            margin-bottom: 28px;
            scroll-margin-top: 80px;
        }

        .kelas-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 10px;
            padding: 16px 22px;
            background: linear-gradient(135deg, #1e1b4b 0%, #312e81 100%);
        }

        .kelas-badge {
            background: rgba(255, 255, 255, .15);
            color: #fff;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: .72rem;
            font-weight: 700;
        }

        .kelas-name {
            font-size: 1rem;
            font-weight: 800;
            color: #fff;
        }

        .kelas-sub {
            font-size: .72rem;
            color: rgba(255, 255, 255, .55);
            margin-top: 2px;
        }

        .btn-export {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 6px 14px;
            border-radius: 8px;
            font-size: .75rem;
            font-weight: 700;
            background: rgba(255, 255, 255, .12);
            color: #fff;
            border: 1px solid rgba(255, 255, 255, .25);
            cursor: pointer;
            transition: background .2s;
            text-decoration: none;
            font-family: inherit;
        }

        .btn-export:hover {
            background: rgba(255, 255, 255, .22);
        }

        .btn-export svg {
            width: 13px;
            height: 13px;
            stroke: currentColor;
            fill: none;
            stroke-width: 2;
        }

        /* Progress */
        .kelas-progress-wrap {
            padding: 10px 22px;
            background: #f8faff;
            border-bottom: 1px solid #e0e7ff;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .progress-bg {
            flex: 1;
            height: 6px;
            background: #e0e7ff;
            border-radius: 3px;
            overflow: hidden;
        }

        .progress-fill {
            height: 100%;
            border-radius: 3px;
            background: linear-gradient(90deg, #6366f1, #3b82f6);
            transition: width .4s ease;
        }

        .progress-lbl {
            font-size: .7rem;
            font-weight: 700;
            color: #6366f1;
            white-space: nowrap;
        }

        /* ── Jadwal table ── */
        .jadwal-wrap {
            overflow-x: auto;
        }

        .jadwal-table {
            border-collapse: collapse;
            width: 100%;
            min-width: 640px;
        }

        .jadwal-table th {
            padding: 10px 12px;
            font-size: .67rem;
            font-weight: 700;
            letter-spacing: .06em;
            text-transform: uppercase;
            color: #6b7280;
            background: #f9fafb;
            border-bottom: 1.5px solid #e5e7eb;
            text-align: center;
            white-space: nowrap;
        }

        .jadwal-table th.th-jam {
            text-align: left;
            min-width: 100px;
        }

        .jadwal-table th.th-today {
            background: #eff6ff !important;
            color: #1d4ed8 !important;
        }

        .jadwal-table td {
            border: 1px solid #f1f5f9;
            padding: 0;
            vertical-align: top;
            min-width: 120px;
        }

        .jadwal-table td.td-jam {
            background: #f8faff;
            padding: 10px 14px;
            border-left: none;
            border-right: 2px solid #e2e8f0;
        }

        .jadwal-table td.td-today {
            background: #f0f7ff !important;
        }

        /* ── Slot nonaktif ── */
        .td-nonaktif {
            background: #f3f4f6 !important;
            text-align: center;
            vertical-align: middle !important;
            color: #d1d5db;
            font-size: 11px;
            min-height: 64px;
        }

        /* ── Slot card ── */
        .slot-wrap {
            min-height: 64px;
            padding: 4px;
            position: relative;
        }

        .slot-card {
            border-left: 3px solid;
            border-radius: 9px;
            padding: 7px 9px;
            min-height: 56px;
            position: relative;
            font-size: 11px;
            cursor: default;
            transition: transform .15s, box-shadow .15s;
        }

        .slot-card:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, .1);
        }

        .sc-mapel {
            font-weight: 700;
            font-size: 11px;
            line-height: 1.3;
            margin-bottom: 2px;
        }

        .sc-guru {
            font-size: 10px;
            opacity: .7;
        }

        .sc-del {
            position: absolute;
            top: 4px;
            right: 4px;
            width: 15px;
            height: 15px;
            border-radius: 50%;
            background: rgba(0, 0, 0, .1);
            border: none;
            display: none;
            align-items: center;
            justify-content: center;
            font-size: 8px;
            cursor: pointer;
            color: inherit;
            opacity: .7;
            transition: all .1s;
        }

        .slot-card:hover .sc-del {
            display: flex;
        }

        .sc-del:hover {
            background: rgba(220, 38, 38, .35);
            opacity: 1;
        }

        /* Slot kosong */
        .slot-empty {
            min-height: 64px;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 4px;
        }

        .btn-add {
            width: 26px;
            height: 26px;
            border-radius: 8px;
            background: #eef2ff;
            border: 1.5px dashed #a5b4fc;
            color: #6366f1;
            font-size: 18px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            opacity: 0;
            transition: opacity .15s;
            font-family: inherit;
            line-height: 1;
        }

        .jadwal-table td:hover .btn-add {
            opacity: 1;
        }

        .btn-add:hover {
            background: #e0e7ff;
            border-color: #6366f1;
        }

        /* Warna slot */
        .gc-0 {
            background: #eff6ff;
            border-color: #2563eb;
            color: #1e3a8a
        }

        .gc-1 {
            background: #f0fdfa;
            border-color: #0d9488;
            color: #134e4a
        }

        .gc-2 {
            background: #fdf4ff;
            border-color: #a855f7;
            color: #581c87
        }

        .gc-3 {
            background: #fff7ed;
            border-color: #ea580c;
            color: #7c2d12
        }

        .gc-4 {
            background: #f0fdf4;
            border-color: #16a34a;
            color: #14532d
        }

        .gc-5 {
            background: #fffbeb;
            border-color: #d97706;
            color: #78350f
        }

        .gc-6 {
            background: #fff1f2;
            border-color: #e11d48;
            color: #881337
        }

        .gc-7 {
            background: #f1f5f9;
            border-color: #475569;
            color: #1e293b
        }

        /* Legend */
        .kelas-legend {
            padding: 10px 18px;
            border-top: 1px solid #f1f5f9;
            background: #fafafa;
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            align-items: center;
        }

        .legend-lbl {
            font-size: .65rem;
            font-weight: 700;
            color: #9ca3af;
            text-transform: uppercase;
            letter-spacing: .05em;
        }

        .legend-item {
            display: flex;
            align-items: center;
            gap: 4px;
            font-size: .72rem;
            font-weight: 600;
        }

        .legend-dot {
            width: 8px;
            height: 8px;
            border-radius: 2px;
            display: inline-block;
            flex-shrink: 0;
        }

        /* ── Modal ── */
        .modal-overlay {
            display: none;
            position: fixed;
            inset: 0;
            z-index: 200;
            align-items: center;
            justify-content: center;
            background: rgba(15, 23, 42, .55);
            backdrop-filter: blur(6px);
        }

        .modal-overlay.show {
            display: flex;
        }

        .modal-box {
            background: #fff;
            border-radius: 20px;
            width: 100%;
            max-width: 460px;
            margin: 16px;
            box-shadow: 0 32px 80px rgba(0, 0, 0, .22);
            overflow: hidden;
            animation: mIn .28s cubic-bezier(.16, 1, .3, 1);
        }

        @keyframes mIn {
            from {
                opacity: 0;
                transform: translateY(18px)
            }

            to {
                opacity: 1;
                transform: translateY(0)
            }
        }

        .modal-hd {
            padding: 16px 20px;
            border-bottom: 1px solid #f3f4f6;
            background: linear-gradient(135deg, #1e1b4b, #312e81);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .modal-hd-title {
            font-size: .9rem;
            font-weight: 800;
            color: #fff;
        }

        .modal-hd-sub {
            font-size: .7rem;
            color: rgba(255, 255, 255, .5);
            margin-top: 2px;
        }

        .modal-close {
            width: 28px;
            height: 28px;
            border-radius: 7px;
            border: 1px solid rgba(255, 255, 255, .2);
            background: rgba(255, 255, 255, .1);
            color: #fff;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 14px;
            transition: background .2s;
        }

        .modal-close:hover {
            background: rgba(239, 68, 68, .3);
        }

        .modal-body {
            padding: 20px;
        }

        .modal-ft {
            padding: 12px 20px 18px;
            border-top: 1px solid #f3f4f6;
            display: flex;
            justify-content: flex-end;
            gap: 8px;
        }

        .f-label {
            display: block;
            font-size: .7rem;
            font-weight: 700;
            color: #6b7280;
            text-transform: uppercase;
            letter-spacing: .05em;
            margin-bottom: 5px;
        }

        .f-select {
            width: 100%;
            padding: 9px 12px;
            border: 1.5px solid #e0e7ff;
            border-radius: 9px;
            font-size: .82rem;
            font-family: inherit;
            color: #1e1b4b;
            background: #f9fafb;
            outline: none;
            transition: border-color .2s, box-shadow .2s;
        }

        .f-select:focus {
            border-color: #6366f1;
            box-shadow: 0 0 0 3px rgba(99, 102, 241, .1);
        }

        .info-chip {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 5px 12px;
            border-radius: 8px;
            font-size: .72rem;
            font-weight: 600;
            background: #eef2ff;
            color: #4338ca;
            margin-bottom: 14px;
            border: 1px solid #c7d2fe;
        }

        .btn-save {
            padding: 9px 22px;
            border-radius: 10px;
            border: none;
            background: linear-gradient(135deg, #6366f1, #3b82f6);
            font-size: .8rem;
            font-weight: 700;
            color: #fff;
            cursor: pointer;
            font-family: inherit;
            box-shadow: 0 4px 12px rgba(99, 102, 241, .3);
            transition: all .2s;
        }

        .btn-save:hover {
            transform: translateY(-1px);
            box-shadow: 0 6px 16px rgba(99, 102, 241, .4);
        }

        .btn-cancel-modal {
            padding: 8px 18px;
            border-radius: 10px;
            border: 1.5px solid #e0e7ff;
            background: #fff;
            font-size: .8rem;
            font-weight: 600;
            color: #4b5563;
            cursor: pointer;
            font-family: inherit;
            transition: background .15s;
        }

        .btn-cancel-modal:hover {
            background: #f9fafb;
        }

        @media print {
            .no-print {
                display: none !important;
            }

            .jk-page {
                padding: 0;
                background: #fff;
            }

            .kelas-section {
                box-shadow: none;
                border: 1px solid #ccc;
                margin-bottom: 16px;
            }

            .kelas-header {
                background: #1e1b4b !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
        }
    </style>

    <div class="jk-page">

        {{-- ── Header ── --}}
        <div style="margin-bottom:20px">
            <p class="jk-eyebrow">Sistem Informasi Akademik</p>
            <h1 class="jk-title">Jadwal Per Kelas</h1>
            <div class="jk-bar"></div>
            <p class="jk-meta">
                Tahun Ajaran <strong>{{ $tahun }}/{{ $tahun + 1 }}</strong>
                &mdash; Semester <strong>{{ ucfirst($semester) }}</strong>
            </p>
        </div>

        {{-- ── Toolbar ── --}}
        <div class="jk-toolbar no-print">
            <form method="GET" action="{{ route('jadwal-kelas.index') }}" style="display:contents">
                <select name="tahun" onchange="this.form.submit()" class="jk-select">
                    @foreach (range(date('Y') - 1, date('Y') + 2) as $y)
                        <option value="{{ $y }}" @selected($y == $tahun)>
                            {{ $y }}/{{ $y + 1 }}</option>
                    @endforeach
                </select>
                <select name="semester" onchange="this.form.submit()" class="jk-select">
                    <option value="ganjil" @selected($semester == 'ganjil')>Ganjil</option>
                    <option value="genap" @selected($semester == 'genap')>Genap</option>
                </select>
            </form>

            {{-- Tombol Pengaturan Jam --}}
            <a href="{{ route('jadwal-kelas.pengaturan-jam') }}" class="btn btn-ghost">
                <svg viewBox="0 0 24 24">
                    <circle cx="12" cy="12" r="3" />
                    <path
                        d="M19.4 15a1.65 1.65 0 00.33 1.82l.06.06a2 2 0 010 2.83 2 2 0 01-2.83 0l-.06-.06a1.65 1.65 0 00-1.82-.33 1.65 1.65 0 00-1 1.51V21a2 2 0 01-4 0v-.09A1.65 1.65 0 009 19.4a1.65 1.65 0 00-1.82.33l-.06.06a2 2 0 01-2.83-2.83l.06-.06A1.65 1.65 0 004.68 15a1.65 1.65 0 00-1.51-1H3a2 2 0 010-4h.09A1.65 1.65 0 004.6 9a1.65 1.65 0 00-.33-1.82l-.06-.06a2 2 0 012.83-2.83l.06.06A1.65 1.65 0 009 4.68a1.65 1.65 0 001-1.51V3a2 2 0 014 0v.09a1.65 1.65 0 001 1.51 1.65 1.65 0 001.82-.33l.06-.06a2 2 0 012.83 2.83l-.06.06A1.65 1.65 0 0019.4 9a1.65 1.65 0 001.51 1H21a2 2 0 010 4h-.09a1.65 1.65 0 00-1.51 1z" />
                </svg>
                Pengaturan Jam
            </a>

            <button onclick="toggleGen()" class="btn btn-indigo">
                <svg viewBox="0 0 24 24">
                    <polygon points="5 3 19 12 5 21 5 3" />
                </svg>
                Generate dari Pembelajaran
            </button>
        </div>

        {{-- ── Alerts ── --}}
        @if (session('success'))
            <div class="alert alert-green no-print">
                <svg viewBox="0 0 24 24">
                    <path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                {{ session('success') }}
            </div>
        @endif
        @if (session('error'))
            <div class="alert alert-red no-print">
                <svg viewBox="0 0 24 24">
                    <circle cx="12" cy="12" r="10" />
                    <line x1="12" y1="8" x2="12" y2="12" />
                    <line x1="12" y1="16" x2="12.01" y2="16" />
                </svg>
                {{ session('error') }}
            </div>
        @endif
        @if ($errors->any())
            <div class="alert alert-red no-print">
                <svg viewBox="0 0 24 24">
                    <circle cx="12" cy="12" r="10" />
                </svg>
                <ul style="list-style:disc;padding-left:16px;margin:0">
                    @foreach ($errors->all() as $e)
                        <li>{{ $e }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- ── Panel Generate ── --}}
        <div id="genPanel" class="gen-panel no-print" style="display:none">
            <div class="gen-hd">
                <svg style="width:18px;height:18px;color:#93c5fd;flex-shrink:0" fill="none" stroke="currentColor"
                    viewBox="0 0 24 24" stroke-width="1.8">
                    <rect x="3" y="4" width="18" height="18" rx="2" />
                    <line x1="16" y1="2" x2="16" y2="6" />
                    <line x1="8" y1="2" x2="8" y2="6" />
                    <line x1="3" y1="10" x2="21" y2="10" />
                </svg>
                <div>
                    <p class="gen-hd-title">Generate Jadwal Otomatis dari Data Pembelajaran</p>
                    <p class="gen-hd-sub">
                        {{ $tahun }}/{{ $tahun + 1 }} — Semester {{ ucfirst($semester) }}
                        &middot; Jam diambil dari tabel jam_pelajarans
                    </p>
                </div>
                <button type="button" onclick="toggleGen()"
                    style="margin-left:auto;background:none;border:none;cursor:pointer;color:#94a3b8;line-height:0">
                    <svg style="width:18px;height:18px" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                        stroke-width="2">
                        <line x1="18" y1="6" x2="6" y2="18" />
                        <line x1="6" y1="6" x2="18" y2="18" />
                    </svg>
                </button>
            </div>
            <div class="gen-body">
                @php $totalP = $kelasList->sum(fn($k) => ($pembelajaranPerKelas[$k->id] ?? collect())->count()); @endphp
                <p>✅ Distribusi otomatis — tidak ada guru mengajar dobel di waktu yang sama.</p>
                <p>✅ Slot istirahat (<code>is_istirahat = true</code>) otomatis dilewati.</p>
                <p>✅ Jadwal lama periode ini akan <strong>dihapus</strong> sebelum generate baru.</p>
                <p>✅ Hanya slot yang <strong>aktif</strong> di pengaturan jam yang akan digunakan.</p>
                <p style="margin-top:8px">
                    Ditemukan <strong style="color:#4338ca">{{ $totalP }} data pembelajaran</strong>
                    dari <strong style="color:#4338ca">{{ $kelasList->count() }} kelas</strong> untuk periode ini.
                </p>
            </div>
            <div class="gen-ft">
                <form action="{{ route('jadwal-kelas.reset') }}" method="POST"
                    onsubmit="return confirm('Reset semua jadwal kelas {{ $tahun }}/{{ $tahun + 1 }} semester {{ $semester }}?\nTindakan ini tidak dapat dibatalkan.')">
                    @csrf
                    <input type="hidden" name="tahun" value="{{ $tahun }}">
                    <input type="hidden" name="semester" value="{{ $semester }}">
                    <button type="submit" class="btn btn-red">Reset Jadwal</button>
                </form>
                <form action="{{ route('jadwal-kelas.generate') }}" method="POST">
                    @csrf
                    <input type="hidden" name="tahun" value="{{ $tahun }}">
                    <input type="hidden" name="semester" value="{{ $semester }}">
                    <button type="submit" class="btn btn-indigo">
                        <svg viewBox="0 0 24 24">
                            <polygon points="5 3 19 12 5 21 5 3" />
                        </svg>
                        Generate Sekarang
                    </button>
                </form>
            </div>
        </div>

        {{-- ── Nav Pills ── --}}
        <nav class="jk-nav no-print">
            @foreach ($kelasList as $kelas)
                <a href="#kelas-{{ $kelas->id }}" class="jk-pill">{{ $kelas->nama_kelas }}</a>
            @endforeach
        </nav>

        {{-- ── Per-Kelas Sections ── --}}
        @php
            $warna = ['#2563eb', '#0d9488', '#7c3aed', '#ea580c', '#16a34a', '#d97706', '#e11d48', '#475569'];
            $today = now()->locale('id')->isoFormat('dddd');
        @endphp

        @forelse($kelasList as $kelas)
            @php
                $pList = $pembelajaranPerKelas[$kelas->id] ?? collect();
                $totalSlot = count($hariList) * count($jamPelajarans);
                $filled = collect($grid[$kelas->id] ?? [])
                    ->flatten()
                    ->filter()
                    ->count();
                $pct = $totalSlot > 0 ? round(($filled / $totalSlot) * 100) : 0;
            @endphp

            <div class="kelas-section" id="kelas-{{ $kelas->id }}">

                {{-- Header --}}
                <div class="kelas-header">
                    <div style="display:flex;align-items:center;gap:10px">
                        <span class="kelas-badge">Kelas</span>
                        <div>
                            <div class="kelas-name">{{ $kelas->nama_kelas }}</div>
                            <div class="kelas-sub">
                                {{ $pList->count() }} mata pelajaran &middot; {{ $filled }} / {{ $totalSlot }}
                                slot terisi
                            </div>
                        </div>
                    </div>
                    <div style="display:flex;align-items:center;gap:8px" class="no-print">
                        <a href="{{ route('jadwal-kelas.export-excel', $kelas->id) }}?tahun={{ $tahun }}&semester={{ $semester }}"
                            class="btn-export">
                            <svg viewBox="0 0 24 24">
                                <path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z" />
                                <polyline points="14 2 14 8 20 8" />
                                <line x1="8" y1="13" x2="16" y2="13" />
                                <line x1="8" y1="17" x2="16" y2="17" />
                            </svg>
                            Export Excel
                        </a>
                        <a href="{{ route('jadwal-kelas.export-pdf', $kelas->id) }}?tahun={{ $tahun }}&semester={{ $semester }}"
                            class="btn-export" style="background:rgba(239,68,68,.15);border-color:rgba(239,68,68,.3);">
                            <svg viewBox="0 0 24 24">
                                <path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z" />
                                <polyline points="14 2 14 8 20 8" />
                                <line x1="8" y1="13" x2="16" y2="13" />
                                <line x1="8" y1="17" x2="16" y2="17" />
                            </svg>
                            Export PDF
                        </a>
                    </div>
                </div>

                {{-- Progress bar --}}
                <div class="kelas-progress-wrap">
                    <div class="progress-bg">
                        <div class="progress-fill" style="width:{{ $pct }}%"></div>
                    </div>
                    <span class="progress-lbl">{{ $pct }}% terisi</span>
                </div>

                {{-- Tabel jadwal --}}
                <div class="jadwal-wrap">
                    <table class="jadwal-table">
                        <thead>
                            <tr>
                                <th class="th-jam">Jam</th>
                                @foreach ($hariList as $hari)
                                    @php $isToday = strtolower($hari) === strtolower($today); @endphp
                                    <th class="{{ $isToday ? 'th-today' : '' }}">{{ $hari }}</th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($jamPelajarans as $jam)
                                @php
                                    $jamLabel =
                                        'JP ' .
                                        $jam->ke .
                                        ' ' .
                                        substr($jam->jam_mulai, 0, 5) .
                                        '-' .
                                        substr($jam->jam_selesai, 0, 5);
                                @endphp
                                <tr>
                                    <td class="td-jam">
                                        <p
                                            style="font-family:'JetBrains Mono',monospace;font-size:11px;font-weight:700;color:#475569">
                                            JP {{ $jam->ke }}
                                        </p>
                                        <p style="font-size:11px;color:#9ca3af;margin-top:2px">
                                            {{ substr($jam->jam_mulai, 0, 5) }}-{{ substr($jam->jam_selesai, 0, 5) }}
                                        </p>
                                    </td>
                                    @foreach ($hariList as $hari)
                                        @php
                                            $isAktifHari = $jamHariSettings[$hari][$jam->id] ?? true;
                                            $isToday = strtolower($hari) === strtolower($today);
                                            $slot = $grid[$kelas->id][$hari][$jam->id] ?? null;
                                            $mapelIdx = 0;
                                            if ($slot) {
                                                $idx = $pList->search(
                                                    fn($p) => $p->mata_pelajaran_id === $slot->mata_pelajaran_id,
                                                );
                                                $mapelIdx = $idx === false ? 0 : $idx;
                                            }
                                        @endphp

                                        @if (!$isAktifHari)
                                            {{-- Slot nonaktif --}}
                                            <td class="td-nonaktif">—</td>
                                        @else
                                            <td class="{{ $isToday ? 'td-today' : '' }}">
                                                @if ($slot && $slot->guru && $slot->mataPelajaran)
                                                    <div class="slot-wrap">
                                                        <div class="slot-card gc-{{ $mapelIdx % 8 }}">
                                                            <p class="sc-mapel">
                                                                {{ Str::limit($slot->mataPelajaran->nama ?? '-', 24) }}</p>
                                                            <p class="sc-guru">
                                                                {{ Str::limit($slot->guru->nama ?? '-', 22) }}</p>
                                                            <form action="{{ route('jadwal-kelas.destroy', $slot->id) }}"
                                                                method="POST" class="no-print"
                                                                onsubmit="return confirm('Hapus slot ini?')">
                                                                @csrf @method('DELETE')
                                                                <button type="submit" class="sc-del"
                                                                    title="Hapus">✕</button>
                                                            </form>
                                                        </div>
                                                    </div>
                                                @else
                                                    <div class="slot-empty">
                                                        <button type="button" class="btn-add no-print"
                                                            data-kelas-id="{{ $kelas->id }}"
                                                            data-kelas-nama="{{ addslashes($kelas->nama_kelas) }}"
                                                            data-hari="{{ $hari }}"
                                                            data-jam-id="{{ $jam->id }}"
                                                            data-jam-label="{{ $jamLabel }}"
                                                            data-tahun="{{ $tahun }}"
                                                            data-semester="{{ $semester }}"
                                                            title="Tambah jadwal di slot ini">+</button>
                                                    </div>
                                                @endif
                                            </td>
                                        @endif
                                    @endforeach
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                {{-- Legend mapel --}}
                @if ($pList->isNotEmpty())
                    <div class="kelas-legend no-print">
                        <span class="legend-lbl">Mapel:</span>
                        @foreach ($pList as $i => $p)
                            <span class="legend-item" style="color:{{ $warna[$i % 8] }}">
                                <span class="legend-dot" style="background:{{ $warna[$i % 8] }}"></span>
                                {{ $p->mataPelajaran->nama ?? '-' }}
                                <span style="color:#9ca3af;font-weight:400">({{ $p->guru->nama ?? '-' }})</span>
                            </span>
                        @endforeach
                    </div>
                @endif

            </div>{{-- /kelas-section --}}

        @empty
            <div style="text-align:center;padding:80px 20px;background:#fff;border-radius:20px;border:1.5px solid #e0e7ff">
                <svg style="width:48px;height:48px;margin:0 auto 12px;color:#c7d2fe;display:block" fill="none"
                    stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.2">
                    <rect x="3" y="4" width="18" height="18" rx="2" />
                    <line x1="16" y1="2" x2="16" y2="6" />
                    <line x1="8" y1="2" x2="8" y2="6" />
                    <line x1="3" y1="10" x2="21" y2="10" />
                </svg>
                <p style="font-weight:700;color:#4b5563">Belum ada data kelas.</p>
                <p style="font-size:.8rem;color:#9ca3af;margin-top:4px">Tambahkan kelas terlebih dahulu di menu master
                    data.</p>
            </div>
        @endforelse

    </div>

    {{-- ── Modal Assign Manual ── --}}
    <div id="modalAssign" class="modal-overlay no-print" onclick="if(event.target===this)closeModal()">
        <div class="modal-box">
            <div class="modal-hd">
                <div>
                    <div class="modal-hd-title">Assign Jadwal Manual</div>
                    <div class="modal-hd-sub" id="modalSub">—</div>
                </div>
                <button class="modal-close" onclick="closeModal()">✕</button>
            </div>

            <form action="{{ route('jadwal-kelas.store') }}" method="POST">
                @csrf
                <input type="hidden" name="kelas_id" id="m_kelas_id">
                <input type="hidden" name="jam_pelajaran_id" id="m_jam_id">
                <input type="hidden" name="hari" id="m_hari">
                <input type="hidden" name="semester" id="m_semester">
                <input type="hidden" name="tahun_ajaran" id="m_tahun">

                <div class="modal-body">
                    <div class="info-chip" id="modalChip">
                        <svg style="width:11px;height:11px;stroke:currentColor;fill:none;stroke-width:2"
                            viewBox="0 0 24 24">
                            <path d="M8 6h13M8 12h13M8 18h13M3 6h.01M3 12h.01M3 18h.01" />
                        </svg>
                        <span id="modalChipText">—</span>
                    </div>
                    <div>
                        <label class="f-label">Pilih Mata Pelajaran &amp; Guru</label>
                        <select name="pembelajaran_id" id="m_pembelajaran" class="f-select" required>
                            <option value="">— Pilih —</option>
                        </select>
                        <p style="font-size:.68rem;color:#9ca3af;margin-top:5px">
                            Hanya menampilkan pembelajaran yang sudah terdaftar untuk kelas ini.
                        </p>
                    </div>
                </div>

                <div class="modal-ft">
                    <button type="button" class="btn-cancel-modal" onclick="closeModal()">Batal</button>
                    <button type="submit" class="btn-save">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    @php
        $pPerKelasData = $kelasList
            ->mapWithKeys(
                fn($k) => [
                    $k->id => ($pembelajaranPerKelas[$k->id] ?? collect())
                        ->map(
                            fn($p) => [
                                'id' => $p->id,
                                'mapel' => $p->mataPelajaran->nama ?? '-',
                                'guru' => $p->guru->nama ?? '-',
                            ],
                        )
                        ->values(),
                ],
            )
            ->toJson();
    @endphp

    <script>
        const pPerKelas = {!! $pPerKelasData !!};

        /* ── Panel Generate ── */
        function toggleGen() {
            const p = document.getElementById('genPanel');
            const show = p.style.display === 'none' || !p.style.display;
            p.style.display = show ? 'block' : 'none';
            if (show) p.scrollIntoView({
                behavior: 'smooth',
                block: 'nearest'
            });
        }

        /* ── Modal Assign ── */
        document.addEventListener('click', function(e) {
            const btn = e.target.closest('.btn-add');
            if (!btn) return;
            openModal(
                btn.dataset.kelasId,
                btn.dataset.kelasNama,
                btn.dataset.hari,
                btn.dataset.jamId,
                btn.dataset.jamLabel,
                btn.dataset.tahun,
                btn.dataset.semester
            );
        });

        function openModal(kelasId, kelasNama, hari, jamId, jamLabel, tahun, semester) {
            document.getElementById('m_kelas_id').value = kelasId;
            document.getElementById('m_jam_id').value = jamId;
            document.getElementById('m_hari').value = hari;
            document.getElementById('m_semester').value = semester;
            document.getElementById('m_tahun').value = tahun;

            document.getElementById('modalSub').textContent = kelasNama + ' — ' + hari + ' ' + jamLabel;
            document.getElementById('modalChipText').textContent = 'Kelas ' + kelasNama + ' · ' + hari + ' · ' + jamLabel;

            const sel = document.getElementById('m_pembelajaran');
            const list = pPerKelas[kelasId] || [];
            sel.innerHTML = '<option value="">— Pilih mata pelajaran —</option>';
            if (!list.length) {
                sel.innerHTML += '<option disabled>Tidak ada pembelajaran terdaftar untuk kelas ini</option>';
            } else {
                list.forEach(p => {
                    sel.innerHTML += `<option value="${p.id}">${p.mapel} — ${p.guru}</option>`;
                });
            }

            document.getElementById('modalAssign').classList.add('show');
        }

        function closeModal() {
            document.getElementById('modalAssign').classList.remove('show');
        }

        /* ── Smooth scroll + active pill ── */
        document.querySelectorAll('.jk-pill').forEach(pill => {
            pill.addEventListener('click', function(e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            });
        });

        const sections = document.querySelectorAll('.kelas-section');
        const pills = document.querySelectorAll('.jk-pill');
        const observer = new IntersectionObserver(entries => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    pills.forEach(p => p.classList.remove('active'));
                    const active = document.querySelector(`.jk-pill[href="#${entry.target.id}"]`);
                    if (active) active.classList.add('active');
                }
            });
        }, {
            threshold: 0.25
        });
        sections.forEach(s => observer.observe(s));
    </script>
@endsection
