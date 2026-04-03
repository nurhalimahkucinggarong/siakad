<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Times New Roman';
            font-size: 12px;
            color: #000;
        }

        .page {
            padding: 30px 40px;
            page-break-after: always;
        }

        .page:last-child {
            page-break-after: avoid;
        }

        .title {
            text-align: center;
            font-size: 15px;
            font-weight: bold;
            letter-spacing: 2px;
            margin-bottom: 16px;
            text-decoration: underline;
        }

        .top-info {
            margin-bottom: 14px;
        }

        .top-info table td {
            padding: 2px 0;
        }

        .top-info table td:first-child {
            width: 200px;
        }

        .top-info table td.colon {
            width: 12px;
        }

        .section-title {
            font-weight: bold;
            margin: 12px 0 4px 0;
            text-decoration: underline;
        }

        .data-table {
            width: 100%;
            border-collapse: collapse;
        }

        .data-table td {
            padding: 2px 0;
            vertical-align: top;
        }

        .data-table td.label {
            width: 220px;
            padding-left: 10px;
        }

        .data-table td.sublabel {
            width: 220px;
            padding-left: 24px;
        }

        .data-table td.colon {
            width: 12px;
        }

        .data-table td.value {
            font-weight: normal;
        }
    </style>
</head>

<body>
    @foreach ($siswas as $siswa)
        <div class="page" style="position: relative;">



            {{-- Judul --}}
            <div class="title">BUKU INDUK PESERTA DIDIK</div>

            {{-- Nomor Induk --}}
            <div class="top-info">
                <table>
                    <tr>
                        <td>Nomor Induk Siswa Sekolah</td>
                        <td class="colon">:</td>
                        <td>{{ $siswa->niss }}</td>
                    </tr>
                    <tr>
                        <td>Nomor Induk Siswa Nasional</td>
                        <td class="colon">:</td>
                        <td>{{ $siswa->nisn }}</td>
                    </tr>
                </table>
            </div>

            {{-- KETERANGAN PESERTA DIDIK --}}
            <div class="section-title">KETERANGAN PESERTA DIDIK</div>
            <table class="data-table">
                <tr>
                    <td class="label">1. Nama peserta didik</td>
                    <td class="colon"></td>
                    <td class="value"></td>
                </tr>
                <tr>
                    <td class="sublabel">a. Nama Lengkap</td>
                    <td class="colon">:</td>
                    <td class="value">{{ strtoupper($siswa->nama_lengkap) }}</td>
                </tr>
                <tr>
                    <td class="sublabel">b. Nama Panggilan</td>
                    <td class="colon">:</td>
                    <td class="value">{{ strtoupper($siswa->nama_panggilan) }}</td>
                </tr>
                <tr>
                    <td class="label">2. Jenis Kelamin</td>
                    <td class="colon">:</td>
                    <td class="value">{{ ucfirst($siswa->jenis_kelamin) }}</td>
                </tr>
                <tr>
                    <td class="label">3. Tempat dan Tanggal Lahir</td>
                    <td class="colon">:</td>
                    <td class="value">{{ strtoupper($siswa->tempat_tanggal_lahir) }}</td>
                </tr>
                <tr>
                    <td class="label">4. Agama</td>
                    <td class="colon">:</td>
                    <td class="value">{{ ucfirst($siswa->agama) }}</td>
                </tr>
                <tr>
                    <td class="label">5. Kewarganegaraan</td>
                    <td class="colon">:</td>
                    <td class="value">{{ $siswa->kewarganegaraan }}</td>
                </tr>
                <tr>
                    <td class="label">6. Anak Ke-</td>
                    <td class="colon">:</td>
                    <td class="value">{{ $siswa->anak_ke }}</td>
                </tr>
                <tr>
                    <td class="label">7. Jumlah Saudara</td>
                    <td class="colon"></td>
                    <td class="value"></td>
                </tr>
                <tr>
                    <td class="sublabel">a. Kandung</td>
                    <td class="colon">:</td>
                    <td class="value">{{ $siswa->jumlah_saudara_kandung }}</td>
                </tr>
                <tr>
                    <td class="sublabel">b. Tiri</td>
                    <td class="colon">:</td>
                    <td class="value">{{ $siswa->jumlah_saudara_tiri ?: 'Tidak Ada' }}</td>
                </tr>
                <tr>
                    <td class="sublabel">c. Angkat</td>
                    <td class="colon">:</td>
                    <td class="value">{{ $siswa->jumlah_saudara_angkat ?: 'Tidak Ada' }}</td>
                </tr>
                <tr>
                    <td class="label">8. Anak Yatim / Piatu / Yatim Piatu</td>
                    <td class="colon">:</td>
                    <td class="value">{{ ucfirst($siswa->yatim_piatu) }}</td>
                </tr>
                <tr>
                    <td class="label">9. Bahasa sehari-hari di rumah</td>
                    <td class="colon">:</td>
                    <td class="value">{{ $siswa->bahasa_sehari_hari }}</td>
                </tr>
            </table>

            {{-- KETERANGAN TEMPAT TINGGAL --}}
            <div class="section-title">KETERANGAN TEMPAT TINGGAL</div>
            <table class="data-table">
                <tr>
                    <td class="label">10. Alamat</td>
                    <td class="colon">:</td>
                    <td class="value">{{ strtoupper($siswa->alamat_lengkap) }}</td>
                </tr>
                <tr>
                    <td class="label">11. Nomor Telepon</td>
                    <td class="colon">:</td>
                    <td class="value">{{ $siswa->no_telp }}</td>
                </tr>
                <tr>
                    <td class="label">12. Tinggal dgn org tua/saudara/asrama</td>
                    <td class="colon">:</td>
                    <td class="value">{{ $siswa->tinggal_dengan }}</td>
                </tr>
                <tr>
                    <td class="label">13. Jarak tempat tinggal ke sekolah</td>
                    <td class="colon">:</td>
                    <td class="value">{{ $siswa->jarak_ke_sekolah }}</td>
                </tr>
            </table>

            {{-- KETERANGAN KESEHATAN --}}
            <div class="section-title">KETERANGAN KESEHATAN</div>
            <table class="data-table">
                <tr>
                    <td class="label">14. Golongan darah</td>
                    <td class="colon">:</td>
                    <td class="value">{{ $siswa->golongan_darah }}</td>
                </tr>
                <tr>
                    <td class="label">15. Penyakit yang pernah diderita</td>
                    <td class="colon">:</td>
                    <td class="value">{{ $siswa->penyakit_yang_pernah_diderita }}</td>
                </tr>
                <tr>
                    <td class="label">16. Kelainan jasmani</td>
                    <td class="colon">:</td>
                    <td class="value">{{ $siswa->kelainan_jasmani }}</td>
                </tr>
                <tr>
                    <td class="label">17.</td>
                    <td class="colon"></td>
                    <td class="value"></td>
                </tr>
                <tr>
                    <td class="sublabel">a. Tinggi badan</td>
                    <td class="colon">:</td>
                    <td class="value">{{ $siswa->tinggi_badan }} cm</td>
                </tr>
                <tr>
                    <td class="sublabel">b. Berat badan</td>
                    <td class="colon">:</td>
                    <td class="value">{{ $siswa->berat_badan }} kg</td>
                </tr>
            </table>

            {{-- KETERANGAN PENDIDIKAN --}}
            <div class="section-title">KETERANGAN PENDIDIKAN</div>
            <table class="data-table">
                <tr>
                    <td class="label">18. Pendidikan sebelumnya</td>
                    <td class="colon"></td>
                    <td class="value"></td>
                </tr>
                <tr>
                    <td class="sublabel">a. Tamatan dari</td>
                    <td class="colon">:</td>
                    <td class="value">{{ strtoupper($siswa->tamatan_dari) }}</td>
                </tr>
                <tr>
                    <td class="sublabel">b. Tanggal dan Nomor Ijazah</td>
                    <td class="colon">:</td>
                    <td class="value">{{ $siswa->tanggal_ijazah }} {{ $siswa->nomor_ijazah }}</td>
                </tr>
                <tr>
                    <td class="sublabel">c. Lama belajar</td>
                    <td class="colon">:</td>
                    <td class="value">{{ $siswa->lama_belajar }}</td>
                </tr>
                <tr>
                    <td class="label">19. Pindahan</td>
                    <td class="colon"></td>
                    <td class="value"></td>
                </tr>
                <tr>
                    <td class="sublabel">a. Dari sekolah</td>
                    <td class="colon">:</td>
                    <td class="value">{{ $siswa->dari_sekolah }}</td>
                </tr>
                <tr>
                    <td class="sublabel">b. Alasan</td>
                    <td class="colon">:</td>
                    <td class="value">{{ $siswa->alasan_pindah }}</td>
                </tr>
                <tr>
                    <td class="label">20. Diterima di sekolah ini</td>
                    <td class="colon"></td>
                    <td class="value"></td>
                </tr>
                <tr>
                    <td class="sublabel">a. Di Kelas</td>
                    <td class="colon">:</td>
                    <td class="value">{{ $siswa->di_kelas }}</td>
                </tr>
                <tr>
                    <td class="sublabel">B. Bidang Keahlian</td>
                    <td class="colon">:</td>
                    <td class="value">{{ $siswa->bidang_keahlian }}</td>
                </tr>
                <tr>
                    <td class="sublabel">C. Program Keahlian</td>
                    <td class="colon">:</td>
                    <td class="value">{{ $siswa->program_keahlian }}</td>
                </tr>
                <tr>
                    <td class="sublabel">D. Jurusan</td>
                    <td class="colon">:</td>
                    <td class="value">{{ $siswa->jurusan }}</td>
                </tr>
                <tr>
                    <td class="sublabel">E. Tanggal / Bulan / Tahun</td>
                    <td class="colon">:</td>
                    <td class="value">{{ $siswa->tanggal_masuk }} / {{ strtoupper($siswa->bulan_masuk) }} /
                        {{ $siswa->tahun_masuk }}</td>
                </tr>
            </table>

            {{-- KETERANGAN ORANG TUA --}}
            <div class="section-title">KETERANGAN ORANG TUA KANDUNG</div>
            <table class="data-table">
                <tr>
                    <td class="label">21. Ayah Kandung</td>
                    <td class="colon">:</td>
                    <td class="value"></td>
                </tr>
                <tr>
                    <td class="sublabel">a. Nama</td>
                    <td class="colon">:</td>
                    <td class="value">{{ strtoupper($siswa->ayah_nama) }}</td>
                </tr>
                <tr>
                    <td class="sublabel">b. Agama</td>
                    <td class="colon">:</td>
                    <td class="value">{{ strtoupper($siswa->ayah_agama) }}</td>
                </tr>
                <tr>
                    <td class="sublabel">c. Kewarganegaraan</td>
                    <td class="colon">:</td>
                    <td class="value">{{ $siswa->ayah_kewarganegaraan }}</td>
                </tr>
                <tr>
                    <td class="sublabel">d. Pendidikan terakhir</td>
                    <td class="colon">:</td>
                    <td class="value">{{ $siswa->ayah_pendidikan_terakhir }}</td>
                </tr>
                <tr>
                    <td class="sublabel">e. Pekerjaan</td>
                    <td class="colon">:</td>
                    <td class="value">{{ strtoupper($siswa->ayah_pekerjaan) }}</td>
                </tr>
                <tr>
                    <td class="sublabel">f. Pengeluaran perbulan</td>
                    <td class="colon">:</td>
                    <td class="value">{{ $siswa->ayah_pengeluaran_perbulan }}</td>
                </tr>
                <tr>
                    <td class="sublabel">g. Alamat / Nomor HP</td>
                    <td class="colon">:</td>
                    <td class="value">{{ $siswa->ayah_alamat }} / {{ $siswa->ayah_no_hp }}</td>
                </tr>
                <tr>
                    <td class="sublabel">h. masih hidup / meninggal</td>
                    <td class="colon">:</td>
                    <td class="value">{{ ucfirst($siswa->ayah_status) }}</td>
                </tr>
            </table>

        </div>
    @endforeach
</body>

</html>
