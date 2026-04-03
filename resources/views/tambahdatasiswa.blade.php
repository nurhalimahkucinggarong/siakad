@extends('Layouts.app')

@section('title', 'Tambah Data Siswa')

@section('content')
    <style>
        .input-field {
            @apply text-sm rounded-lg border-gray-300 border bg-white shadow-sm mb-3 mt-1 w-full;
            padding: 12px 14px;
            min-height: 48px;
            transition: border-color 0.2s, box-shadow 0.2s;
        }

        .input-field:focus {
            outline: none;
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.15);
        }

        .section-card {
            background: white;
            border-radius: 12px;
            padding: 20px 24px;
            margin-bottom: 20px;
            border: 1px solid #e5e7eb;
            box-shadow: 0 1px 4px rgba(0, 0, 0, 0.05);
        }

        .section-title {
            font-size: 1rem;
            font-weight: 700;
            color: #1e40af;
            text-transform: uppercase;
            letter-spacing: 0.06em;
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
            display: inline-block;
        }

        .field-label {
            font-size: 0.82rem;
            font-weight: 600;
            color: #374151;
            margin-bottom: 2px;
            display: block;
        }

        .sub-section {
            font-size: 0.8rem;
            font-weight: 700;
            color: #6b7280;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            margin: 12px 0 8px;
        }
    </style>

    <div class="min-h-screen p-6 bg-gray-50">

        {{-- Header --}}

        <div class="mb-6 flex items-start justify-between flex-wrap gap-4">
            <div>
                <p class="text-sm font-semibold text-blue-500 uppercase tracking-widest mb-1">Sistem Informasi Akademik</p>
                <h1 class="font-bold text-4xl text-gray-800">Tambah Data Siswa</h1>
                <div class="w-16 h-1 bg-gradient-to-r from-blue-500 to-indigo-500 rounded-full mt-2"></div>
            </div>
            <a href="{{ route('siswa.index') }}"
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

        <form action="{{ route('siswa.store') }}" method="POST">
            @csrf
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

                {{-- ===== KOLOM KIRI ===== --}}
                <div>

                    {{-- Identitas Utama --}}
                    <div class="section-card">
                        <div class="section-title">Identitas Utama</div>
                        <label class="field-label">NISS</label>
                        <input type="text" name="niss" class="input-field" placeholder="Masukkan NISS Siswa"
                            value="{{ old('niss') }}">
                        <label class="field-label">NISN</label>
                        <input type="text" name="nisn" class="input-field" placeholder="Masukkan NISN Siswa"
                            value="{{ old('nisn') }}">
                    </div>

                    {{-- Keterangan Peserta Didik --}}
                    <div class="section-card">
                        <div class="section-title">Keterangan Peserta Didik</div>
                        <label class="field-label">Nama Lengkap</label>
                        <input type="text" name="nama_lengkap" class="input-field" placeholder="Masukkan Nama Lengkap"
                            value="{{ old('nama_lengkap') }}">
                        <label class="field-label">Nama Panggilan</label>
                        <input type="text" name="nama_panggilan" class="input-field"
                            placeholder="Masukkan Nama Panggilan" value="{{ old('nama_panggilan') }}">
                        <label class="field-label">Jenis Kelamin</label>
                        <select name="jenis_kelamin" class="input-field">
                            <option value="">Pilih Jenis Kelamin</option>
                            <option value="laki-laki" {{ old('jenis_kelamin') == 'laki-laki' ? 'selected' : '' }}>Laki-laki
                            </option>
                            <option value="perempuan" {{ old('jenis_kelamin') == 'perempuan' ? 'selected' : '' }}>Perempuan
                            </option>
                        </select>
                        <label class="field-label">Tempat, Tanggal Lahir</label>
                        <input type="text" name="tempat_tanggal_lahir" class="input-field"
                            placeholder="Contoh: Bangkalan, 12 Januari 2010" value="{{ old('tempat_tanggal_lahir') }}">
                        <label class="field-label">Agama</label>
                        <input type="text" name="agama" class="input-field" placeholder="Masukkan Agama"
                            value="{{ old('agama') }}">
                        <label class="field-label">Kewarganegaraan</label>
                        <input type="text" name="kewarganegaraan" class="input-field"
                            placeholder="Masukkan Kewarganegaraan" value="{{ old('kewarganegaraan') }}">
                        <label class="field-label">Anak ke-</label>
                        <input type="text" name="anak_ke" class="input-field" placeholder="Masukkan Anak Ke-"
                            value="{{ old('anak_ke') }}">

                        <p class="sub-section">Jumlah Saudara</p>
                        <label class="field-label">Saudara Kandung</label>
                        <input type="text" name="jumlah_saudara_kandung" class="input-field"
                            placeholder="Jumlah saudara kandung" value="{{ old('jumlah_saudara_kandung') }}">
                        <label class="field-label">Saudara Tiri</label>
                        <input type="text" name="jumlah_saudara_tiri" class="input-field"
                            placeholder="Jumlah saudara tiri" value="{{ old('jumlah_saudara_tiri') }}">
                        <label class="field-label">Saudara Angkat</label>
                        <input type="text" name="jumlah_saudara_angkat" class="input-field"
                            placeholder="Jumlah saudara angkat" value="{{ old('jumlah_saudara_angkat') }}">

                        <label class="field-label">Yatim Piatu</label>
                        <select name="yatim_piatu" class="input-field">
                            <option value="tidak" {{ old('yatim_piatu') == 'tidak' ? 'selected' : '' }}>Tidak</option>
                            <option value="yatim" {{ old('yatim_piatu') == 'yatim' ? 'selected' : '' }}>Yatim</option>
                            <option value="piatu" {{ old('yatim_piatu') == 'piatu' ? 'selected' : '' }}>Piatu</option>
                            <option value="yatim_piatu" {{ old('yatim_piatu') == 'yatim_piatu' ? 'selected' : '' }}>Yatim
                                Piatu</option>
                        </select>
                        <label class="field-label">Bahasa Sehari-hari</label>
                        <input type="text" name="bahasa_sehari_hari" class="input-field"
                            placeholder="Masukkan bahasa sehari-hari" value="{{ old('bahasa_sehari_hari') }}">
                    </div>

                    {{-- Tempat Tinggal --}}
                    <div class="section-card">
                        <div class="section-title">Keterangan Tempat Tinggal</div>
                        <label class="field-label">Alamat Lengkap</label>
                        <input type="text" name="alamat_lengkap" class="input-field"
                            placeholder="Masukkan Alamat Lengkap" value="{{ old('alamat_lengkap') }}">
                        <label class="field-label">No Telepon</label>
                        <input type="tel" name="no_telp" class="input-field" placeholder="Masukkan No Telepon"
                            value="{{ old('no_telp') }}">
                        <label class="field-label">Tinggal dengan</label>
                        <select name="tinggal_dengan" class="input-field">
                            <option value="orang_tua" {{ old('tinggal_dengan') == 'orang_tua' ? 'selected' : '' }}>Orang
                                Tua</option>
                            <option value="saudara" {{ old('tinggal_dengan') == 'saudara' ? 'selected' : '' }}>Saudara
                            </option>
                            <option value="asrama" {{ old('tinggal_dengan') == 'asrama' ? 'selected' : '' }}>Asrama
                            </option>
                        </select>
                        <label class="field-label">Jarak ke Sekolah</label>
                        <input type="text" name="jarak_ke_sekolah" class="input-field"
                            placeholder="Jarak tempat tinggal ke sekolah" value="{{ old('jarak_ke_sekolah') }}">
                    </div>

                    {{-- Kesehatan --}}
                    <div class="section-card">
                        <div class="section-title">Keterangan Kesehatan</div>
                        <label class="field-label">Golongan Darah</label>
                        <input type="text" name="golongan_darah" class="input-field"
                            placeholder="Masukkan Golongan Darah" value="{{ old('golongan_darah') }}">
                        <label class="field-label">Penyakit yang Pernah Diderita</label>
                        <input type="text" name="penyakit_yang_pernah_diderita" class="input-field"
                            placeholder="Masukkan penyakit yang pernah diderita"
                            value="{{ old('penyakit_yang_pernah_diderita') }}">
                        <label class="field-label">Kelainan Jasmani</label>
                        <input type="text" name="kelainan_jasmani" class="input-field"
                            placeholder="Masukkan kelainan jasmani" value="{{ old('kelainan_jasmani') }}">
                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="field-label">Tinggi Badan (cm)</label>
                                <input type="text" name="tinggi_badan" class="input-field" placeholder="cm"
                                    value="{{ old('tinggi_badan') }}">
                            </div>
                            <div>
                                <label class="field-label">Berat Badan (kg)</label>
                                <input type="text" name="berat_badan" class="input-field" placeholder="kg"
                                    value="{{ old('berat_badan') }}">
                            </div>
                        </div>
                    </div>

                    {{-- Pendidikan Sebelumnya --}}
                    <div class="section-card">
                        <div class="section-title">Pendidikan Sebelumnya</div>
                        <label class="field-label">Tamatan dari</label>
                        <input type="text" name="tamatan_dari" class="input-field"
                            placeholder="Masukkan tamatan sekolah" value="{{ old('tamatan_dari') }}">
                        <label class="field-label">Tanggal Ijazah</label>
                        <input type="text" name="tanggal_ijazah" class="input-field"
                            placeholder="Masukkan tanggal ijazah" value="{{ old('tanggal_ijazah') }}">
                        <label class="field-label">Nomor Ijazah</label>
                        <input type="text" name="nomor_ijazah" class="input-field"
                            placeholder="Masukkan nomor ijazah" value="{{ old('nomor_ijazah') }}">
                        <label class="field-label">Lama Belajar</label>
                        <input type="text" name="lama_belajar" class="input-field"
                            placeholder="Masukkan lama belajar" value="{{ old('lama_belajar') }}">
                    </div>

                </div>

                {{-- ===== KOLOM KANAN ===== --}}
                <div>

                    {{-- Pindahan --}}
                    <div class="section-card">
                        <div class="section-title">Pindahan</div>
                        <label class="field-label">Dari Sekolah</label>
                        <input type="text" name="dari_sekolah" class="input-field"
                            placeholder="Masukkan pindahan dari sekolah" value="{{ old('dari_sekolah') }}">
                        <label class="field-label">Alasan Pindah</label>
                        <input type="text" name="alasan_pindah" class="input-field"
                            placeholder="Masukkan alasan pindah" value="{{ old('alasan_pindah') }}">
                    </div>

                    {{-- Diterima di Sekolah --}}
                    <div class="section-card">
                        <div class="section-title">Diterima di Sekolah Ini</div>
                        <label class="field-label">Kelas</label>
                        <select name="di_kelas" class="input-field">
                            <option value="">-- Pilih Kelas --</option>
                            @foreach ($kelas as $k)
                                <option value="{{ $k->nama_kelas }}"
                                    {{ old('di_kelas') == $k->nama_kelas ? 'selected' : '' }}>
                                    {{ $k->nama_kelas }} - {{ $k->jurusan }} ({{ $k->tahun_ajaran }})
                                </option>
                            @endforeach
                        </select>
                        <label class="field-label">Bidang Keahlian</label>
                        <input type="text" name="bidang_keahlian" class="input-field"
                            placeholder="Masukkan Bidang Keahlian" value="{{ old('bidang_keahlian') }}">
                        <label class="field-label">Program Keahlian</label>
                        <input type="text" name="program_keahlian" class="input-field"
                            placeholder="Masukkan Program Keahlian" value="{{ old('program_keahlian') }}">
                        <label class="field-label">Jurusan</label>
                        <input type="text" name="jurusan" class="input-field" placeholder="Masukkan Jurusan"
                            value="{{ old('jurusan') }}">

                        <p class="sub-section">Tanggal Masuk</p>
                        <div class="grid grid-cols-3 gap-3">
                            <div>
                                <label class="field-label">Tanggal</label>
                                <input type="number" name="tanggal_masuk" class="input-field" placeholder="DD"
                                    value="{{ old('tanggal_masuk') }}">
                            </div>
                            <div>
                                <label class="field-label">Bulan</label>
                                <input type="number" name="bulan_masuk" class="input-field" placeholder="MM"
                                    value="{{ old('bulan_masuk') }}">
                            </div>
                            <div>
                                <label class="field-label">Tahun</label>
                                <input type="number" name="tahun_masuk" class="input-field" placeholder="YYYY"
                                    value="{{ old('tahun_masuk') }}">
                            </div>
                        </div>
                    </div>

                    {{-- Keterangan Orang Tua --}}
                    <div class="section-card">
                        <div class="section-title">Keterangan Orang Tua</div>
                        <p class="sub-section">Ayah Kandung</p>

                        <label class="field-label">a. Nama</label>
                        <input type="text" name="ayah_nama" class="input-field"
                            placeholder="Masukkan nama ayah kandung" value="{{ old('ayah_nama') }}">

                        <label class="field-label">b. Agama</label>
                        <input type="text" name="ayah_agama" class="input-field"
                            placeholder="Masukkan agama ayah kandung" value="{{ old('ayah_agama') }}">

                        <label class="field-label">c. Kewarganegaraan</label>
                        <input type="text" name="ayah_kewarganegaraan" class="input-field"
                            placeholder="Masukkan kewarganegaraan" value="{{ old('ayah_kewarganegaraan') }}">

                        <label class="field-label">d. Pendidikan Terakhir</label>
                        <select name="ayah_pendidikan_terakhir" class="input-field">
                            <option value="">-- Pilih --</option>
                            @foreach (['SD', 'SMP', 'SMA/SMK', 'D3', 'S1', 'S2', 'S3', 'Tidak Sekolah'] as $pendidikan)
                                <option value="{{ $pendidikan }}"
                                    {{ old('ayah_pendidikan_terakhir') == $pendidikan ? 'selected' : '' }}>
                                    {{ $pendidikan }}
                                </option>
                            @endforeach
                        </select>

                        <label class="field-label">e. Pekerjaan</label>
                        <input type="text" name="ayah_pekerjaan" class="input-field" placeholder="Masukkan pekerjaan"
                            value="{{ old('ayah_pekerjaan') }}">

                        <label class="field-label">f. Pengeluaran Per Bulan</label>
                        <input type="text" name="ayah_pengeluaran_perbulan" class="input-field"
                            placeholder="Contoh: 2.000.000" value="{{ old('ayah_pengeluaran_perbulan') }}">

                        <label class="field-label">g. Alamat</label>
                        <textarea name="ayah_alamat" class="input-field" rows="3" style="min-height:80px"
                            placeholder="Masukkan alamat ayah kandung">{{ old('ayah_alamat') }}</textarea>

                        <label class="field-label">h. Nomor HP</label>
                        <input type="text" name="ayah_no_hp" class="input-field" placeholder="Masukkan nomor HP"
                            value="{{ old('ayah_no_hp') }}">

                        <label class="field-label">i. Status</label>
                        <select name="ayah_status" class="input-field">
                            <option value="">-- Pilih --</option>
                            <option value="Masih Hidup" {{ old('ayah_status') == 'Masih Hidup' ? 'selected' : '' }}>Masih
                                Hidup</option>
                            <option value="Meninggal" {{ old('ayah_status') == 'Meninggal' ? 'selected' : '' }}>Meninggal
                            </option>
                        </select>
                    </div>

                </div>
            </div>

            {{-- Submit Button --}}
            <div class="mt-4 mb-8">
                <button type="submit"
                    class="w-full py-4 rounded-xl text-white font-bold text-lg tracking-wide
                       bg-gradient-to-r from-blue-500 to-indigo-600
                       hover:from-blue-600 hover:to-indigo-700
                       shadow-lg hover:shadow-xl transition-all duration-200
                       flex items-center justify-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                    Simpan Data Siswa
                </button>
            </div>
        </form>

    </div>
@endsection
