@extends('layouts.user')

@section('title', 'Evaluasi')

@section('content')
<div class="p-6 max-w-5xl mx-auto">

    {{-- HEADER + BACK --}}
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold text-blue-900">
                📊 Evaluasi Kegiatan
            </h1>
            <p class="text-sm text-gray-600 mt-1">
                Pretest & Posttest untuk mengukur pemahaman peserta
            </p>
        </div>

        <a href="{{ route('peserta.pembelajaran', $kegiatan->id) }}"
           class="px-4 py-2 bg-gray-200 hover:bg-gray-300
                  text-gray-800 rounded-lg text-sm font-medium">
            ← Kembali
        </a>
    </div>

    {{-- INFO KEGIATAN --}}
    <div class="bg-white rounded-xl shadow p-6 mb-8">
        <h2 class="text-lg font-semibold text-gray-800 mb-1">
            {{ $kegiatan->judul }}
        </h2>
        <p class="text-gray-600 text-sm">
            {{ $kegiatan->deskripsi }}
        </p>
    </div>

    {{-- LIST EVALUASI --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

    {{-- PRETEST --}}
<div class="bg-white rounded-xl shadow p-6 border">
    <div class="flex items-center justify-between mb-4">
        <h3 class="text-lg font-bold text-blue-900">
            📝 Pretest
        </h3>

        {{-- STATUS --}}
        <span class="px-3 py-1 rounded-full text-xs font-semibold
                     bg-yellow-100 text-yellow-700">
            Siap Dikerjakan
        </span>
    </div>

    <p class="text-sm text-gray-600 mb-4">
        Kerjakan pretest sebelum mengikuti pembelajaran
        untuk mengetahui kemampuan awal.
    </p>

    {{-- AKSI --}}
    <a href="{{ route('pretest.mulai', $kegiatan->id) }}"
       class="w-full inline-block text-center
              px-4 py-2 rounded-lg
              bg-blue-600 hover:bg-blue-700
              text-white text-sm font-semibold">
        ▶️ Mulai Pretest
    </a>
</div>


{{-- POSTTEST --}}
<div class="bg-white rounded-xl shadow p-6 border">
    <div class="flex items-center justify-between mb-4">
        <h3 class="text-lg font-bold text-green-700">
            🧠 Posttest
        </h3>

        {{-- STATUS --}}
        <span class="px-3 py-1 rounded-full text-xs font-semibold
                     bg-yellow-100 text-yellow-700">
            Siap Dikerjakan
        </span>
    </div>

    <p class="text-sm text-gray-600 mb-4">
        Kerjakan posttest setelah pembelajaran selesai
        untuk mengukur peningkatan pemahaman.
    </p>

    {{-- AKSI --}}
    <a href="{{ route('posttest.mulai', $kegiatan->id) }}"
       class="w-full inline-block text-center
              px-4 py-2 rounded-lg
              bg-green-600 hover:bg-green-700
              text-white text-sm font-semibold">
        ▶️ Mulai Posttest
    </a>
</div>



    </div>

    {{-- INFO TAMBAHAN --}}
    <div class="mt-8 bg-blue-50 border border-blue-200 rounded-lg p-4">
        <p class="text-blue-700 text-sm font-medium">
            ℹ️ Evaluasi akan dibuka oleh narasumber sesuai jadwal.
        </p>
    </div>

</div>
@endsection
