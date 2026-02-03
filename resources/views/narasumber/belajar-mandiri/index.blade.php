@extends('layouts.app')

@section('title','Belajar Mandiri')

@section('content')

<!-- HEADER -->
<div class="mb-10 flex flex-col md:flex-row md:items-center md:justify-between gap-4">

    <div>
        <span class="inline-block mb-2 px-3 py-1 rounded-full
                     bg-indigo-100 text-indigo-700 text-xs font-semibold">
            📘 Course Module
        </span>

        <h2 class="text-3xl font-extrabold text-blue-900">
            Belajar Mandiri
        </h2>

        <p class="text-gray-600 mt-1">
            {{ $kegiatan->judul }}
        </p>
    </div>

    <a href="/narasumber/kegiatan/{{ $kegiatan->id }}"
       class="inline-flex items-center gap-2
              px-4 py-2 rounded-xl
              bg-gray-100 text-gray-700
              hover:bg-gray-200 transition">
        ← Kembali ke Detail Kegiatan
    </a>

</div>

<!-- MODULE LIST -->
<div class="mb-6">
    <h3 class="text-xl font-bold text-gray-800">
        📂 Modul Pembelajaran
    </h3>
    <p class="text-gray-500 text-sm mt-1">
        Kelola konten pembelajaran mandiri yang dapat diakses peserta.
    </p>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 gap-6">

    <!-- MATERI -->
    <a href="/narasumber/kegiatan/{{ $kegiatan->id }}/materi"
       class="group bg-white rounded-2xl shadow
              hover:shadow-xl transition-all duration-300
              p-6 border border-gray-100">

        <div class="flex items-center justify-between mb-4">
            <span class="text-4xl">📚</span>
            <span class="text-xs font-semibold px-3 py-1 rounded-full
                         bg-green-100 text-green-700">
                Konten
            </span>
        </div>

        <h4 class="text-lg font-bold text-gray-800
                   group-hover:text-green-700 transition">
            Materi Pembelajaran
        </h4>

        <p class="text-sm text-gray-600 mt-2 mb-4">
            Upload dan kelola materi berupa dokumen, link, atau video pembelajaran.
        </p>

        <span class="text-green-700 font-semibold inline-flex items-center gap-1">
            Kelola Materi
            <span class="group-hover:translate-x-1 transition">→</span>
        </span>
    </a>

    <!-- TUGAS -->
    <a href="/narasumber/kegiatan/{{ $kegiatan->id }}/tugas"
       class="group bg-white rounded-2xl shadow
              hover:shadow-xl transition-all duration-300
              p-6 border border-gray-100">

        <div class="flex items-center justify-between mb-4">
            <span class="text-4xl">📝</span>
            <span class="text-xs font-semibold px-3 py-1 rounded-full
                         bg-yellow-100 text-yellow-700">
                Penugasan
            </span>
        </div>

        <h4 class="text-lg font-bold text-gray-800
                   group-hover:text-yellow-700 transition">
            Tugas Peserta
        </h4>

        <p class="text-sm text-gray-600 mt-2 mb-4">
            Buat, atur, dan nilai tugas yang harus dikerjakan oleh peserta.
        </p>

        <span class="text-yellow-700 font-semibold inline-flex items-center gap-1">
            Kelola Tugas
            <span class="group-hover:translate-x-1 transition">→</span>
        </span>
<div>
</div>

@endsection
