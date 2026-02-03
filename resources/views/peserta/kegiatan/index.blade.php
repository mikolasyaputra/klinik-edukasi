@extends('layouts.user')

@section('title','Daftar Kegiatan')

@section('content')

<div class="max-w-6xl mx-auto mb-10">
    <h2 class="text-3xl font-bold text-blue-900">
        Daftar Kegiatan
    </h2>
    <p class="text-gray-600 mt-2">
        Pilih kegiatan yang tersedia untuk diikuti
    </p>
</div>

<div class="max-w-5xl mx-auto">
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">


@forelse($kegiatans as $k)
    @php
        $pendaftaran = $k->pendaftarans->first();
    @endphp

    <div class="bg-white rounded-2xl shadow-lg p-6 border">

        {{-- JUDUL --}}
        <h3 class="text-lg font-semibold text-blue-900">
            {{ $k->judul }}
        </h3>

        {{-- DESKRIPSI --}}
        <p class="text-sm text-gray-600 mt-1">
            {{ $k->deskripsi }}
        </p>

        {{-- NARASUMBER --}}
        <div class="text-sm text-gray-700 mt-2">
            👤 Narasumber:
            <span class="font-medium">
                {{ $k->narasumber->name ?? 'Belum ditentukan' }}
            </span>
        </div>

        {{-- JENJANG --}}
        <div class="mt-3">
            <span class="inline-block px-3 py-1 text-xs font-semibold
                         bg-indigo-100 text-indigo-700 rounded-full">
                Jenjang: {{ $k->jenjang }}
            </span>
        </div>

        {{-- INFO --}}
        <div class="text-sm text-gray-500 mt-3">
            📅 {{ $k->tanggal }} | 👥 Kuota: {{ $k->kuota }}
        </div>

        {{-- BUTTON --}}
        <div class="mt-4">

            @if($pendaftaran)
                @if($pendaftaran->status == 'menunggu')
                    <button
                        class="w-full bg-yellow-300 text-yellow-900 py-2 rounded-xl
                               font-semibold cursor-not-allowed"
                        disabled>
                        Menunggu Verifikasi
                    </button>

                @elseif($pendaftaran->status == 'diterima')
                    <button
                        class="w-full bg-green-500 text-white py-2 rounded-xl
                               font-semibold cursor-not-allowed"
                        disabled>
                        Diterima
                    </button>

                @else
                    <button
                        class="w-full bg-red-400 text-white py-2 rounded-xl
                               font-semibold cursor-not-allowed"
                        disabled>
                        Ditolak
                    </button>
                @endif

            @else
                <form method="POST"
                      action="/peserta/kegiatan/{{ $k->id }}/daftar">
                    @csrf
                    <button
                        class="w-full bg-blue-700 text-white py-2 rounded-xl
                               hover:bg-blue-800 transition font-semibold">
                        Daftar Kegiatan
                    </button>
                </form>
            @endif

        </div>

    </div>
@empty
    <p class="text-gray-500">
        Tidak ada kegiatan tersedia
    </p>
@endforelse

</div>

@endsection
