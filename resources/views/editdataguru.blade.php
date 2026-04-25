@extends('layouts.app')

@section('title', 'Edit Guru')

@section('content')
    <style>
        .btn-primary {
            background: linear-gradient(135deg, #6366f1, #3b82f6);
            transition: all 0.2s ease;
        }

        .btn-primary:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(99, 102, 241, .4);
        }

        .btn-gray {
            background: #f3f4f6;
            color: #374151;
            transition: all 0.2s ease;
        }

        .btn-gray:hover {
            background: #e5e7eb;
        }

        .inp {
            width: 100%;
            padding: 10px 13px;
            border: 1.5px solid #e5e7eb;
            border-radius: 10px;
            font-size: 0.87rem;
            font-family: inherit;
            background: #f9fafb;
            outline: none;
            transition: border-color .2s, box-shadow .2s;
            margin-top: 4px;
        }

        .inp:focus {
            border-color: #6366f1;
            box-shadow: 0 0 0 3px rgba(99, 102, 241, .12);
            background: white;
        }

        .inp-label {
            font-size: 0.8rem;
            font-weight: 600;
            color: #374151;
            display: block;
            margin-bottom: 2px;
        }

        .inp-group {
            margin-bottom: 16px;
        }

        .inp-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
        }

        .section-title {
            font-size: 0.78rem;
            font-weight: 700;
            color: #6366f1;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            margin-bottom: 16px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .section-title::after {
            content: '';
            flex: 1;
            height: 1.5px;
            background: linear-gradient(to right, #e0e7ff, transparent);
            border-radius: 2px;
        }

        .mapel-checkbox {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 14px;
            border: 1.5px solid #e5e7eb;
            border-radius: 10px;
            background: #f9fafb;
            cursor: pointer;
            transition: all 0.15s;
            font-size: 0.85rem;
            font-weight: 500;
            color: #374151;
        }

        .mapel-checkbox:has(input:checked) {
            border-color: #6366f1;
            background: #eef2ff;
            color: #4338ca;
        }

        .mapel-checkbox input[type="checkbox"] {
            accent-color: #6366f1;
            width: 16px;
            height: 16px;
        }
    </style>

    <div class="min-h-screen p-6 bg-gray-50">

        {{-- Header --}}
        <div class="mb-6">
            <p class="text-sm font-semibold text-blue-500 uppercase tracking-widest mb-1">Sistem Informasi Akademik</p>
            <h1 class="font-bold text-4xl text-gray-800">Edit Data Guru</h1>
            <div class="w-16 h-1 bg-gradient-to-r from-blue-500 to-indigo-500 rounded-full mt-2"></div>
        </div>

        {{-- Alert Error --}}
        @if ($errors->any())
            <div class="bg-red-50 border border-red-200 text-red-700 rounded-xl p-4 mb-4 text-sm font-semibold">
                <ul class="list-disc list-inside space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('guru.update', $guru->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

                {{-- Kiri: Form Utama --}}
                <div class="lg:col-span-2 flex flex-col gap-5">

                    {{-- Data Diri --}}
                    <div class="bg-white border border-gray-200 rounded-2xl shadow-sm p-6">
                        <p class="section-title">Data Diri</p>

                        <div class="inp-grid">
                            <div class="inp-group">
                                <label class="inp-label">Kode Guru <span class="text-red-500">*</span></label>
                                <input type="text" name="kode" class="inp" value="{{ old('kode', $guru->kode) }}" required>
                            </div>
                            <div class="inp-group">
                                <label class="inp-label">NPYP <span class="text-red-500">*</span></label>
                                <input type="text" name="npyp" class="inp" value="{{ old('npyp', $guru->npyp) }}" required>
                            </div>
                        </div>

                        <div class="inp-group">
                            <label class="inp-label">Nama Lengkap <span class="text-red-500">*</span></label>
                            <input type="text" name="nama" class="inp" value="{{ old('nama', $guru->nama) }}" required>
                        </div>

                        <div class="inp-grid">
                            <div class="inp-group">
                                <label class="inp-label">Jabatan <span class="text-red-500">*</span></label>
                                <select name="jabatan" class="inp" required>
                                    @foreach (['guru', 'wali kelas', 'kepala sekolah'] as $jabatan)
                                        <option value="{{ $jabatan }}"
                                            {{ old('jabatan', $guru->jabatan) == $jabatan ? 'selected' : '' }}>
                                            {{ ucwords($jabatan) }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="inp-group">
                                <label class="inp-label">Jenis Kelamin <span class="text-red-500">*</span></label>
                                <select name="jenis_kelamin" class="inp" required>
                                    <option value="laki-laki"
                                        {{ old('jenis_kelamin', $guru->jenis_kelamin) == 'laki-laki' ? 'selected' : '' }}>
                                        Laki-laki</option>
                                    <option value="perempuan"
                                        {{ old('jenis_kelamin', $guru->jenis_kelamin) == 'perempuan' ? 'selected' : '' }}>
                                        Perempuan</option>
                                </select>
                            </div>
                        </div>

                        <div class="inp-grid">
                            <div class="inp-group">
                                <label class="inp-label">Tempat Lahir</label>
                                <input type="text" name="tempat_lahir" class="inp"
                                    value="{{ old('tempat_lahir', $guru->tempat_lahir) }}"
                                    placeholder="Masukkan tempat lahir">
                            </div>
                            <div class="inp-group">
                                <label class="inp-label">Tanggal Lahir</label>
                                <input type="date" name="tanggal_lahir" class="inp"
                                    value="{{ old('tanggal_lahir', $guru->tanggal_lahir ? \Carbon\Carbon::parse($guru->tanggal_lahir)->format('Y-m-d') : '') }}">
                            </div>
                        </div>

                        <div class="inp-grid">
                            <div class="inp-group">
                                <label class="inp-label">Pendidikan</label>
                                <select name="pendidikan" class="inp">
                                    <option value="">Pilih Pendidikan</option>
                                    @foreach (['SMA', 'SMK', 'MA', 'MTs', 'D3', 'S1', 'S2', 'S3'] as $pend)
                                        <option value="{{ $pend }}"
                                            {{ old('pendidikan', $guru->pendidikan) == $pend ? 'selected' : '' }}>
                                            {{ $pend }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="inp-group">
                                <label class="inp-label">Tanggal Mulai Kerja</label>
                                <input type="date" name="tanggal_mulai_kerja" class="inp"
                                    value="{{ old('tanggal_mulai_kerja', $guru->tanggal_mulai_kerja ? \Carbon\Carbon::parse($guru->tanggal_mulai_kerja)->format('Y-m-d') : '') }}">
                            </div>
                        </div>

                        <div class="inp-group">
                            <label class="inp-label">Alamat <span class="text-red-500">*</span></label>
                            <textarea name="alamat" class="inp" rows="3" required>{{ old('alamat', $guru->alamat) }}</textarea>
                        </div>

                        <div class="inp-group">
                            <label class="inp-label">Keterangan</label>
                            <input type="text" name="keterangan" class="inp"
                                value="{{ old('keterangan', $guru->keterangan) }}"
                                placeholder="Contoh: Tata Usaha, Operator Sekolah, dll">
                        </div>
                    </div>

                    {{-- Kontak & Akun --}}
                    <div class="bg-white border border-gray-200 rounded-2xl shadow-sm p-6">
                        <p class="section-title">Kontak & Akun</p>

                        <div class="inp-grid">
                            <div class="inp-group">
                                <label class="inp-label">Email <span class="text-red-500">*</span></label>
                                <input type="email" name="email" class="inp"
                                    value="{{ old('email', $guru->email) }}" required>
                            </div>
                            <div class="inp-group">
                                <label class="inp-label">No. Telepon <span class="text-red-500">*</span></label>
                                <input type="text" name="no_telp" class="inp"
                                    value="{{ old('no_telp', $guru->no_telp) }}" required>
                            </div>
                        </div>

                    </div>

                </div>

                {{-- Kanan: Mata Pelajaran + Aksi --}}
                <div class="flex flex-col gap-5">

                    {{-- Mata Pelajaran --}}
                    <div class="bg-white border border-gray-200 rounded-2xl shadow-sm p-6">
                        <p class="section-title">Mata Pelajaran</p>
                        <p class="text-xs text-gray-400 mb-3">Pilih minimal satu mata pelajaran.</p>

                        @error('mapel_ids')
                            <p class="text-red-500 text-xs font-semibold mb-3">{{ $message }}</p>
                        @enderror

                        <div class="flex flex-col gap-2 max-h-72 overflow-y-auto pr-1">
                            @foreach ($mapelList as $m)
                                <label class="mapel-checkbox">
                                    <input type="checkbox" name="mapel_ids[]" value="{{ $m->id }}"
                                        {{ $guru->mataPelajaran->contains($m->id) || in_array($m->id, old('mapel_ids', [])) ? 'checked' : '' }}>
                                    {{ $m->nama_mapel }}
                                </label>
                            @endforeach
                        </div>
                    </div>

                    {{-- Aksi --}}
                    <div class="bg-white border border-gray-200 rounded-2xl shadow-sm p-6 flex flex-col gap-3">
                        <button type="submit"
                            class="btn-primary w-full py-3 rounded-xl text-white text-sm font-bold flex items-center justify-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                            </svg>
                            Simpan Perubahan
                        </button>
                        <a href="{{ route('guru.show', $guru->id) }}"
                            class="btn-gray w-full py-3 rounded-xl text-sm font-semibold flex items-center justify-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                            </svg>
                            Batal
                        </a>
                    </div>

                </div>
            </div>
        </form>
    </div>
@endsection