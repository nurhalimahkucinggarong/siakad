@extends('layouts.app')

@section('title', 'Siswa Kelas ' . $kelas->nama_kelas)

@section('content')
    <div class="min-h-screen p-6">

        {{-- Breadcrumb --}}
        <div class="flex items-center gap-2 text-sm text-gray-500 mb-4">
            <a href="{{ route('siswa.index') }}" class="text-blue-600 hover:underline font-semibold">Data Siswa</a>
            <span>›</span>
            <span class="text-gray-800 font-semibold">{{ $kelas->nama_kelas }}</span>
        </div>

        <h1 class="font-bold text-4xl mb-1">Kelas {{ $kelas->nama_kelas }}</h1>
        <p class="text-gray-500 mb-6">
            {{ $kelas->tingkat }} — {{ $kelas->jurusan }} —
            <span class="font-semibold text-gray-700">{{ $siswaDiKelas->count() }} siswa terdaftar</span>
        </p>

        {{-- Alert --}}
        @if (session('success'))
            <div
                class="bg-green-50 border border-green-300 text-green-800 rounded-xl px-5 py-3 mb-5 flex items-center gap-3">
                <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                    <path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                {{ session('success') }}
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

            {{-- ── Kolom kiri: Daftar siswa di kelas ── --}}
            <div class="lg:col-span-2">
                <div class="bg-white border-2 border-gray-200 rounded-xl shadow-sm overflow-hidden">
                    <div class="flex items-center justify-between px-5 py-4 border-b border-gray-100 bg-gray-50">
                        <h2 class="font-bold text-gray-800">Daftar Siswa</h2>
                        <span class="bg-blue-100 text-blue-700 text-xs font-bold px-3 py-1 rounded-full">
                            {{ $siswaDiKelas->count() }} siswa
                        </span>
                    </div>

                    @if ($siswaDiKelas->isEmpty())
                        <div class="text-center py-16 text-gray-400">
                            <svg class="w-12 h-12 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                stroke-width="1.2">
                                <path
                                    d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                            <p class="font-semibold">Belum ada siswa di kelas ini</p>
                            <p class="text-sm mt-1">Tambahkan siswa dari panel kanan</p>
                        </div>
                    @else
                        <table class="w-full text-sm">
                            <thead>
                                <tr class="bg-gray-50 border-b border-gray-200">
                                    <th class="px-4 py-3 text-left text-xs font-bold text-gray-500 uppercase tracking-wide">
                                        No</th>
                                    <th class="px-4 py-3 text-left text-xs font-bold text-gray-500 uppercase tracking-wide">
                                        NISS</th>
                                    <th class="px-4 py-3 text-left text-xs font-bold text-gray-500 uppercase tracking-wide">
                                        Nama Lengkap</th>
                                    <th class="px-4 py-3 text-left text-xs font-bold text-gray-500 uppercase tracking-wide">
                                        Jenis Kelamin</th>
                                    <th
                                        class="px-4 py-3 text-center text-xs font-bold text-gray-500 uppercase tracking-wide">
                                        Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($siswaDiKelas as $i => $s)
                                    <tr class="border-b border-gray-100 hover:bg-gray-50">
                                        <td class="px-4 py-3 text-gray-400 text-xs">{{ $i + 1 }}</td>
                                        <td class="px-4 py-3 font-mono text-xs text-gray-600">{{ $s->niss }}</td>
                                        <td class="px-4 py-3 font-semibold text-gray-800">{{ $s->nama_lengkap }}</td>
                                        <td class="px-4 py-3 text-gray-600">{{ $s->jenis_kelamin }}</td>
                                        <td class="px-4 py-3 text-center">
                                            <form action="{{ route('siswa.kelas.hapus', [$kelas->id, $s->id]) }}"
                                                method="POST"
                                                onsubmit="return confirm('Keluarkan {{ $s->nama_lengkap }} dari kelas {{ $kelas->nama_kelas }}?')">
                                                @csrf @method('DELETE')
                                                <button type="submit"
                                                    class="text-xs font-semibold text-red-600 hover:text-red-800 hover:underline">
                                                    Keluarkan
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @endif
                </div>
            </div>

            {{-- ── Kolom kanan: Tambah siswa ── --}}
            <div>
                <div class="bg-white border-2 border-blue-200 rounded-xl shadow-sm overflow-hidden sticky top-6">
                    <div class="px-5 py-4 border-b border-blue-100 bg-blue-50">
                        <h2 class="font-bold text-blue-800">Tambah Siswa ke Kelas</h2>
                        <p class="text-xs text-blue-600 mt-1">{{ $semuaSiswa->count() }} siswa tersedia</p>
                    </div>

                    @if ($semuaSiswa->isEmpty())
                        <div class="text-center py-10 text-gray-400 px-4">
                            <p class="text-sm">Semua siswa sudah masuk kelas ini atau belum ada siswa yang terdaftar.</p>
                        </div>
                    @else
                        <form action="{{ route('siswa.kelas.tambah', $kelas->id) }}" method="POST" class="p-4">
                            @csrf

                            {{-- Search filter --}}
                            <input type="text" id="cariSiswa" placeholder="Cari nama siswa..."
                                class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm mb-3 focus:outline-none focus:ring-2 focus:ring-blue-400"
                                oninput="filterSiswa()">

                            {{-- Pilih semua --}}
                            <div class="flex items-center gap-2 mb-2 pb-2 border-b border-gray-100">
                                <input type="checkbox" id="pilihSemua" class="w-4 h-4 text-blue-600 rounded"
                                    onchange="toggleSemua(this)">
                                <label for="pilihSemua" class="text-xs font-semibold text-gray-600 cursor-pointer">Pilih
                                    Semua</label>
                            </div>

                            {{-- Daftar siswa --}}
                            <div id="daftarSiswa" class="space-y-1 max-h-72 overflow-y-auto mb-4">
                                @foreach ($semuaSiswa as $s)
                                    <label
                                        class="siswa-item flex items-center gap-3 p-2 rounded-lg hover:bg-blue-50 cursor-pointer"
                                        data-nama="{{ strtolower($s->nama_lengkap) }}">
                                        <input type="checkbox" name="siswa_ids[]" value="{{ $s->id }}"
                                            class="w-4 h-4 text-blue-600 rounded flex-shrink-0">
                                        <div class="min-w-0">
                                            <p class="text-sm font-semibold text-gray-800 truncate">{{ $s->nama_lengkap }}
                                            </p>
                                            <p class="text-xs text-gray-400 font-mono">{{ $s->niss }}</p>
                                        </div>
                                    </label>
                                @endforeach
                            </div>

                            <button type="submit"
                                class="w-full py-2.5 bg-blue-600 text-white font-bold rounded-lg text-sm hover:bg-blue-700 transition">
                                Tambahkan ke Kelas
                            </button>
                        </form>
                    @endif
                </div>
            </div>

        </div>
    </div>

    <script>
        function filterSiswa() {
            const keyword = document.getElementById('cariSiswa').value.toLowerCase();
            document.querySelectorAll('.siswa-item').forEach(item => {
                item.style.display = item.dataset.nama.includes(keyword) ? 'flex' : 'none';
            });
        }

        function toggleSemua(cb) {
            document.querySelectorAll('#daftarSiswa input[type=checkbox]').forEach(c => {
                c.checked = cb.checked;
            });
        }
    </script>

@endsection
