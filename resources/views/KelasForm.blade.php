@extends('Layouts.app')

@section('title', isset($kelas) ? 'Edit Kelas' : 'Tambah Kelas')

@section('content')
    <style>
        .input-field {
            padding: 11px 14px;
            border: 1.5px solid #e5e7eb;
            border-radius: 10px;
            font-size: 0.875rem;
            width: 100%;
            margin-top: 4px;
            margin-bottom: 14px;
            background: #f9fafb;
            transition: border-color .2s, box-shadow .2s;
            font-family: inherit;
        }

        .input-field:focus {
            outline: none;
            border-color: #6366f1;
            box-shadow: 0 0 0 3px rgba(99, 102, 241, .12);
            background: white;
        }

        .section-card {
            background: white;
            border-radius: 12px;
            padding: 20px 24px;
            margin-bottom: 20px;
            border: 1px solid #e5e7eb;
            box-shadow: 0 1px 4px rgba(0, 0, 0, .05);
        }

        .section-title {
            font-size: 1rem;
            font-weight: 700;
            color: #1e40af;
            text-transform: uppercase;
            letter-spacing: .06em;
            padding-bottom: 10px;
            border-bottom: 2px solid #dbeafe;
            margin-bottom: 16px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .section-title::before {
            content: '';
            width: 4px;
            height: 18px;
            background: linear-gradient(180deg, #3b82f6, #6366f1);
            border-radius: 4px;
        }

        .field-label {
            font-size: .82rem;
            font-weight: 600;
            color: #374151;
            margin-bottom: 2px;
            display: block;
        }

        /* Mapel checkbox */
        .mapel-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            gap: 8px;
            padding: 14px;
            border: 1.5px solid #e0e7ff;
            border-radius: 12px;
            background: #f9fafb;
            margin-top: 4px;
            margin-bottom: 8px;
        }

        .mapel-item {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 9px 12px;
            border-radius: 8px;
            cursor: pointer;
            transition: background .15s;
            border: 1.5px solid transparent;
        }

        .mapel-item:hover {
            background: #eef2ff;
            border-color: #c7d2fe;
        }

        .mapel-item:has(input:checked) {
            background: #eef2ff;
            border-color: #6366f1;
        }

        .mapel-label {
            font-size: .83rem;
            font-weight: 500;
            color: #374151;
        }

        .mapel-item:has(input:checked) .mapel-label {
            color: #4338ca;
            font-weight: 700;
        }
    </style>

    <div class="min-h-screen p-6 bg-gray-50">

        {{-- Header --}}
        <div class="mb-6 flex items-start justify-between flex-wrap gap-4">
            <div>
                <p class="text-sm font-semibold text-blue-500 uppercase tracking-widest mb-1">Sistem Informasi Akademik</p>
                <h1 class="font-bold text-4xl text-gray-800">
                    {{ isset($kelas) ? 'Edit Kelas' : 'Tambah Kelas' }}
                </h1>
                <div class="w-16 h-1 bg-gradient-to-r from-blue-500 to-indigo-500 rounded-full mt-2"></div>
            </div>
            <a href="{{ route('kelas.index') }}"
                class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl border border-gray-300 bg-white text-gray-600 text-sm font-semibold hover:bg-gray-50 transition mt-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                Kembali
            </a>
        </div>

        {{-- Error --}}
        @if ($errors->any())
            <div class="bg-red-50 border border-red-200 text-red-700 rounded-xl p-4 mb-6">
                <p class="font-bold text-sm mb-1">Terdapat kesalahan:</p>
                <ul class="list-disc list-inside text-sm space-y-0.5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ isset($kelas) ? route('kelas.update', $kelas->id) : route('kelas.store') }}" method="POST">
            @csrf
            @if (isset($kelas))
                @method('PUT')
            @endif

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

                {{-- Kolom Kiri --}}
                <div class="section-card">
                    <div class="section-title">Identitas Kelas</div>

                    <label class="field-label">Nama Kelas <span class="text-red-500">*</span></label>
                    <input type="text" name="nama_kelas" class="input-field" placeholder="Contoh: X A"
                        value="{{ old('nama_kelas', $kelas->nama_kelas ?? '') }}">

                    <label class="field-label">Tingkat</label>
                    <select name="tingkat" class="input-field">
                        <option value="">— Pilih Tingkat —</option>
                        @foreach (['X', 'XI', 'XII'] as $t)
                            <option value="{{ $t }}"
                                {{ old('tingkat', $kelas->tingkat ?? '') == $t ? 'selected' : '' }}>
                                {{ $t }}
                            </option>
                        @endforeach
                    </select>

                    <label class="field-label">Jurusan</label>
                    <input type="text" name="jurusan" class="input-field" placeholder="Contoh: TKJ, RPL, AKL"
                        value="{{ old('jurusan', $kelas->jurusan ?? '') }}">
                </div>

                {{-- Kolom Kanan --}}
                <div class="section-card">
                    <div class="section-title">Info Tambahan</div>

                    <label class="field-label">Wali Kelas</label>
                    <select name="wali_kelas_id" class="input-field">
                        <option value="">— Pilih Wali Kelas —</option>
                        @foreach ($guruList as $g)
                            <option value="{{ $g->id }}"
                                {{ old('wali_kelas_id', $kelas->wali_kelas_id ?? '') == $g->id ? 'selected' : '' }}>
                                {{ $g->nama }}
                            </option>
                        @endforeach
                    </select>

                    <label class="field-label">Tahun Ajaran</label>
                    <input type="number" name="tahun_ajaran" class="input-field" placeholder="Contoh: 2025"
                        value="{{ old('tahun_ajaran', $kelas->tahun_ajaran ?? '') }}">

                    <label class="field-label">Semester <span class="text-red-500">*</span></label>
                    <select name="semester" class="input-field">
                        <option value="ganjil"
                            {{ old('semester', $kelas->semester ?? 'ganjil') == 'ganjil' ? 'selected' : '' }}>
                            Ganjil
                        </option>
                        <option value="genap" {{ old('semester', $kelas->semester ?? '') == 'genap' ? 'selected' : '' }}>
                            Genap
                        </option>
                    </select>
                </div>
            </div>

            {{-- Mata Pelajaran yang Diampu — full width --}}
            <div class="section-card">
                <div class="section-title">Mata Pelajaran yang Diampu</div>

                {{-- Kontrol pilih/hapus semua --}}
                <div class="flex gap-3 mb-3 items-center">
                    <button type="button" onclick="toggleAllMapel(true)"
                        class="text-xs font-semibold text-indigo-600 hover:text-indigo-800 underline">
                        Pilih Semua
                    </button>
                    <span class="text-gray-300">|</span>
                    <button type="button" onclick="toggleAllMapel(false)"
                        class="text-xs font-semibold text-gray-400 hover:text-gray-600 underline">
                        Hapus Semua
                    </button>
                    <span class="ml-auto text-xs text-gray-400" id="mapelCount">0 dipilih</span>
                </div>

                <div class="mapel-grid">
                    @forelse($mapelList as $m)
                        @php
                            // Centang jika edit (sudah terpilih) atau dari old input
                            $checked = false;
                            if (old('mapel_ids')) {
                                $checked = in_array($m->id, old('mapel_ids', []));
                            } elseif (isset($kelas)) {
                                $checked = $kelas->mataPelajarans->contains($m->id);
                            }
                        @endphp
                        <label class="mapel-item">
                            <input type="checkbox" name="mapel_ids[]" value="{{ $m->id }}" class="mapel-check"
                                style="width:15px;height:15px;accent-color:#6366f1;cursor:pointer;flex-shrink:0;"
                                onchange="updateMapelCount()" {{ $checked ? 'checked' : '' }}>
                            <div>
                                <div class="mapel-label">{{ $m->nama }}</div>
                                @if ($m->kode ?? false)
                                    <div style="font-size:.68rem;color:#9ca3af;">{{ $m->kode }}</div>
                                @endif
                            </div>
                        </label>
                    @empty
                        <div class="col-span-full text-center py-6">
                            <p class="text-sm text-gray-400">Belum ada mata pelajaran.</p>
                            <a href="{{ route('mapel.create') }}"
                                class="text-indigo-600 font-semibold text-sm hover:underline">
                                + Tambah Mata Pelajaran
                            </a>
                        </div>
                    @endforelse
                </div>
                <p class="text-xs text-gray-400">Pilih semua mata pelajaran yang diajarkan di kelas ini</p>
            </div>

            {{-- Submit --}}
            <div class="mt-2 mb-8">
                <button type="submit"
                    class="w-full py-4 rounded-xl text-white font-bold text-lg tracking-wide
                   bg-gradient-to-r from-blue-500 to-indigo-600
                   hover:from-blue-600 hover:to-indigo-700
                   shadow-lg hover:shadow-xl transition-all duration-200
                   flex items-center justify-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                    {{ isset($kelas) ? 'Update Kelas' : 'Simpan Kelas' }}
                </button>
            </div>
        </form>
    </div>

    <script>
        function updateMapelCount() {
            const n = document.querySelectorAll('.mapel-check:checked').length;
            document.getElementById('mapelCount').textContent = n + ' dipilih';
        }

        function toggleAllMapel(state) {
            document.querySelectorAll('.mapel-check').forEach(cb => cb.checked = state);
            updateMapelCount();
        }
        updateMapelCount();
    </script>
@endsection
