@extends('layouts.app')
@section('title', 'Rekap Absensi Siswa')
@section('content')
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=JetBrains+Mono:wght@500&display=swap');

        .abs-wrap {
            font-family: 'Plus Jakarta Sans', sans-serif;
            min-height: 100vh;
            background: #f0f4ff;
            padding: 28px 24px 48px;
        }

        .abs-eyebrow {
            font-size: .72rem;
            font-weight: 700;
            letter-spacing: .12em;
            text-transform: uppercase;
            color: #6366f1;
            margin-bottom: 4px;
        }

        .abs-title {
            font-size: 1.9rem;
            font-weight: 800;
            color: #1e1b4b;
        }

        .abs-bar {
            width: 44px;
            height: 4px;
            background: linear-gradient(90deg, #6366f1, #3b82f6);
            border-radius: 4px;
            margin-top: 8px;
            margin-bottom: 20px;
        }

        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: .8rem;
            font-weight: 600;
            color: #6366f1;
            text-decoration: none;
            margin-bottom: 16px;
        }

        .filter-card {
            background: #fff;
            border: 1px solid #e5e7eb;
            border-radius: 14px;
            padding: 14px 18px;
            margin-bottom: 20px;
            display: flex;
            flex-wrap: wrap;
            gap: 14px;
            align-items: flex-end;
        }

        .f-label {
            display: block;
            font-size: .68rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .07em;
            color: #9ca3af;
            margin-bottom: 5px;
        }

        .f-select {
            font-family: inherit;
            border: 1.5px solid #e5e7eb;
            border-radius: 10px;
            padding: 8px 14px;
            font-size: .82rem;
            color: #111827;
            background: #f9fafb;
            outline: none;
            min-width: 220px;
        }

        .f-select:focus {
            border-color: #6366f1;
        }

        .toolbar {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            margin-bottom: 18px;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 9px 20px;
            border-radius: 50px;
            font-size: .8rem;
            font-weight: 700;
            font-family: inherit;
            cursor: pointer;
            border: none;
            text-decoration: none;
            transition: all .25s;
            box-shadow: 0 2px 8px rgba(0, 0, 0, .08);
        }

        .btn:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 14px rgba(0, 0, 0, .12);
        }

        .btn:active {
            transform: translateY(0);
        }

        .btn-primary {
            background: linear-gradient(135deg, #6366f1, #3b82f6);
            color: #fff;
        }

        .btn-green {
            background: linear-gradient(135deg, #10b981, #0d9488);
            color: #fff;
        }

        .btn-amber {
            background: linear-gradient(135deg, #f59e0b, #ea580c);
            color: #fff;
        }

        .btn-slate {
            background: linear-gradient(135deg, #64748b, #475569);
            color: #fff;
        }

        /* Info card */
        .info-card {
            background: #fff;
            border: 1.5px solid #e0e7ff;
            border-radius: 16px;
            padding: 16px 20px;
            margin-bottom: 20px;
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
        }

        .info-item {
            display: flex;
            flex-direction: column;
            gap: 2px;
        }

        .info-label {
            font-size: .65rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .08em;
            color: #9ca3af;
        }

        .info-val {
            font-size: .88rem;
            font-weight: 700;
            color: #1e1b4b;
        }

        /* Rekap table */
        .table-card {
            background: #fff;
            border-radius: 20px;
            border: 1px solid #e5e7eb;
            box-shadow: 0 2px 8px rgba(0, 0, 0, .05);
            overflow: hidden;
        }

        .rekap-table {
            width: 100%;
            border-collapse: collapse;
        }

        .rekap-table th {
            padding: 9px 10px;
            font-size: .63rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .06em;
            color: #9ca3af;
            background: #f9fafb;
            border-bottom: 1px solid #f3f4f6;
            text-align: center;
            white-space: nowrap;
        }

        .rekap-table th.th-left {
            text-align: left;
        }

        .rekap-table td {
            padding: 9px 10px;
            border-bottom: 1px solid #f9fafb;
            font-size: .8rem;
            color: #374151;
            vertical-align: middle;
            text-align: center;
        }

        .rekap-table td.td-left {
            text-align: left;
        }

        .rekap-table tbody tr:hover td {
            background: #f5f3ff;
        }

        .rekap-table tbody tr:last-child td {
            border-bottom: none;
        }

        .tgl-badge {
            display: inline-block;
            font-size: .7rem;
            font-weight: 700;
            padding: 2px 5px;
            border-radius: 4px;
        }

        .avatar-sm {
            width: 28px;
            height: 28px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-size: .63rem;
            font-weight: 700;
            flex-shrink: 0;
        }

        .nis-text {
            font-family: 'JetBrains Mono', monospace;
            font-size: .72rem;
            color: #6b7280;
        }

        .legend-bar {
            display: flex;
            gap: 16px;
            padding: 12px 22px;
            border-top: 1px solid #f3f4f6;
            background: #f9fafb;
            flex-wrap: wrap;
        }

        .legend-item {
            font-size: .72rem;
            color: #6b7280;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        @media print {
            .no-print {
                display: none !important;
            }

            .abs-wrap {
                padding: 0;
                background: #fff;
            }

            .table-card {
                box-shadow: none;
                border: 1px solid #ccc;
            }
        }
    </style>

    <div class="abs-wrap">
        <a href="{{ route('absensi.siswa.index') }}" class="back-link no-print">← Kembali</a>
        <p class="abs-eyebrow">Sistem Informasi Akademik</p>
        <h1 class="abs-title">Rekap Absensi Siswa</h1>
        <div class="abs-bar"></div>

        {{-- Filter --}}
        <div class="filter-card no-print">
            <form method="GET" action="{{ route('absensi.siswa.rekap') }}" style="display:contents">
                <div>
                    <label class="f-label">Pilih Mata Pelajaran</label>
                    <select name="pembelajaran_id" class="f-select" onchange="this.form.submit()">
                        <option value="">— Pilih —</option>
                        @foreach ($pembelajaranList as $p)
                            <option value="{{ $p->id }}" {{ $pembelajaran_id == $p->id ? 'selected' : '' }}>
                                {{ $p->kelas->nama_kelas ?? '-' }} — {{ $p->mataPelajaran->nama_mapel ?? '-' }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </form>
        </div>

        @if ($pembelajaran)
            {{-- Toolbar --}}
            @hasanyrole('admin|wali_kelas|kepala_sekolah')
                <div class="toolbar no-print">
                    <a href="{{ route('absensi.siswa.form', $pembelajaran->id) }}" class="btn btn-primary">
                        <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4" />
                        </svg>
                        Isi Absensi
                    </a>

                    <a href="{{ route('absensi.siswa.export-csv', ['pembelajaran_id' => $pembelajaran->id]) }}"
                        class="btn btn-green">
                        <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                        Export CSV
                    </a>
                    <a href="{{ route('absensi.siswa.cetak-nilai', ['pembelajaran_id' => $pembelajaran->id]) }}"
                        class="btn btn-amber" target="_blank">
                        <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                        Cetak PDF
                    </a>
                </div>
            @endhasanyrole

            {{-- Info --}}
            <div class="info-card">
                <div class="info-item"><span class="info-label">Kelas</span><span
                        class="info-val">{{ $pembelajaran->kelas->nama_kelas ?? '-' }}</span></div>
                <div class="info-item"><span class="info-label">Mata Pelajaran</span><span
                        class="info-val">{{ $pembelajaran->mataPelajaran->nama_mapel ?? '-' }}</span></div>
                <div class="info-item"><span class="info-label">Guru</span><span
                        class="info-val">{{ $pembelajaran->guru->nama ?? '-' }}</span></div>
                <div class="info-item"><span class="info-label">Total Pertemuan</span><span
                        class="info-val">{{ $pertemuans->count() }}</span></div>
            </div>

            {{-- Tabel rekap --}}
            <div class="table-card">
                <div style="overflow-x:auto">
                    <table class="rekap-table">
                        <thead>
                            <tr>
                                <th class="th-left" style="width:32px">#</th>
                                <th class="th-left">NIPD</th>
                                <th class="th-left">NISN</th>
                                <th class="th-left" style="min-width:160px">Nama Siswa</th>
                                @foreach ($pertemuans as $pt)
                                    <th style="min-width:40px">
                                        P-{{ $pt->pertemuan_ke }}<br>
                                        <span
                                            style="font-size:.58rem;font-weight:500;color:#c4b5fd">{{ \Carbon\Carbon::parse($pt->tanggal)->format('d/m') }}</span>
                                    </th>
                                @endforeach
                                <th style="color:#059669">H</th>
                                <th style="color:#d97706">S</th>
                                <th style="color:#6366f1">I</th>
                                <th style="color:#dc2626">A</th>
                                <th style="color:#16a34a">D</th>
                                <th style="min-width:120px">Kehadiran</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($siswas as $i => $siswa)
                                <tr>
                                    <td style="color:#d1d5db;font-weight:700;font-size:.75rem">{{ $i + 1 }}</td>
                                    <td class="td-left"><span class="nis-text">{{ $siswa->niss ?? '-' }}</span></td>
                                    <td class="td-left"><span class="nis-text">{{ $siswa->nisn ?? '-' }}</span></td>
                                    <td class="td-left">
                                        <div style="display:flex;align-items:center;gap:8px">
                                            <div class="avatar-sm"
                                                style="background:{{ ['linear-gradient(135deg,#6366f1,#8b5cf6)', 'linear-gradient(135deg,#10b981,#0d9488)', 'linear-gradient(135deg,#f59e0b,#ea580c)', 'linear-gradient(135deg,#3b82f6,#0ea5e9)'][crc32($siswa->nama_lengkap) % 4] }}">
                                                {{ strtoupper(substr($siswa->nama_lengkap, 0, 1)) }}
                                            </div>
                                            <span style="font-weight:600;color:#111827">{{ $siswa->nama_lengkap }}</span>
                                        </div>
                                    </td>
                                    @foreach ($pertemuans as $pt)
                                        @php
                                            $a = $siswa->absensiMapel->firstWhere('pertemuan_ke', $pt->pertemuan_ke);
                                            $st = $a?->status ?? '-';
                                            $style = match ($st) {
                                                'Hadir' => 'background:#ecfdf5;color:#059669',
                                                'Sakit' => 'background:#fffbeb;color:#d97706',
                                                'Izin' => 'background:#eef2ff;color:#6366f1',
                                                'Alpha' => 'background:#fef2f2;color:#dc2626',
                                                'Dispensasi' => 'background:#f0fdf4;color:#16a34a',
                                                default => 'background:#f3f4f6;color:#d1d5db',
                                            };
                                            $short = match ($st) {
                                                'Hadir' => '•',
                                                'Sakit' => 'S',
                                                'Izin' => 'I',
                                                'Alpha' => 'A',
                                                'Dispensasi' => 'D',
                                                default => '-',
                                            };
                                        @endphp
                                        <td><span class="tgl-badge" style="{{ $style }}">{{ $short }}</span>
                                        </td>
                                    @endforeach
                                    @php
                                        $ab = $siswa->absensiMapel;
                                        $h = $ab->where('status', 'Hadir')->count();
                                        $total = $ab->count();
                                        $pct = $total > 0 ? round(($h / $total) * 100) : 0;
                                        $barColor = $pct >= 80 ? '#059669' : ($pct >= 60 ? '#d97706' : '#dc2626');
                                    @endphp
                                    <td style="font-weight:700;color:#059669">{{ $h }}</td>
                                    <td style="font-weight:600;color:#d97706">{{ $ab->where('status', 'Sakit')->count() }}
                                    </td>
                                    <td style="font-weight:600;color:#6366f1">{{ $ab->where('status', 'Izin')->count() }}
                                    </td>
                                    <td style="font-weight:600;color:#dc2626">{{ $ab->where('status', 'Alpha')->count() }}
                                    </td>
                                    <td style="font-weight:600;color:#16a34a">
                                        {{ $ab->where('status', 'Dispensasi')->count() }}</td>
                                    <td>
                                        <div style="display:flex;align-items:center;gap:6px">
                                            <div
                                                style="flex:1;background:#f3f4f6;border-radius:99px;height:5px;overflow:hidden">
                                                <div
                                                    style="width:{{ $pct }}%;height:5px;border-radius:99px;background:{{ $barColor }}">
                                                </div>
                                            </div>
                                            <span
                                                style="font-size:.7rem;font-weight:700;color:{{ $barColor }};width:32px;text-align:right">{{ $pct }}%</span>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="20" style="text-align:center;padding:48px;color:#9ca3af">Belum ada data
                                        absensi</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="legend-bar">
                    <span class="legend-item"><span
                            style="display:inline-block;width:18px;height:18px;border-radius:4px;background:#ecfdf5;color:#059669;font-size:.65rem;font-weight:800;text-align:center;line-height:18px">•</span>Hadir</span>
                    <span class="legend-item"><span
                            style="display:inline-block;width:18px;height:18px;border-radius:4px;background:#fffbeb;color:#d97706;font-size:.65rem;font-weight:800;text-align:center;line-height:18px">S</span>Sakit</span>
                    <span class="legend-item"><span
                            style="display:inline-block;width:18px;height:18px;border-radius:4px;background:#eef2ff;color:#6366f1;font-size:.65rem;font-weight:800;text-align:center;line-height:18px">I</span>Izin</span>
                    <span class="legend-item"><span
                            style="display:inline-block;width:18px;height:18px;border-radius:4px;background:#fef2f2;color:#dc2626;font-size:.65rem;font-weight:800;text-align:center;line-height:18px">A</span>Alpha</span>
                    <span class="legend-item"><span
                            style="display:inline-block;width:18px;height:18px;border-radius:4px;background:#f0fdf4;color:#16a34a;font-size:.65rem;font-weight:800;text-align:center;line-height:18px">D</span>Dispensasi</span>
                </div>
            </div>
        @else
            <div
                style="text-align:center;padding:60px;background:#fff;border-radius:20px;border:1.5px solid #e0e7ff;color:#9ca3af">
                <p style="font-weight:700">Pilih mata pelajaran untuk melihat rekap.</p>
            </div>
        @endif
    </div>
@endsection
