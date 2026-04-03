@extends('layouts.app')

@section('title', 'Jadwal Kelas')

@section('content')
    <div class="p-6">

        <h1 class="text-3xl font-bold mb-4">
            Jadwal Pelajaran Kelas {{ $kelas->nama_kelas }}
        </h1>

        <div class="overflow-x-auto bg-white rounded shadow">
            <table class="w-full border-collapse text-center">
                <thead class="bg-gray-200">
                    <tr>
                        <th class="border p-2">Jam</th>
                        @foreach ($hari as $h)
                            <th class="border p-2">{{ $h }}</th>
                        @endforeach
                    </tr>
                </thead>

                <tbody>
                    @foreach ($jam as $j)
                        <tr>
                            <td class="border p-2 font-semibold">
                                Jam {{ $j }}
                            </td>

                            @foreach ($hari as $h)
                                <td class="border p-2">
                                    @if (isset($jadwal[$h][$j][0]))
                                        <div class="font-semibold">
                                            {{ $jadwal[$h][$j][0]->mataPelajaran->nama_mapel }}
                                        </div>
                                        <div class="text-sm text-gray-600">
                                            {{ $jadwal[$h][$j][0]->guru->nama }}
                                        </div>
                                    @else
                                        -
                                    @endif
                                </td>
                            @endforeach
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

    </div>
@endsection
