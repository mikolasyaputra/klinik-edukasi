@extends('layouts.app')

@section('title','Detail Kegiatan')

@section('content')

<!-- COURSE HEADER -->
<div class="mb-10 flex flex-col md:flex-row md:items-center md:justify-between gap-4">

    <div>
        <span class="inline-block mb-2 px-3 py-1 rounded-full
                     bg-blue-100 text-blue-700 text-xs font-semibold">
            📘 Course / Kegiatan
        </span>

        <h2 class="text-3xl font-extrabold text-blue-900">
            {{ $kegiatan->judul }}
        </h2>

        <p class="text-gray-500 mt-1">
            📅 {{ \Carbon\Carbon::parse($kegiatan->tanggal)->translatedFormat('d F Y') }}
        </p>
    </div>

    <a href="/narasumber/kegiatan"
       class="inline-flex items-center gap-2
              px-4 py-2 rounded-xl
              bg-gray-100 text-gray-700
              hover:bg-gray-200 transition">
        ← Kembali ke Daftar Kegiatan
    </a>

</div>

<!-- COURSE TOOLS -->
<div class="mb-6">
    <h3 class="text-xl font-bold text-gray-800">
        🧩 Fitur Pembelajaran
    </h3>
    <p class="text-gray-500 text-sm mt-1">
        Kelola materi, diskusi, evaluasi, dan aktivitas peserta dalam kegiatan ini.
    </p>
</div>

<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">

    <!-- BELAJAR MANDIRI -->
    <a href="/narasumber/kegiatan/{{ $kegiatan->id }}/belajar-mandiri"
       class="group bg-white rounded-2xl shadow
              hover:shadow-xl transition-all duration-300
              p-6 border border-gray-100">

        <div class="flex items-center justify-between mb-4">
            <span class="text-3xl">📘</span>
            <span class="text-xs font-semibold px-3 py-1 rounded-full
                         bg-indigo-100 text-indigo-700">
                Materi
            </span>
        </div>

        <h4 class="text-lg font-bold text-gray-800
                   group-hover:text-indigo-700 transition">
            Belajar Mandiri
        </h4>

        <p class="text-sm text-gray-600 mt-2 mb-4">
            Kelola materi pembelajaran dan tugas mandiri peserta.
        </p>

        <span class="text-indigo-700 font-semibold inline-flex items-center gap-1">
            Kelola Materi
            <span class="group-hover:translate-x-1 transition">→</span>
        </span>
    </a>
<!-- PENDAMPINGAN -->
<a href="/narasumber/kegiatan/{{ $kegiatan->id }}/pendampingan"
   class="group bg-white rounded-2xl shadow
          hover:shadow-xl transition-all duration-300
          p-6 border border-gray-100">

    <div class="flex items-center justify-between mb-4">
        <span class="text-3xl">🧑‍🏫</span>
        <span class="text-xs font-semibold px-3 py-1 rounded-full
                     bg-purple-100 text-purple-700">
            Sesi
        </span>
    </div>

    <h4 class="text-lg font-bold text-gray-800
               group-hover:text-purple-700 transition">
        Pendampingan
    </h4>

    <p class="text-sm text-gray-600 mt-2 mb-4">
        Kelola sesi pendampingan, jadwal, dan aktivitas tatap muka.
    </p>

    <span class="text-purple-700 font-semibold inline-flex items-center gap-1">
        Kelola Pendampingan
        <span class="group-hover:translate-x-1 transition">→</span>
    </span>
</a>


    <!-- DISKUSI -->
    <a href="/narasumber/kegiatan/{{ $kegiatan->id }}/diskusi"
       class="group bg-white rounded-2xl shadow
              hover:shadow-xl transition-all duration-300
              p-6 border border-gray-100">

        <div class="flex items-center justify-between mb-4">
            <span class="text-3xl">💬</span>
            <span class="text-xs font-semibold px-3 py-1 rounded-full
                         bg-blue-100 text-blue-700">
                Forum
            </span>
        </div>

        <h4 class="text-lg font-bold text-gray-800
                   group-hover:text-blue-700 transition">
            Diskusi & Tanya Jawab
        </h4>

        <p class="text-sm text-gray-600 mt-2 mb-4">
            Menjawab pertanyaan dan berdiskusi dengan peserta.
        </p>

        <span class="text-blue-700 font-semibold inline-flex items-center gap-1">
            Lihat Diskusi
            <span class="group-hover:translate-x-1 transition">→</span>
        </span>
    </a>

    <!-- EVALUASI -->
    <a href="/narasumber/kegiatan/{{ $kegiatan->id }}/evaluasi"
       class="group bg-white rounded-2xl shadow
              hover:shadow-xl transition-all duration-300
              p-6 border border-gray-100">

        <div class="flex items-center justify-between mb-4">
            <span class="text-3xl">📝</span>
            <span class="text-xs font-semibold px-3 py-1 rounded-full
                         bg-yellow-100 text-yellow-700">
                Penilaian
            </span>
        </div>

        <h4 class="text-lg font-bold text-gray-800
                   group-hover:text-yellow-700 transition">
            Evaluasi Peserta
        </h4>

        <p class="text-sm text-gray-600 mt-2 mb-4">
            Lakukan penilaian hasil belajar dan evaluasi peserta.
        </p>

        <span class="text-yellow-700 font-semibold inline-flex items-center gap-1">
            Kelola Evaluasi
            <span class="group-hover:translate-x-1 transition">→</span>
        </span>
    </a>

</div>

@endsection
