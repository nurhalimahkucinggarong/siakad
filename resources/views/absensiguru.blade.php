@extends('layouts.app')

@section('title', 'Absensi Guru')

@section('content')
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');

        .abs-wrap {
            font-family: 'Plus Jakarta Sans', sans-serif;
            min-height: 100vh;
            background: #f0f4ff;
            padding: 28px 24px 48px;
        }

        .alert-success {
            background: #ecfdf5;
            border: 1px solid #6ee7b7;
            border-radius: 14px;
            padding: 13px 18px;
            color: #065f46;
            font-size: .82rem;
            font-weight: 600;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .filter-card {
            background: white;
            border: 1px solid #e5e7eb;
            border-radius: 16px;
            padding: 16px 20px;
            margin-bottom: 20px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, .04);
        }

        .filter-label {
            display: block;
            font-size: .68rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .07em;
            color: #9ca3af;
            margin-bottom: 6px;
        }

        .filter-input {
            font-family: 'Plus Jakarta Sans', sans-serif;
            border: 1.5px solid #e5e7eb;
            border-radius: 10px;
            padding: 8px 14px;
            font-size: .82rem;
            font-weight: 500;
            color: #111827;
            background: #f9fafb;
            outline: none;
            transition: border-color .15s, box-shadow .15s;
        }

        .filter-input:focus {
            border-color: #6366f1;
            box-shadow: 0 0 0 3px rgba(99, 102, 241, .1);
            background: white;
        }

        .btn-filter {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            background: linear-gradient(135deg, #6366f1, #3b82f6);
            color: white;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: .82rem;
            font-weight: 700;
            padding: 9px 18px;
            border-radius: 10px;
            border: none;
            cursor: pointer;
            transition: opacity .2s, transform .2s;
            white-space: nowrap;
        }

        .btn-filter:hover {
            opacity: .88;
            transform: translateY(-1px);
        }

        /* Tombol Rekap */
        .btn-rekap {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            background: white;
            color: #6366f1;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: .82rem;
            font-weight: 700;
            padding: 9px 18px;
            border-radius: 10px;
            border: 1.5px solid #c7d2fe;
            cursor: pointer;
            transition: all .2s;
            text-decoration: none;
            white-space: nowrap;
        }

        .btn-rekap:hover {
            background: #eef2ff;
            border-color: #6366f1;
            transform: translateY(-1px);
            box-shadow: 0 4px 10px rgba(99, 102, 241, .15);
        }

        .stat-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(130px, 1fr));
            gap: 14px;
            margin-bottom: 22px;
        }

        .stat-card {
            background: white;
            border-radius: 16px;
            padding: 18px 16px;
            border: 1px solid #e5e7eb;
            box-shadow: 0 2px 8px rgba(0, 0, 0, .05);
            text-align: center;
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
            height: 3px;
        }

        .stat-card.gray::before {
            background: #9ca3af;
        }

        .stat-card.green::before {
            background: linear-gradient(90deg, #10b981, #34d399);
        }

        .stat-card.yellow::before {
            background: linear-gradient(90deg, #f59e0b, #fbbf24);
        }

        .stat-card.blue::before {
            background: linear-gradient(90deg, #6366f1, #3b82f6);
        }

        .stat-card.red::before {
            background: linear-gradient(90deg, #ef4444, #f87171);
        }

        .stat-num {
            font-size: 1.8rem;
            font-weight: 800;
            line-height: 1;
            margin-bottom: 5px;
        }

        .stat-card.gray .stat-num {
            color: #374151;
        }

        .stat-card.green .stat-num {
            color: #059669;
        }

        .stat-card.yellow .stat-num {
            color: #d97706;
        }

        .stat-card.blue .stat-num {
            color: #6366f1;
        }

        .stat-card.red .stat-num {
            color: #dc2626;
        }

        .stat-desc {
            font-size: .72rem;
            color: #9ca3af;
            font-weight: 600;
        }

        .main-card {
            background: white;
            border-radius: 20px;
            border: 1px solid #e5e7eb;
            box-shadow: 0 2px 8px rgba(0, 0, 0, .05);
            overflow: hidden;
        }

        .main-card-head {
            padding: 18px 22px;
            border-bottom: 1px solid #f3f4f6;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 10px;
        }

        .main-card-title {
            font-size: .9rem;
            font-weight: 700;
            color: #1e1b4b;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .main-card-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: linear-gradient(135deg, #6366f1, #3b82f6);
            flex-shrink: 0;
        }

        .main-card-sub {
            font-size: .72rem;
            color: #9ca3af;
            margin-top: 4px;
        }

        .abs-table {
            width: 100%;
            border-collapse: collapse;
        }

        .abs-table th {
            padding: 10px 16px;
            font-size: .68rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .07em;
            color: #9ca3af;
            background: #f9fafb;
            border-bottom: 1px solid #f3f4f6;
            text-align: left;
        }

        .abs-table td {
            padding: 12px 16px;
            border-bottom: 1px solid #f9fafb;
            font-size: .84rem;
            color: #374151;
        }

        .abs-table tbody tr:hover td {
            background: #f5f3ff;
        }

        .abs-table tbody tr:last-child td {
            border-bottom: none;
        }

        .avatar-circle {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: .72rem;
            font-weight: 700;
            flex-shrink: 0;
        }

        .mapel-badge {
            background: #f3f4f6;
            color: #374151;
            font-size: .72rem;
            font-weight: 600;
            padding: 3px 10px;
            border-radius: 20px;
        }

        .status-select {
            font-family: 'Plus Jakarta Sans', sans-serif;
            border: 1.5px solid #e5e7eb;
            border-radius: 8px;
            padding: 6px 10px;
            font-size: .78rem;
            font-weight: 600;
            outline: none;
            cursor: pointer;
            transition: border-color .15s;
        }

        .status-select:focus {
            border-color: #6366f1;
        }

        .status-select:disabled {
            opacity: .5;
            cursor: not-allowed;
        }

        .ket-input {
            font-family: 'Plus Jakarta Sans', sans-serif;
            border: 1.5px solid #e5e7eb;
            border-radius: 8px;
            padding: 6px 10px;
            font-size: .78rem;
            width: 170px;
            outline: none;
            transition: border-color .15s, box-shadow .15s;
            background: #f9fafb;
        }

        .ket-input:focus {
            border-color: #6366f1;
            box-shadow: 0 0 0 3px rgba(99, 102, 241, .1);
            background: white;
        }

        .ket-input:disabled {
            opacity: .5;
            cursor: not-allowed;
        }

        .btn-save {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            background: linear-gradient(135deg, #10b981, #059669);
            color: white;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: .82rem;
            font-weight: 700;
            padding: 10px 22px;
            border-radius: 12px;
            border: none;
            cursor: pointer;
            transition: opacity .2s, transform .2s;
        }

        .btn-save:hover {
            opacity: .88;
            transform: translateY(-1px);
        }

        .badge-diisi {
            font-size: .65rem;
            font-weight: 700;
            padding: 2px 8px;
            border-radius: 10px;
        }

        .badge-admin {
            background: #eef2ff;
            color: #6366f1;
        }

        .badge-guru {
            background: #ecfdf5;
            color: #059669;
        }

        .empty-state {
            text-align: center;
            padding: 56px 16px;
            color: #9ca3af;
        }

        .role-banner {
            background: linear-gradient(135deg, #eef2ff, #e0e7ff);
            border: 1px solid #c7d2fe;
            border-radius: 14px;
            padding: 12px 18px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
            color: #4338ca;
            font-size: .82rem;
            font-weight: 600;
        }
    </style>

    <div class="abs-wrap">

        {{-- Header --}}
        <div class="mb-6">
            <p
                style="font-size:.72rem;font-weight:700;letter-spacing:.12em;text-transform:uppercase;color:#6366f1;margin-bottom:4px;">
                Sistem Informasi Akademik
            </p>
            <h1 style="font-size:1.9rem;font-weight:800;color:#1e1b4b;line-height:1.15;">Absensi Guru</h1>
            <div
                style="width:44px;height:4px;background:linear-gradient(90deg,#6366f1,#3b82f6);border-radius:4px;margin-top:8px;">
            </div>
        </div>

        {{-- Info role guru --}}
        @if ($isGuru)
            <div class="role-banner">
                <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                Anda masuk sebagai <strong>Guru</strong> — hanya dapat mengisi absensi diri sendiri.
            </div>
        @endif

        {{-- Alert --}}
        @if (session('success'))
            <div class="alert-success">
                <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                    stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                {{ session('success') }}
            </div>
        @endif


        <div class="filter-card">
            <form method="GET" action="{{ route('absensi.guru.index') }}"
                style="display:flex;flex-wrap:wrap;gap:16px;align-items:flex-end;">
                <div>
                    <label class="filter-label">Tanggal</label>
                    <input type="date" name="tanggal" value="{{ $tanggal }}" class="filter-input">
                </div>

                <div>
                    <label class="filter-label">Filter Guru</label>
                    <select name="guru_id" class="filter-input">
                        <option value="">Semua Guru</option>
                        @foreach ($allGurus as $g)
                            <option value="{{ $g->id }}" {{ $guru_id == $g->id ? 'selected' : '' }}>
                                {{ $g->nama }}
                            </option>
                        @endforeach
                    </select>

                    @hasanyrole('admin|Kepala Sekolah')
                        {{-- Tombol Rekap --}}
                        <a href="{{ route('absensi.guru.rekap') }}" class="btn-rekap">
                            <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                            📊 Rekap Absensi

                        </a>
                    @endhasanyrole
                    {{-- Tombol Tampilkan --}}
                    <button type="submit" class="btn-filter">
                        <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                            stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                        Tampilkan
                    </button>
            </form>
        </div>
    </div>
    {{-- Stat Cards --}}
    <div class="stat-grid">
        <div class="stat-card gray">
            <div class="stat-num">{{ $stats['total'] }}</div>
            <div class="stat-desc">Total Guru</div>
        </div>
        <div class="stat-card green">
            <div class="stat-num">{{ $stats['Hadir'] }}</div>
            <div class="stat-desc">✅ Hadir</div>
        </div>
        <div class="stat-card yellow">
            <div class="stat-num">{{ $stats['Sakit'] }}</div>
            <div class="stat-desc">🤒 Sakit</div>
        </div>
        <div class="stat-card blue">
            <div class="stat-num">{{ $stats['Izin'] }}</div>
            <div class="stat-desc">📝 Izin</div>
        </div>
        <div class="stat-card red">
            <div class="stat-num">{{ $stats['Alpha'] }}</div>
            <div class="stat-desc">❌ Alpha</div>
        </div>
    </div>

    {{-- Tabel --}}
    <div class="main-card">
        <div class="main-card-head">
            <div>
                <div class="main-card-title">
                    <div class="main-card-dot"></div>
                    Daftar Hadir Guru
                </div>
                <div class="main-card-sub">
                    {{ \Carbon\Carbon::parse($tanggal)->translatedFormat('l, d F Y') }}
                </div>
            </div>
        </div>

        @if ($gurus->isEmpty())
            <div class="empty-state">
                <svg width="48" height="48" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                    stroke-width="1.5">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                </svg>
                <p style="font-weight:700;font-size:.875rem;">Belum ada data guru</p>
                <p style="font-size:.78rem;margin-top:4px;">Tambahkan data guru di menu
                    <a href="{{ route('guru.index') }}" style="color:#6366f1;">Data Guru</a>
                </p>
            </div>
        @else
            <form method="POST" action="{{ route('absensi.guru.store') }}">
                @csrf
                <input type="hidden" name="tanggal" value="{{ $tanggal }}">
                <div style="overflow-x:auto;">
                    <table class="abs-table">
                        <thead>
                            <tr>
                                <th style="width:40px;">#</th>
                                <th>Nama Guru</th>
                                <th>Mata Pelajaran</th>
                                <th>Status</th>
                                <th>Keterangan</th>
                                <th>Diisi Oleh</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($gurus as $i => $guru)
                                @php
                                    $absensi = $guru->absensiHari->first();
                                    $sudahAbsen = !is_null($absensi);
                                    $isKepSek = auth()->user()->hasRole('kepala_sekolah');
                                    $locked = $isKepSek || ($isGuru && $sudahAbsen && $absensi->diisi_oleh === 'admin');
                                @endphp
                                <tr>
                                    <td style="color:#d1d5db;font-weight:700;">{{ $i + 1 }}</td>
                                    <td>
                                        {{-- guru_id hanya dikirim jika tidak locked --}}
                                        @if (!$locked)
                                            <input type="hidden" name="absensi[{{ $i }}][guru_id]"
                                                value="{{ $guru->id }}">
                                        @endif
                                        <div style="display:flex;align-items:center;gap:10px;">
                                            <div class="avatar-circle"
                                                style="background:{{ ['linear-gradient(135deg,#6366f1,#8b5cf6)', 'linear-gradient(135deg,#10b981,#0d9488)', 'linear-gradient(135deg,#f59e0b,#ea580c)', 'linear-gradient(135deg,#3b82f6,#0ea5e9)'][crc32($guru->nama) % 4] }}">
                                                {{ strtoupper(substr($guru->nama, 0, 2)) }}
                                            </div>
                                            <span style="font-weight:600;color:#111827;">{{ $guru->nama }}</span>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="mapel-badge">
                                            {{ \DB::table('pembelajaran')->where('pembelajaran.guru_id', $guru->id)->join('mata_pelajaran', 'pembelajaran.mata_pelajaran_id', '=', 'mata_pelajaran.id')->pluck('mata_pelajaran.nama_mapel')->unique()->join(', ') ?:
                                                '-' }}
                                        </span>
                                    </td>
                                    <td>
                                        {{-- Select tidak dikirim jika locked, jadi tidak ada name-nya --}}
                                        <select {{ !$locked ? 'name=absensi[' . $i . '][status]' : '' }}
                                            onchange="updateStatus(this)" class="status-select"
                                            {{ $locked ? 'disabled' : '' }}>
                                            @foreach (['Hadir', 'Sakit', 'Izin', 'Alpha'] as $st)
                                                <option value="{{ $st }}"
                                                    {{ ($absensi ? $absensi->status : 'Hadir') === $st ? 'selected' : '' }}>
                                                    {{ $st }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </td>
                                    <td>
                                        <input {{ !$locked ? 'name=absensi[' . $i . '][keterangan]' : '' }} type="text"
                                            value="{{ $absensi?->keterangan }}" placeholder="Opsional..."
                                            class="ket-input" {{ $locked ? 'disabled' : '' }}>
                                    </td>
                                    <td>
                                        @if ($sudahAbsen)
                                            <span
                                                class="badge-diisi {{ $absensi->diisi_oleh === 'admin' ? 'badge-admin' : 'badge-guru' }}">
                                                {{ $absensi->diisi_oleh === 'admin' ? '👤 Admin' : '🧑‍🏫 Guru' }}
                                            </span>
                                        @else
                                            <span style="color:#d1d5db;font-size:.75rem;">—</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div style="display:flex;justify-content:flex-end;padding:16px 22px;border-top:1px solid #f3f4f6;">
                    @hasanyrole('admin|guru')
                        <button type="submit" class="btn-save">
                            <svg width="15" height="15" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                            </svg>
                            Simpan Absensi
                        </button>
                    @endhasanyrole
                </div>
            </form>
        @endif
    </div>

    </div>

    @push('scripts')
        <script>
            const statusStyle = {
                Hadir: {
                    bg: '#ecfdf5',
                    color: '#059669',
                    border: '#6ee7b7'
                },
                Sakit: {
                    bg: '#fffbeb',
                    color: '#d97706',
                    border: '#fcd34d'
                },
                Izin: {
                    bg: '#eef2ff',
                    color: '#6366f1',
                    border: '#c7d2fe'
                },
                Alpha: {
                    bg: '#fef2f2',
                    color: '#dc2626',
                    border: '#fca5a5'
                },
            };

            function updateStatus(select) {
                const s = statusStyle[select.value] || {};
                select.style.background = s.bg || '';
                select.style.color = s.color || '';
                select.style.borderColor = s.border || '';
            }
            document.querySelectorAll('.status-select').forEach(updateStatus);
        </script>
    @endpush

@endsection
