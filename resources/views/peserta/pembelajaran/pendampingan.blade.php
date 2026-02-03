@extends('layouts.user')

@section('title', 'Pendampingan')

@section('content')
<div class="p-6">

    {{-- HEADER + BACK --}}
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold">
            Pendampingan Kegiatan
        </h1>

        <a href="{{ url()->previous() }}"
           class="inline-flex items-center gap-2 px-4 py-2
                  bg-gray-200 hover:bg-gray-300
                  text-gray-800 rounded-lg text-sm font-medium">
            ← Kembali
        </a>
    </div>

    {{-- INFO KEGIATAN --}}
    <div class="bg-white rounded shadow p-4 mb-6">
        <h2 class="text-lg font-semibold mb-2">
            {{ $kegiatan->judul }}
        </h2>

        <p class="text-gray-600">
            {{ $kegiatan->deskripsi }}
        </p>
    </div>

    {{-- LIST SESI PENDAMPINGAN --}}
    @if(isset($sesi) && $sesi->count() > 0)

        <div class="space-y-4">
            @foreach($sesi as $item)
                <div class="bg-white border rounded-lg p-4 shadow-sm">

                    <h3 class="font-semibold text-gray-800">
                        {{ $item->nama_sesi ?? 'Sesi Pendampingan' }}
                    </h3>

                    <p class="text-sm text-gray-600 mt-1">
                        🕒 {{ $item->waktu_mulai }} – {{ $item->waktu_selesai }}
                    </p>

                    @if($item->zoom_link)
                        <a href="{{ $item->zoom_link }}"
                           target="_blank"
                           class="inline-block mt-3 px-4 py-2
                                  bg-blue-600 hover:bg-blue-700
                                  text-white rounded-lg text-sm font-semibold">
                            🔗 Buka Zoom
                        </a>
                    @else
                        <p class="text-sm text-gray-500 mt-3">
                            Link Zoom belum tersedia
                        </p>
                    @endif

                </div>
            @endforeach
        </div>
    @else
    <div class="bg-white rounded shadow p-4">

    @if($sesi->count())
    <div class="space-y-4">
        @foreach($sesi as $item)
            <div class="bg-white border rounded-lg p-4 shadow-sm">

                <h3 class="font-semibold text-gray-800">
                    {{ $item->judul }}
                </h3>

                <p class="text-sm text-gray-600 mt-1">
                    🕒 {{ $item->waktu_mulai }} – {{ $item->waktu_selesai }}
                </p>

                @if(!empty($item->zoom_link))
                    <a href="{{ $item->zoom_link }}"
                       target="_blank"
                       class="inline-block mt-3 px-4 py-2
                              bg-blue-600 hover:bg-blue-700
                              text-white rounded-lg text-sm font-semibold">
                        🔗 Buka Zoom
                    </a>
                @else
                    <p class="text-sm text-gray-500 mt-3">
                        Link Zoom belum tersedia
                    </p>
                @endif

            </div>
        @endforeach
    </div>
@else
    <div class="bg-blue-50 border border-blue-200 rounded p-4">
        <p class="text-blue-700">
            Belum ada sesi pendampingan yang tersedia.
        </p>
    </div>
@endif
</div>
    @endif  
</div>
@endsection
