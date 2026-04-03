@extends('Layouts.app')

@section('title', 'Pembelajaran')

@section('content')
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');

        *,
        *::before,
        *::after {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        :root {
            --indigo: #6366f1;
            --indigo-d: #4338ca;
            --indigo-l: #eef2ff;
            --blue: #3b82f6;
            --ink: #1e1b4b;
            --ink-2: #4b5563;
            --ink-3: #9ca3af;
            --surface: #f0f4ff;
            --white: #fff;
            --border: #e0e7ff;
            --emerald: #10b981;
            --amber: #f59e0b;
            --red: #ef4444;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: var(--surface);
            color: var(--ink);
        }

        /* ── Page ── */
        .page {
            min-height: 100vh;
            padding: 28px 28px 56px;
        }

        /* ── Header ── */
        .page-header {
            margin-bottom: 28px;
        }

        .page-eyebrow {
            font-size: .68rem;
            font-weight: 700;
            letter-spacing: .14em;
            text-transform: uppercase;
            color: var(--indigo);
            margin-bottom: 6px;
        }

        .page-title {
            font-size: 2.1rem;
            font-weight: 800;
            color: var(--ink);
            line-height: 1.1;
            margin-bottom: 10px;
        }

        .page-title-bar {
            width: 48px;
            height: 4px;
            background: linear-gradient(90deg, #6366f1, #3b82f6);
            border-radius: 4px;
        }

        /* ── Stat cards ── */
        .stat-row {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 14px;
            margin-bottom: 24px;
        }

        .stat-card {
            background: var(--white);
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 18px 20px;
            position: relative;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(99, 102, 241, .06);
            transition: transform .2s, box-shadow .2s;
        }

        .stat-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(99, 102, 241, .12);
        }

        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
        }

        .sc-1::before {
            background: linear-gradient(90deg, #6366f1, #818cf8);
        }

        .sc-2::before {
            background: linear-gradient(90deg, #3b82f6, #60a5fa);
        }

        .sc-3::before {
            background: linear-gradient(90deg, #10b981, #34d399);
        }

        .sc-4::before {
            background: linear-gradient(90deg, #f59e0b, #fbbf24);
        }

        .stat-icon {
            width: 38px;
            height: 38px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 12px;
        }

        .sc-1 .stat-icon {
            background: #eef2ff;
            color: #6366f1;
        }

        .sc-2 .stat-icon {
            background: #eff6ff;
            color: #3b82f6;
        }

        .sc-3 .stat-icon {
            background: #ecfdf5;
            color: #10b981;
        }

        .sc-4 .stat-icon {
            background: #fffbeb;
            color: #f59e0b;
        }

        .stat-icon svg {
            width: 18px;
            height: 18px;
            stroke: currentColor;
            fill: none;
            stroke-width: 2;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .stat-label {
            font-size: .67rem;
            font-weight: 700;
            letter-spacing: .06em;
            text-transform: uppercase;
            color: var(--ink-3);
            margin-bottom: 3px;
        }

        .stat-value {
            font-size: 1.8rem;
            font-weight: 800;
            color: var(--ink);
            line-height: 1;
        }

        .stat-sub {
            font-size: .7rem;
            color: var(--ink-3);
            margin-top: 4px;
        }

        /* ── Main card ── */
        .main-card {
            background: var(--white);
            border: 1px solid var(--border);
            border-radius: 20px;
            box-shadow: 0 2px 8px rgba(99, 102, 241, .06);
            overflow: hidden;
        }

        /* ── Toolbar ── */
        .toolbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
            padding: 16px 22px;
            border-bottom: 1px solid #f3f4f6;
        }

        .toolbar-left {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }

        .toolbar-right {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
        }

        .toolbar-title {
            font-size: .95rem;
            font-weight: 800;
            color: var(--ink);
        }

        .filter-select {
            padding: 8px 12px;
            border: 1.5px solid var(--border);
            border-radius: 10px;
            font-size: .8rem;
            font-family: inherit;
            color: var(--ink);
            background: #f9fafb;
            outline: none;
            cursor: pointer;
            transition: border-color .2s;
        }

        .filter-select:focus {
            border-color: var(--indigo);
        }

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

        .btn-primary {
            background: linear-gradient(135deg, #6366f1, #3b82f6);
            color: white;
            box-shadow: 0 4px 12px rgba(99, 102, 241, .3);
        }

        .btn-primary:hover {
            transform: translateY(-1px);
            box-shadow: 0 6px 18px rgba(99, 102, 241, .4);
        }

        .btn-success {
            background: linear-gradient(135deg, #10b981, #059669);
            color: white;
            box-shadow: 0 4px 12px rgba(16, 185, 129, .25);
        }

        .btn-success:hover {
            transform: translateY(-1px);
            box-shadow: 0 6px 18px rgba(16, 185, 129, .35);
        }

        /* ── Search ── */
        .search-wrap {
            position: relative;
        }

        .search-wrap svg {
            position: absolute;
            left: 11px;
            top: 50%;
            transform: translateY(-50%);
            width: 14px;
            height: 14px;
            stroke: var(--ink-3);
            fill: none;
            stroke-width: 2;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .search-input {
            padding: 8px 14px 8px 32px;
            border: 1.5px solid var(--border);
            border-radius: 10px;
            font-size: .8rem;
            font-family: inherit;
            color: var(--ink);
            background: #f9fafb;
            outline: none;
            width: 200px;
            transition: border-color .2s, box-shadow .2s;
        }

        .search-input:focus {
            border-color: var(--indigo);
            box-shadow: 0 0 0 3px rgba(99, 102, 241, .1);
        }

        /* ── Table ── */
        .table-wrap {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        thead tr {
            background: #f9fafb;
        }

        th {
            font-size: .67rem;
            font-weight: 700;
            letter-spacing: .07em;
            text-transform: uppercase;
            color: var(--ink-3);
            padding: 11px 16px;
            text-align: left;
            border-bottom: 1px solid #f3f4f6;
            white-space: nowrap;
        }

        td {
            padding: 13px 16px;
            font-size: .82rem;
            color: var(--ink-2);
            border-bottom: 1px solid #f9fafb;
            vertical-align: middle;
        }

        tbody tr:last-child td {
            border-bottom: none;
        }

        tbody tr {
            transition: background .15s;
        }

        tbody tr:hover td {
            background: #f9fafb;
        }

        .badge {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 3px 10px;
            border-radius: 20px;
            font-size: .68rem;
            font-weight: 700;
        }

        .badge-kelas {
            background: #eef2ff;
            color: #4338ca;
        }

        .badge-ganjil {
            background: #eff6ff;
            color: #1d4ed8;
        }

        .badge-genap {
            background: #ecfdf5;
            color: #065f46;
        }

        .cell-mapel {
            font-weight: 600;
            color: var(--ink);
            font-size: .84rem;
        }

        .cell-guru {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .guru-avatar {
            width: 28px;
            height: 28px;
            border-radius: 50%;
            background: linear-gradient(135deg, #6366f1, #3b82f6);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: .68rem;
            font-weight: 800;
            color: white;
            flex-shrink: 0;
        }

        .action-link {
            font-size: .75rem;
            font-weight: 600;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 3px;
            transition: opacity .15s;
        }

        .action-link:hover {
            opacity: .7;
        }

        .action-edit {
            color: var(--amber);
        }

        .action-del {
            color: var(--red);
        }

        /* ── Table footer ── */
        .table-footer {
            padding: 12px 20px;
            border-top: 1px solid #f3f4f6;
            background: #fafafa;
            display: flex;
            align-items: center;
            justify-content: space-between;
            font-size: .72rem;
            color: var(--ink-3);
        }

        /* ── Modal ── */
        .modal-overlay {
            display: none;
            position: fixed;
            inset: 0;
            z-index: 100;
            align-items: center;
            justify-content: center;
            background: rgba(15, 23, 42, .5);
            backdrop-filter: blur(6px);
        }

        .modal-overlay.show {
            display: flex;
        }

        .modal-box {
            background: white;
            border-radius: 22px;
            width: 100%;
            max-width: 760px;
            margin: 16px;
            box-shadow: 0 32px 80px rgba(0, 0, 0, .2);
            overflow: hidden;
            animation: mIn .3s cubic-bezier(.16, 1, .3, 1);
        }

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

        .modal-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 18px 24px;
            border-bottom: 1px solid #f3f4f6;
            background: linear-gradient(135deg, #1e1b4b, #312e81);
        }

        .modal-title {
            font-size: .95rem;
            font-weight: 800;
            color: white;
        }

        .modal-sub {
            font-size: .72rem;
            color: rgba(255, 255, 255, .55);
            margin-top: 2px;
        }

        .modal-close {
            width: 30px;
            height: 30px;
            border-radius: 8px;
            border: 1px solid rgba(255, 255, 255, .2);
            background: rgba(255, 255, 255, .1);
            color: white;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
            transition: background .2s;
        }

        .modal-close:hover {
            background: rgba(239, 68, 68, .3);
        }

        .modal-body {
            padding: 20px 24px;
            max-height: 65vh;
            overflow-y: auto;
        }

        .modal-footer {
            padding: 14px 24px 20px;
            border-top: 1px solid #f3f4f6;
            display: flex;
            justify-content: flex-end;
            gap: 10px;
        }

        /* ── Filter row dalam modal ── */
        .filter-row {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 12px;
            margin-bottom: 20px;
            padding: 16px;
            background: #f8faff;
            border-radius: 14px;
            border: 1px solid var(--border);
        }

        .filter-row label {
            font-size: .72rem;
            font-weight: 700;
            color: var(--ink-3);
            letter-spacing: .06em;
            text-transform: uppercase;
            display: block;
            margin-bottom: 5px;
        }

        .filter-row select,
        .filter-row input {
            width: 100%;
            padding: 9px 12px;
            border: 1.5px solid var(--border);
            border-radius: 9px;
            font-size: .82rem;
            font-family: inherit;
            color: var(--ink);
            background: white;
            outline: none;
            transition: border-color .2s;
        }

        .filter-row select:focus,
        .filter-row input:focus {
            border-color: var(--indigo);
            box-shadow: 0 0 0 3px rgba(99, 102, 241, .1);
        }

        /* ── Stat chips ── */
        .chip-row {
            display: flex;
            gap: 10px;
            margin-bottom: 16px;
            flex-wrap: wrap;
        }

        .chip {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 14px;
            border-radius: 20px;
            font-size: .75rem;
            font-weight: 700;
        }

        .chip-total {
            background: #eef2ff;
            color: #4338ca;
        }

        .chip-mapel {
            background: #eff6ff;
            color: #1d4ed8;
        }

        .chip-filled {
            background: #ecfdf5;
            color: #065f46;
        }

        .chip-empty {
            background: #fff7ed;
            color: #92400e;
        }

        /* ── Accordion ── */
        .kelas-card {
            border: 1.5px solid var(--border);
            border-radius: 14px;
            overflow: hidden;
            margin-bottom: 12px;
        }

        .kelas-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 12px 16px;
            background: var(--indigo-l);
            cursor: pointer;
            transition: background .15s;
            user-select: none;
        }

        .kelas-head:hover {
            background: #e0e7ff;
        }

        .kelas-head.open {
            background: linear-gradient(135deg, #4338ca, #3b82f6);
        }

        .kelas-head.open .kelas-name {
            color: white;
        }

        .kelas-head.open .kelas-ct {
            background: rgba(255, 255, 255, .2);
            color: white;
        }

        .kelas-head.open .kelas-chevron {
            stroke: white;
            transform: rotate(180deg);
        }

        .kelas-name {
            font-size: .86rem;
            font-weight: 800;
            color: var(--indigo-d);
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .kelas-name svg {
            width: 14px;
            height: 14px;
        }

        .kelas-ct {
            font-size: .66rem;
            font-weight: 700;
            background: rgba(99, 102, 241, .12);
            color: var(--indigo);
            padding: 2px 9px;
            border-radius: 20px;
        }

        .kelas-chevron {
            width: 15px;
            height: 15px;
            stroke: var(--indigo);
            fill: none;
            stroke-width: 2.5;
            transition: transform .2s, stroke .2s;
        }

        .kelas-body {
            display: none;
        }

        .kelas-body.open {
            display: block;
        }

        .mapel-row {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 10px 16px;
            border-top: 1px solid #f3f4f6;
            transition: background .15s;
        }

        .mapel-row:hover {
            background: #fafafe;
        }

        .mapel-dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: #c7d2fe;
            flex-shrink: 0;
            transition: background .15s;
        }

        .mapel-row:hover .mapel-dot {
            background: var(--indigo);
        }

        .mapel-name {
            flex: 1;
            font-size: .82rem;
            font-weight: 600;
            color: var(--ink);
        }

        .guru-sel {
            width: 210px;
            flex-shrink: 0;
            padding: 7px 10px;
            border: 1.5px solid #e5e7eb;
            border-radius: 8px;
            font-size: .79rem;
            font-family: inherit;
            background: #f9fafb;
            outline: none;
            color: var(--ink-2);
            transition: border-color .2s, box-shadow .2s;
        }

        .guru-sel:focus {
            border-color: var(--indigo);
            box-shadow: 0 0 0 3px rgba(99, 102, 241, .1);
        }

        .guru-sel.picked {
            border-color: #10b981;
            background: #f0fdf4;
            color: #065f46;
            font-weight: 600;
        }

        .btn-cancel {
            padding: 8px 18px;
            border-radius: 10px;
            border: 1.5px solid var(--border);
            background: white;
            font-size: .8rem;
            font-weight: 600;
            color: var(--ink-2);
            cursor: pointer;
            transition: background .15s;
            font-family: inherit;
        }

        .btn-cancel:hover {
            background: #f9fafb;
        }

        .btn-save {
            padding: 9px 22px;
            border-radius: 10px;
            border: none;
            background: linear-gradient(135deg, #10b981, #059669);
            font-size: .8rem;
            font-weight: 700;
            color: white;
            cursor: pointer;
            transition: all .2s;
            font-family: inherit;
            box-shadow: 0 4px 12px rgba(16, 185, 129, .3);
        }

        .btn-save:hover {
            transform: translateY(-1px);
            box-shadow: 0 6px 18px rgba(16, 185, 129, .4);
        }

        /* ── Form tambah mapel baru ── */
        .hidden-form {
            display: none !important;
        }

        .form-mapel-baru {
            background: #f8faff;
            border: 1.5px solid var(--border);
            border-radius: 14px;
            padding: 16px;
            margin-bottom: 16px;
        }

        .form-mapel-baru-title {
            font-size: .8rem;
            font-weight: 800;
            color: var(--ink);
            margin-bottom: 12px;
        }

        .form-mapel-baru-inner {
            display: flex;
            gap: 10px;
            align-items: flex-end;
        }

        .form-mapel-baru-inner>div {
            flex: 1;
        }

        .form-mapel-baru-inner label {
            font-size: .72rem;
            font-weight: 700;
            color: var(--ink-3);
            letter-spacing: .06em;
            text-transform: uppercase;
            display: block;
            margin-bottom: 5px;
        }

        .form-mapel-baru-inner input {
            width: 100%;
            padding: 9px 12px;
            border: 1.5px solid var(--border);
            border-radius: 9px;
            font-size: .82rem;
            font-family: inherit;
            color: var(--ink);
            background: white;
            outline: none;
            transition: border-color .2s;
        }

        .form-mapel-baru-inner input:focus {
            border-color: var(--indigo);
            box-shadow: 0 0 0 3px rgba(99, 102, 241, .1);
        }
    </style>

    <div class="page">

        {{-- Header --}}
        <div class="page-header">
            <div class="page-eyebrow">Sistem Informasi Akademik</div>
            <div class="page-title">Pembelajaran</div>
            <div class="page-title-bar"></div>
        </div>

        {{-- Stat Cards --}}
        <div class="stat-row">
            <div class="stat-card sc-1">
                <div class="stat-icon">
                    <svg viewBox="0 0 24 24">
                        <path
                            d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13" />
                    </svg>
                </div>
                <div class="stat-label">Total Pembelajaran</div>
                <div class="stat-value">{{ $totalPembelajaran ?? 0 }}</div>
                <div class="stat-sub">Semester ini</div>
            </div>
            <div class="stat-card sc-2">
                <div class="stat-icon">
                    <svg viewBox="0 0 24 24">
                        <path d="M3 9l9-7 9 7v11a2 2 0 01-2 2H5a2 2 0 01-2-2z" />
                    </svg>
                </div>
                <div class="stat-label">Kelas Aktif</div>
                <div class="stat-value">{{ $totalKelas ?? 0 }}</div>
                <div class="stat-sub">X, XI, XII</div>
            </div>
            <div class="stat-card sc-3">
                <div class="stat-icon">
                    <svg viewBox="0 0 24 24">
                        <path
                            d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                    </svg>
                </div>
                <div class="stat-label">Mata Pelajaran</div>
                <div class="stat-value">{{ $totalMapel ?? 0 }}</div>
                <div class="stat-sub">Terdaftar</div>
            </div>
            <div class="stat-card sc-4">
                <div class="stat-icon">
                    <svg viewBox="0 0 24 24">
                        <path d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                    </svg>
                </div>
                <div class="stat-label">Guru Mengajar</div>
                <div class="stat-value">{{ $totalGuru ?? 0 }}</div>
                <div class="stat-sub">Aktif semester ini</div>
            </div>
        </div>

        {{-- Main Card --}}
        <div class="main-card">

            {{-- Toolbar --}}
            <div class="toolbar">
                <form method="GET" action="{{ route('pembelajaran.index') }}" id="filterForm" style="display:contents;">
                    <div class="toolbar-left">
                        <span class="toolbar-title">Daftar Pembelajaran</span>
                        <select class="filter-select" name="kelas"
                            onchange="document.getElementById('filterForm').submit()">
                            <option value="">Semua Kelas</option>
                            @foreach ($kelasList ?? [] as $kelas)
                                <option value="{{ $kelas->id }}" {{ request('kelas') == $kelas->id ? 'selected' : '' }}>
                                    {{ $kelas->nama_kelas }}
                                </option>
                            @endforeach
                        </select>
                        <select class="filter-select" name="semester"
                            onchange="document.getElementById('filterForm').submit()">
                            <option value="">Semua Semester</option>
                            <option value="ganjil" {{ request('semester') === 'ganjil' ? 'selected' : '' }}>Ganjil</option>
                            <option value="genap" {{ request('semester') === 'genap' ? 'selected' : '' }}>Genap</option>
                        </select>
                    </div>
                </form>

                <div class="toolbar-right">
                    <div class="search-wrap">
                        <svg viewBox="0 0 24 24">
                            <circle cx="11" cy="11" r="8" />
                            <path d="M21 21l-4.35-4.35" />
                        </svg>
                        <input type="text" class="search-input" placeholder="Cari mapel atau guru..." id="searchInput">
                    </div>
                    <button class="btn btn-primary" onclick="document.getElementById('modalBulk').classList.add('show')">
                        <svg viewBox="0 0 24 24">
                            <path d="M4 6h16M4 10h16M4 14h16M4 18h16" />
                        </svg>
                        Isi Semua Mapel
                    </button>
                    <a href="{{ route('pembelajaran.create') }}" class="btn btn-success">
                        <svg viewBox="0 0 24 24">
                            <path d="M12 4v16m8-8H4" />
                        </svg>
                        Tambah
                    </a>
                </div>
            </div>

            {{-- Table --}}
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Kelas</th>
                            <th>Mata Pelajaran</th>
                            <th>Guru Pengampu</th>
                            <th>Semester</th>
                            <th>Tahun Ajaran</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($pembelajaran ?? [] as $index => $item)
                            <tr>
                                <td style="font-weight:700;color:var(--ink-3);">{{ $loop->iteration }}</td>
                                <td><span class="badge badge-kelas">{{ $item->kelas->nama_kelas ?? '-' }}</span></td>
                                <td class="cell-mapel">{{ $item->mataPelajaran->nama ?? '-' }}</td>
                                <td>
                                    <div class="cell-guru">
                                        <div class="guru-avatar">{{ strtoupper(substr($item->guru->nama ?? '?', 0, 1)) }}
                                        </div>
                                        <span>{{ $item->guru->nama ?? '-' }}</span>
                                    </div>
                                </td>
                                <td>
                                    <span class="badge {{ $item->semester === 'Genap' ? 'badge-genap' : 'badge-ganjil' }}">
                                        {{ $item->semester }}
                                    </span>
                                </td>
                                <td style="color:var(--ink-3);font-size:.78rem;">{{ $item->tahun_ajaran }}</td>
                                <td>
                                    <div style="display:flex;gap:12px;">
                                        <a href="{{ route('pembelajaran.edit', $item->id) }}"
                                            class="action-link action-edit">
                                            <svg style="width:13px;height:13px;stroke:currentColor;fill:none;stroke-width:2;"
                                                viewBox="0 0 24 24">
                                                <path d="M11 4H4a2 2 0 00-2 2v14a2 2 0 002 2h14a2 2 0 002-2v-7" />
                                                <path d="M18.5 2.5a2.121 2.121 0 013 3L12 15l-4 1 1-4 9.5-9.5z" />
                                            </svg>
                                            Edit
                                        </a>
                                        <form action="{{ route('pembelajaran.destroy', $item->id) }}" method="POST"
                                            style="display:inline;"
                                            onsubmit="return confirm('Hapus data pembelajaran ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="action-link action-del"
                                                style="background:none;border:none;padding:0;cursor:pointer;">
                                                <svg style="width:13px;height:13px;stroke:currentColor;fill:none;stroke-width:2;"
                                                    viewBox="0 0 24 24">
                                                    <polyline points="3 6 5 6 21 6" />
                                                    <path d="M19 6l-1 14a2 2 0 01-2 2H8a2 2 0 01-2-2L5 6" />
                                                </svg>
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" style="text-align:center;padding:32px;color:var(--ink-3);">
                                    Belum ada data pembelajaran.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="table-footer">
                <span>Total
                    {{ $pembelajaran instanceof \Illuminate\Pagination\LengthAwarePaginator ? $pembelajaran->total() : $pembelajaran->count() ?? 0 }}
                    pembelajaran terdaftar</span>
                <span>Semester {{ request('semester', 'Semua') }} {{ date('Y') }}</span>
            </div>
        </div>
    </div>

    {{-- ══ MODAL ISI SEMUA MAPEL ══ --}}
    <div id="modalBulk" class="modal-overlay" onclick="if(event.target===this)this.classList.remove('show')">
        <div class="modal-box">
            <div class="modal-header">
                <div>
                    <div class="modal-title">Isi Semua Mata Pelajaran</div>
                    <div class="modal-sub">Pilih tingkat → assign guru ke setiap mapel per kelas</div>
                </div>
                <button class="modal-close"
                    onclick="document.getElementById('modalBulk').classList.remove('show')">✕</button>
            </div>

            <div class="modal-body">

                {{-- Filter --}}
                <div class="filter-row">
                    <div>
                        <label>Tingkat *</label>
                        <select id="bulk_tingkat" onchange="loadKelas(this.value)">
                            <option value="">— Pilih —</option>
                            @foreach (['X', 'XI', 'XII'] as $tingkat)
                                <option value="{{ $tingkat }}">{{ $tingkat }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label>Semester</label>
                        <select id="bulk_semester">
                            <option value="Ganjil">Ganjil</option>
                            <option value="Genap">Genap</option>
                        </select>
                    </div>
                    <div>
                        <label>Tahun Ajaran</label>
                        <input type="number" id="bulk_tahun" value="{{ date('Y') }}">
                    </div>
                </div>

                {{-- ══ TOMBOL + FORM TAMBAH MAPEL BARU ══ --}}
                <div style="display:flex;justify-content:flex-end;margin-bottom:12px;">
                    <button class="btn btn-primary" style="font-size:.75rem;padding:7px 14px;"
                        onclick="document.getElementById('formMapelBaru').classList.toggle('hidden-form')">
                        <svg viewBox="0 0 24 24">
                            <path d="M12 4v16m8-8H4" />
                        </svg>
                        Tambah Mapel Baru
                    </button>
                </div>

                <div id="formMapelBaru" class="form-mapel-baru hidden-form">
                    <div class="form-mapel-baru-title">✏️ Tambah Mata Pelajaran Baru</div>
                    <div class="form-mapel-baru-inner">
                        <div>
                            <label>Nama Mata Pelajaran *</label>
                            <input type="text" id="new_mapel_nama" placeholder="cth: Matematika Wajib">
                        </div>
                        <button class="btn-cancel" style="font-size:.76rem;padding:8px 14px;flex-shrink:0;"
                            onclick="document.getElementById('formMapelBaru').classList.add('hidden-form')">
                            Batal
                        </button>
                        <button class="btn-save" style="font-size:.76rem;padding:9px 16px;flex-shrink:0;"
                            onclick="simpanMapelBaru()">
                            Simpan
                        </button>
                    </div>
                </div>
                {{-- ══ END FORM TAMBAH MAPEL BARU ══ --}}

                {{-- Chip stats --}}
                <div class="chip-row" id="chipRow" style="display:none;">
                    <span class="chip chip-total">
                        <svg style="width:12px;height:12px;stroke:currentColor;fill:none;stroke-width:2;"
                            viewBox="0 0 24 24">
                            <path d="M3 9l9-7 9 7v11a2 2 0 01-2 2H5a2 2 0 01-2-2z" />
                        </svg>
                        <span id="chipKelas">0 Kelas</span>
                    </span>
                    <span class="chip chip-mapel">
                        <svg style="width:12px;height:12px;stroke:currentColor;fill:none;stroke-width:2;"
                            viewBox="0 0 24 24">
                            <path d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13" />
                        </svg>
                        <span id="chipMapel">0 Mapel</span>
                    </span>
                    <span class="chip chip-filled">✓ <span id="chipFilled">0</span> Diisi</span>
                    <span class="chip chip-empty">○ <span id="chipEmpty">0</span> Belum</span>
                </div>

                {{-- Accordion content (diisi via JS) --}}
                <div id="accordionContent"></div>

                {{-- Placeholder --}}
                <div id="placeholder" style="text-align:center;padding:36px 20px;color:var(--ink-3);">
                    <svg width="48" height="48" fill="none" stroke="#c7d2fe" viewBox="0 0 24 24"
                        style="display:block;margin:0 auto 12px;stroke-width:1.25;">
                        <path d="M4 6h16M4 10h16M4 14h16M4 18h16" />
                    </svg>
                    <p style="font-size:.84rem;font-weight:500;">Pilih tingkat kelas untuk mulai mengisi</p>
                </div>
            </div>

            <div class="modal-footer">
                <button class="btn-cancel"
                    onclick="document.getElementById('modalBulk').classList.remove('show')">Batal</button>
                <button class="btn-save" id="btnSave" style="display:none;" onclick="simpanBulk()">Simpan
                    Semua</button>
            </div>
        </div>
    </div>

    <script>
        // Data dari Laravel (dipass via controller)
        const guruData = @json($guruList ?? []);
        const kelasData = @json($kelasByTingkat ?? []);
        const mapelData = @json($mapelList ?? []);

        function loadKelas(tingkat) {
            const ph = document.getElementById('placeholder');
            const acc = document.getElementById('accordionContent');
            const cr = document.getElementById('chipRow');
            const btn = document.getElementById('btnSave');

            if (!tingkat) {
                ph.style.display = 'block';
                acc.innerHTML = '';
                cr.style.display = 'none';
                btn.style.display = 'none';
                return;
            }

            ph.style.display = 'none';
            cr.style.display = 'flex';
            btn.style.display = 'inline-block';

            const kelas = kelasData[tingkat] || [];
            document.getElementById('chipKelas').textContent = kelas.length + ' Kelas';
            document.getElementById('chipMapel').textContent = mapelData.length + ' Mapel';
            document.getElementById('chipEmpty').textContent = kelas.length * mapelData.length;
            document.getElementById('chipFilled').textContent = '0';

            const guruOpts = ['<option value="">— Pilih Guru —</option>',
                ...guruData.map(g => `<option value="${g.id}">${g.nama}</option>`)
            ].join('');

            let html = '';
            kelas.forEach((k, ki) => {
                html += `
                <div class="kelas-card">
                  <div class="kelas-head ${ki === 0 ? 'open' : ''}" onclick="toggleAcc(this)">
                    <div class="kelas-name">
                      <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" style="width:14px;height:14px;stroke-width:2;">
                        <path d="M3 9l9-7 9 7v11a2 2 0 01-2 2H5a2 2 0 01-2-2z"/>
                      </svg>
                      ${k.nama_kelas} <span style="font-weight:500;opacity:.75;">— ${k.jurusan ?? ''}</span>
                    </div>
                    <div style="display:flex;align-items:center;gap:8px;">
                      <span class="kelas-ct">${mapelData.length} mapel</span>
                      <svg class="kelas-chevron" viewBox="0 0 24 24"
                        style="${ki === 0 ? 'transform:rotate(180deg);stroke:white' : ''}">
                        <polyline points="6 9 12 15 18 9"/>
                      </svg>
                    </div>
                  </div>
                  <div class="kelas-body ${ki === 0 ? 'open' : ''}">
                    ${mapelData.map(m => `
                                <div class="mapel-row" id="mapel-row-${m.id}">
                                    <span class="mapel-dot"></span>
                                    <span class="mapel-name">${m.nama_mapel ?? m.nama}</span>
                                    <select class="guru-sel bulk-sel"
                                    data-kelas-id="${k.id}"
                                    data-mapel-id="${m.id}"
                                    onchange="updateChips();this.classList.toggle('picked',this.value!='')">
                                    ${guruOpts}
                                    </select>
                                    <button onclick="hapusMapel(${m.id}, '${m.nama_mapel ?? m.nama}')"
                                    style="flex-shrink:0;width:28px;height:28px;border:none;background:#fee2e2;
                                    color:#ef4444;border-radius:7px;cursor:pointer;display:flex;align-items:center;
                                    justify-content:center;transition:background .15s;"
                                    onmouseover="this.style.background='#fecaca'"
                                    onmouseout="this.style.background='#fee2e2'"
                                    title="Hapus mapel ini">
                                    <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2"
                                        stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                                        <polyline points="3 6 5 6 21 6"/>
                                        <path d="M19 6l-1 14a2 2 0 01-2 2H8a2 2 0 01-2-2L5 6"/>
                                        <path d="M10 11v6M14 11v6"/>
                                    </svg>
                                    </button>
                                </div>`).join('')}
                  </div>
                </div>`;
            });

            acc.innerHTML = html;
        }

        function toggleAcc(head) {
            const body = head.nextElementSibling;
            const isOpen = head.classList.contains('open');
            const chevron = head.querySelector('.kelas-chevron');
            head.classList.toggle('open', !isOpen);
            body.classList.toggle('open', !isOpen);
            if (!isOpen) {
                chevron.style.transform = 'rotate(180deg)';
                chevron.style.stroke = 'white';
            } else {
                chevron.style.transform = '';
                chevron.style.stroke = 'var(--indigo)';
            }
        }

        function updateChips() {
            const sels = document.querySelectorAll('.bulk-sel');
            const filled = [...sels].filter(s => s.value).length;
            document.getElementById('chipFilled').textContent = filled;
            document.getElementById('chipEmpty').textContent = sels.length - filled;
        }

        function simpanBulk() {
            const sels = document.querySelectorAll('.bulk-sel');
            const semester = document.getElementById('bulk_semester').value;
            const tahun = document.getElementById('bulk_tahun').value;

            const payload = [...sels].filter(s => s.value).map(s => ({
                kelas_id: s.dataset.kelasId,
                mata_pelajaran_id: s.dataset.mapelId,
                guru_id: s.value,
                semester,
                tahun_ajaran: tahun,
            }));

            if (!payload.length) {
                alert('Belum ada guru yang dipilih.');
                return;
            }

            fetch('{{ route('pembelajaran.bulk') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    },
                    body: JSON.stringify({
                        rows: payload
                    }),
                })
                .then(r => r.json())
                .then(res => {
                    if (res.success) {
                        document.getElementById('modalBulk').classList.remove('show');
                        window.location.reload();
                    } else {
                        alert(res.message ?? 'Gagal menyimpan.');
                    }
                })
                .catch(() => alert('Terjadi kesalahan. Coba lagi.'));
        }

        function simpanMapelBaru() {
            const nama = document.getElementById('new_mapel_nama').value.trim();

            if (!nama) {
                alert('Nama mata pelajaran wajib diisi.');
                return;
            }

            fetch('{{ route('mapel.store') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify({
                        nama
                    }),
                })
                .then(r => {
                    return r.text().then(text => {
                        if (!r.ok) {
                            throw new Error('Status ' + r.status + ': ' + text.substring(0, 300));
                        }
                        try {
                            return JSON.parse(text);
                        } catch (e) {
                            throw new Error('Response bukan JSON: ' + text.substring(0, 300));
                        }
                    });
                })
                .then(res => {
                    if (res.success) {
                        document.getElementById('formMapelBaru').classList.add('hidden-form');
                        document.getElementById('new_mapel_nama').value = '';
                        mapelData.push(res.mapel);
                        const tingkatAktif = document.getElementById('bulk_tingkat').value;
                        if (tingkatAktif) loadKelas(tingkatAktif);
                        alert(`✅ "${res.mapel.nama}" berhasil ditambahkan!`);
                    } else {
                        alert(res.message ?? 'Gagal menyimpan.');
                    }
                })
                .catch(err => alert('Error detail: ' + err.message));
        }

        function hapusMapel(id, nama) {
            if (!confirm(`Hapus mata pelajaran "${nama}"?\nData pembelajaran terkait juga akan terpengaruh.`)) return;

            fetch(`/mapel/${id}`, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json',
                    },
                })
                .then(r => r.json())
                .then(res => {
                    if (res.success) {
                        // Hapus dari mapelData
                        const idx = mapelData.findIndex(m => m.id == id);
                        if (idx !== -1) mapelData.splice(idx, 1);

                        // Refresh accordion
                        const tingkatAktif = document.getElementById('bulk_tingkat').value;
                        if (tingkatAktif) loadKelas(tingkatAktif);

                        alert(`✅ "${nama}" berhasil dihapus.`);
                    } else {
                        alert(res.message ?? 'Gagal menghapus.');
                    }
                })
                .catch(() => alert('Terjadi kesalahan. Coba lagi.'));
        }
        // Live search
        document.getElementById('searchInput').addEventListener('input', function() {
            const q = this.value.toLowerCase();
            document.querySelectorAll('tbody tr').forEach(tr => {
                tr.style.display = tr.textContent.toLowerCase().includes(q) ? '' : 'none';
            });
        });
    </script>
@endsection
