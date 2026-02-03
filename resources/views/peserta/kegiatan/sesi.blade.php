@extends('layouts.peserta')

@section('title','Sesi Kegiatan')

@section('content')

<div class="max-w-4xl mx-auto bg-white rounded-2xl shadow-xl p-8">

    <h2 class="text-2xl font-bold text-blue-900 mb-6">
        Sesi Kegiatan – {{ $kegiatan->judul }}
    </h2>

    <div class="space-y-4">
        @forelse($kegiatan->sesi as $s)
            <div class="flex justify-between items-center
                        p-4 rounded-xl border">

                <div>
                    <p class="font-semibold text-lg">{{ $s->nama_sesi }}</p>
                    <p class="text-sm text-gray-600">
                        {{ $s->waktu_mulai }} – {{ $s->waktu_selesai }}
                    </p>
                </div>

                <div>
                    @if($now < $s->waktu_mulai)
                        <span class="px-4 py-2 rounded-full text-sm
                                     bg-gray-200 text-gray-600">
                            Belum Dimulai
                        </span>

                    @elseif($now > $s->waktu_selesai)
                        <span class="px-4 py-2 rounded-full text-sm
                                     bg-red-100 text-red-700">
                            Sesi Selesai
                        </span>

                    @else
                        <a href="{{ $s->zoom_link }}"
                           target="_blank"
                           class="px-5 py-2 rounded-xl text-sm font-semibold
                                  bg-green-600 text-white hover:bg-green-700">
                            Join Zoom
                        </a>
                    @endif
                </div>

            </div>
        @empty
            <p class="text-gray-500 italic">Belum ada sesi</p>
        @endforelse
    </div>

    <div class="mt-6">
        <a href="/peserta/kegiatan"
           class="px-6 py-2 rounded-xl bg-gray-200 font-semibold">
            Kembali
        </a>
    </div>

</div>

@endsection
