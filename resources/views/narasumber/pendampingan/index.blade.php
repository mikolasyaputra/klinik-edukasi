@extends('layouts.app')

@section('title','Pendampingan')

@section('content')

<div class="max-w-6xl mx-auto px-6">

    <!-- HEADER -->
    <div class="mb-6 flex justify-between items-center">
        <h2 class="text-2xl font-bold text-blue-900">
            🧑‍🏫 Pendampingan – {{ $kegiatan->judul }}
        </h2>

        <a href="/narasumber/kegiatan/{{ $kegiatan->id }}"
           class="px-4 py-2 rounded-lg bg-gray-200 hover:bg-gray-300">
            ← Kembali
        </a>
    </div>

    <!-- LIST JADWAL -->
    <div class="bg-white p-6 rounded-xl shadow">

        <h3 class="text-lg font-bold text-gray-800 mb-4">
            📅 Jadwal Pendampingan
        </h3>

        @if($kegiatan->sesi->count())

            <div class="space-y-4">
                @foreach($kegiatan->sesi as $sesi)
                    <div class="border rounded-xl p-5">

                        <h4 class="font-semibold text-blue-900 text-lg">
                            {{ $sesi->nama_sesi }}
                        </h4>

                        <p class="text-sm text-gray-600 mt-1">
                            📅 {{ \Carbon\Carbon::parse($sesi->tanggal)->translatedFormat('d F Y') }} <br>
                            ⏰ {{ $sesi->waktu_mulai }} – {{ $sesi->waktu_selesai }}
                        </p>

                        @if($sesi->zoom_link)
                            <a href="{{ $sesi->zoom_link }}"
                               target="_blank"
                               class="inline-flex items-center gap-2
                                      mt-3 px-4 py-2 rounded-lg
                                      bg-blue-600 text-white text-sm font-semibold
                                      hover:bg-blue-700">
                                🔗 Join Zoom
                            </a>
                        @else
                            <p class="text-sm text-gray-400 italic mt-2">
                                Link Zoom belum tersedia
                            </p>
                        @endif

                    </div>
                @endforeach
            </div>

        @else
            <p class="text-gray-500 italic">
                Belum ada jadwal pendampingan dari admin.
            </p>
        @endif

    </div>

</div>

@endsection
