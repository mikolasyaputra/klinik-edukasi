@extends('layouts.user')

@section('title','Pembelajaran')

@section('content')

<div class="max-w-7xl mx-auto px-6">

    <!-- HEADER -->
    <div class="mb-10 flex justify-between items-center">
        <div>
            <h2 class="text-3xl font-extrabold text-blue-900 tracking-tight">
                {{ $kegiatan->judul }}
            </h2>
            <p class="text-gray-600 mt-2">
                Pembelajaran Klinik Edukasi BGTK Riau
            </p>
        </div>

        <a href="/peserta/dashboard"
           class="px-5 py-2 rounded-xl bg-gray-200
                  text-gray-800 font-semibold hover:bg-gray-300">
            ← Kembali ke Dashboard
        </a>
    </div>

    <!-- CARD UTAMA -->
    <div class="bg-white rounded-3xl shadow-xl p-8 border mb-10">
        <h3 class="text-xl font-bold text-blue-900 mb-4">
            Selamat Datang di Pembelajaran 👋
        </h3>
        <p class="text-gray-600">
            Silakan pilih menu pembelajaran di bawah ini untuk mulai belajar,
            mengikuti pendampingan, mengerjakan tugas, evaluasi, melihat penilaian,
            hingga mengunduh sertifikat.
        </p>
    </div>

    <!-- CARD MENU PEMBELAJARAN -->
    <div class="bg-white rounded-3xl shadow-xl p-8 border mb-10">
        <h3 class="text-xl font-bold text-blue-900 mb-6">
            🚀 Mulai Pembelajaran
        </h3>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

            <!-- BELAJAR MANDIRI -->
            <a href="/peserta/pembelajaran/{{ $kegiatan->id }}/belajar-mandiri"
               class="group block p-6 rounded-2xl border
                      hover:border-blue-500 hover:shadow-lg transition">
                <div class="flex items-center gap-4">
                    <div class="text-4xl">📘</div>
                    <div>
                        <h4 class="font-bold text-lg group-hover:text-blue-700">
                            Belajar Mandiri
                        </h4>
                        <p class="text-sm text-gray-600">
                            Materi, modul PDF, video, dan latihan mandiri
                        </p>
                    </div>
                </div>
            </a>

            <!-- PENDAMPINGAN -->
            <a href="/peserta/pembelajaran/{{ $kegiatan->id }}/pendampingan"
               class="group block p-6 rounded-2xl border
                      hover:border-blue-500 hover:shadow-lg transition">
                <div class="flex items-center gap-4">
                    <div class="text-4xl">🤝</div>
                    <div>
                        <h4 class="font-bold text-lg group-hover:text-blue-700">
                            Pendampingan
                        </h4>
                        <p class="text-sm text-gray-600">
                            Diskusi dan bimbingan dengan narasumber
                        </p>
                    </div>
                </div>
            </a>

            <!-- TUGAS -->
            <a href="/peserta/pembelajaran/{{ $kegiatan->id }}/tugas"
               class="group block p-6 rounded-2xl border
                      hover:border-blue-500 hover:shadow-lg transition">
                <div class="flex items-center gap-4">
                    <div class="text-4xl">📝</div>
                    <div>
                        <h4 class="font-bold text-lg group-hover:text-blue-700">
                            Tugas
                        </h4>
                        <p class="text-sm text-gray-600">
                            Kerjakan dan unggah tugas pembelajaran
                        </p>
                    </div>
                </div>
            </a>

            <!-- EVALUASI -->
            <a href="/peserta/pembelajaran/{{ $kegiatan->id }}/evaluasi"
               class="group block p-6 rounded-2xl border
                      hover:border-blue-500 hover:shadow-lg transition">
                <div class="flex items-center gap-4">
                    <div class="text-4xl">📊</div>
                    <div>
                        <h4 class="font-bold text-lg group-hover:text-blue-700">
                            Evaluasi
                        </h4>
                        <p class="text-sm text-gray-600">
                            Uji pemahaman melalui evaluasi
                        </p>
                    </div>
                </div>
            </a>

            <!-- PENILAIAN -->
            <a href="/peserta/pembelajaran/{{ $kegiatan->id }}/penilaian"
               class="group block p-6 rounded-2xl border
                      hover:border-blue-500 hover:shadow-lg transition">
                <div class="flex items-center gap-4">
                    <div class="text-4xl">🏆</div>
                    <div>
                        <h4 class="font-bold text-lg group-hover:text-blue-700">
                            Penilaian
                        </h4>
                        <p class="text-sm text-gray-600">
                            Lihat hasil dan nilai pembelajaran
                        </p>
                    </div>
                </div>
            </a>
            <!-- BIODATA & TANDA TANGAN -->
            <a href="{{ route('peserta.biodata', $kegiatan->id) }}"
            class="group block p-6 rounded-2xl border
                    hover:border-blue-500 hover:shadow-lg transition">
                <div class="flex items-center gap-4">
                    <div class="text-4xl">✍️</div>
                    <div>
                        <h4 class="font-bold text-lg group-hover:text-blue-700">
                            Biodata & Tanda Tangan
                        </h4>
                        <p class="text-sm text-gray-600">
                            Lengkapi biodata dan tanda tangan peserta
                        </p>
                    </div>
                </div>
            </a>

            <!-- SERTIFIKAT -->
            <a href="/peserta/pembelajaran/{{ $kegiatan->id }}/sertifikat"
               class="group block p-6 rounded-2xl border
                      hover:border-blue-500 hover:shadow-lg transition">
                <div class="flex items-center gap-4">
                    <div class="text-4xl">🎓</div>
                    <div>
                        <h4 class="font-bold text-lg group-hover:text-blue-700">
                            Sertifikat
                        </h4>
                        <p class="text-sm text-gray-600">
                            Unduh sertifikat setelah selesai pembelajaran
                        </p>
                    </div>
                </div>
            </a>

        </div>
    </div>

    <!-- INFO KEGIATAN -->
    <div class="bg-white rounded-3xl shadow-xl p-8 border">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div>
                <p class="text-sm text-gray-500">Tanggal</p>
                <p class="font-semibold text-lg">{{ $kegiatan->tanggal }}</p>
            </div>

            <div>
                <p class="text-sm text-gray-500">Jumlah Sesi</p>
                <p class="font-semibold text-lg">
                    {{ $kegiatan->sesi->count() }} Sesi
                </p>
            </div>

            <div>
                <p class="text-sm text-gray-500">Status</p>
                <span class="inline-block px-4 py-1.5 rounded-full
                             bg-green-100 text-green-700 font-semibold">
                    Aktif
                </span>
            </div>
        </div>
    </div>

</div>

@endsection
