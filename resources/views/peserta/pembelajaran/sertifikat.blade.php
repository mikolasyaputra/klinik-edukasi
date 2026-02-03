@extends('layouts.user')

@section('title', 'Sertifikat')

@section('content')
<div class="p-6 max-w-4xl mx-auto">

    {{-- HEADER + BACK --}}
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold">
            🎓 Sertifikat Kegiatan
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

    {{-- KONTEN SERTIFIKAT --}}
    @if(!$sertifikat)
        <div class="bg-purple-50 border border-purple-200 rounded p-4">
            <p class="text-purple-700 font-medium">
                🎓 Sertifikat belum tersedia
            </p>
            <p class="text-sm text-purple-600 mt-1">
                Sertifikat akan muncul setelah admin mengunggah sertifikat kegiatan ini.
            </p>
        </div>
    @else
        <div class="bg-white border border-gray-200 rounded shadow p-6 flex items-center justify-between">
            <div>
                <p class="text-lg font-semibold text-gray-800">
                    Sertifikat {{ $kegiatan->judul }}
                </p>
            <p class="text-sm text-gray-500">
                Atas nama: <span class="font-semibold text-gray-700">
                    {{ $sertifikat->nama }}
                </span>
            </p>
            </div>

            <a href="{{ $sertifikat->file_url }}"
               target="_blank"
               class="px-5 py-2 bg-purple-600 text-white
                      rounded-lg font-semibold hover:bg-purple-700">
                📄 Buka Sertifikat
            </a>
        </div>
    @endif

</div>
@endsection
