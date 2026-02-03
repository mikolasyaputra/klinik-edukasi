@extends('layouts.app')

@section('title','Kelola Evaluasi')

@section('content')

<div class="max-w-6xl mx-auto px-6">

    <!-- HEADER -->
    <div class="mb-8 flex justify-between items-center">
        <div>
            <h2 class="text-2xl font-bold text-blue-900">
                📊 Evaluasi – {{ $kegiatan->judul }}
            </h2>
            <p class="text-sm text-gray-600 mt-1">
                Kelola pretest & posttest peserta
            </p>
        </div>

        <a href="/narasumber/kegiatan/{{ $kegiatan->id }}"
           class="px-4 py-2 rounded-lg bg-gray-200 hover:bg-gray-300">
            ← Kembali
        </a>
    </div>

    <!-- CARD PRETEST & POSTTEST -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

        <!-- PRETEST -->
        <div class="bg-white rounded-xl shadow p-6 border">
            <h3 class="text-lg font-bold text-blue-800 mb-2">
                📝 Pretest
            </h3>

            <p class="text-sm text-gray-600 mb-4">
                Tes awal untuk mengukur kemampuan awal peserta.
            </p>

            <div class="flex gap-3">
                <a href="/narasumber/kegiatan/{{ $kegiatan->id }}/pretest"
                   class="px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-semibold">
                    Kelola Soal
                </a>

                <form method="POST"
                      action="/narasumber/kegiatan/{{ $kegiatan->id }}/pretest/toggle">
                    @csrf
                    <button class="px-4 py-2 bg-green-600 text-white rounded-lg text-sm">
                        Buka Pretest
                    </button>
                </form>
            </div>
        </div>

        <!-- POSTTEST -->
        <div class="bg-white rounded-xl shadow p-6 border">
            <h3 class="text-lg font-bold text-green-700 mb-2">
                🧠 Posttest
            </h3>

            <p class="text-sm text-gray-600 mb-4">
                Tes akhir untuk mengukur peningkatan pemahaman.
            </p>

            <div class="flex gap-3">
                <a href="/narasumber/kegiatan/{{ $kegiatan->id }}/posttest"
                   class="px-4 py-2 bg-green-600 text-white rounded-lg text-sm font-semibold">
                    Kelola Soal
                </a>

                <form method="POST"
                      action="/narasumber/kegiatan/{{ $kegiatan->id }}/posttest/toggle">
                    @csrf
                    <button class="px-4 py-2 bg-blue-600 text-white rounded-lg text-sm">
                        Buka Posttest
                    </button>
                </form>
            </div>
        </div>

<!-- REKAP NILAI -->
<div class="bg-white rounded-xl shadow p-6 border">
    <h3 class="text-lg font-bold text-purple-900 mb-2">
        📊 Rekap Evaluasi
    </h3>
    <p class="text-sm text-gray-600 mb-4">
        Lihat hasil evaluasi dan rekap nilai peserta.
    </p>

    <a href="/narasumber/kegiatan/{{ $kegiatan->id }}/rekap"
       class="inline-block px-4 py-2 bg-purple-600 text-white rounded-lg text-sm font-semibold hover:bg-purple-700 transition">
        Lihat Rekap
    </a>
</div>
<!-- PENILAIAN TUGAS -->
<div class="bg-white rounded-xl shadow p-6 border">
        <h3 class="text-lg font-bold text-orange-900 mb-2">
            📝 Penilaian Tugas
        </h3>
        <p class="text-sm text-gray-600 mb-4">
            Nilai tugas yang telah dikumpulkan oleh peserta.
        </p>
        
        <a href="/narasumber/kegiatan/{{ $kegiatan->id }}/tugas"
   class="inline-block px-4 py-2 bg-orange-600 text-white rounded-lg text-sm font-semibold hover:bg-orange-700 transition">
   Pilih Tugas untuk Dinilai
</a>
    </div>
@endsection
