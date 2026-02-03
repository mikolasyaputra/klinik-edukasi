@extends('layouts.user')

@section('title', 'Penilaian')

@section('content')
<div class="p-6">

    {{-- HEADER + BACK --}}
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold">
            Penilaian Kegiatan
        </h1>

        <a href="{{ route('peserta.pembelajaran', $kegiatan->id) }}"
           class="px-4 py-2 bg-gray-200 hover:bg-gray-300
                  text-gray-800 rounded-lg text-sm font-medium">
            ← Kembali
        </a>
    </div>

    {{-- INFO KEGIATAN --}}
    <div class="bg-white rounded shadow p-6 mb-6">
        <h2 class="text-lg font-semibold mb-2">
            {{ $kegiatan->judul }}
        </h2>

        <p class="text-gray-600">
            {{ $kegiatan->deskripsi }}
        </p>
    </div>

    {{-- KONTEN PENILAIAN --}}
    @if($jawaban->isEmpty())
    <div class="bg-yellow-50 border border-yellow-200 rounded p-4">
        <p class="text-yellow-700 font-medium">
            ⏳ Belum ada penilaian
        </p>
        <p class="text-sm text-yellow-600 mt-1">
            Anda belum mengumpulkan tugas atau penilaian belum dilakukan.
        </p>
    </div>
@else
    <div class="bg-white rounded shadow overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-gray-100">
                <tr>
                    <th class="p-3 text-left">Tugas</th>
                    <th class="p-3 text-center">Status</th>
                    <th class="p-3 text-center">Nilai</th>
                </tr>
            </thead>
            <tbody>
                @foreach($jawaban as $j)
                <tr class="border-t">
                    <td class="p-3">
                        {{ $j->tugas->judul ?? 'Tugas' }}
                    </td>

                    <td class="p-3 text-center">
                        @if(is_null($j->nilai))
                            <span class="text-gray-500">
                                Belum Dinilai
                            </span>
                        @else
                            <span class="text-green-600 font-semibold">
                                ✔ Dinilai
                            </span>
                        @endif
                    </td>

                    <td class="p-3 text-center">
                        @if(is_null($j->nilai))
                            <span class="text-gray-400">-</span>
                        @else
                            <span class="text-lg font-bold text-blue-700">
                                {{ $j->nilai }}
                            </span>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endif
</div>
@endsection
