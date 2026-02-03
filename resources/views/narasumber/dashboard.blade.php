@extends('layouts.app')

@section('title','Dashboard Narasumber')

@section('content')
<!-- WAKTU & TANGGAL -->
<div class="mb-4 flex items-center justify-between">
    <div class="text-sm text-gray-600">
        <span id="tanggal-hari" class="font-semibold"></span>
        <span class="mx-2">•</span>
        <span id="jam" class="font-mono"></span> WIB
    </div>
</div>

<!-- HEADER -->
<div class="mb-8">
    <h2 class="text-3xl font-extrabold text-gray-800">
        Dashboard Narasumber
    </h2>
    <p class="text-gray-600 mt-1">
        Selamat datang kembali,
        <span class="font-semibold text-blue-700">
            {{ $user->name ?? 'Narasumber' }}
        </span>
    </p>
</div>

<!-- STATS / INFO CARD -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-10">

    <!-- KEGIATAN -->
    <div class="bg-gradient-to-br from-blue-600 to-blue-700
                text-white rounded-2xl p-6 shadow-lg">
        <div class="text-sm uppercase tracking-wide opacity-80">
            Kegiatan
        </div>
        <div class="text-4xl font-extrabold mt-2">
            {{ $jumlahKegiatan ?? 0 }}
        </div>
        <div class="text-sm mt-1 opacity-90">
            Yang Diampu
        </div>
    </div>

    <!-- MATERI -->
    <div class="bg-gradient-to-br from-green-600 to-green-700
                text-white rounded-2xl p-6 shadow-lg">
        <div class="text-sm uppercase tracking-wide opacity-80">
            Materi
        </div>
        <div class="text-4xl font-extrabold mt-2">
            {{ $jumlahMateri ?? 0 }}
        </div>
        <div class="text-sm mt-1 opacity-90">
            Per Kegiatan
        </div>
    </div>

    <!-- EVALUASI -->
    <div class="bg-gradient-to-br from-yellow-500 to-yellow-600
                text-white rounded-2xl p-6 shadow-lg">
        <div class="text-sm uppercase tracking-wide opacity-80">
            Evaluasi
        </div>
        <div class="text-4xl font-extrabold mt-2">
            {{ $jumlahEvaluasi ?? 0 }}
        </div>
        <div class="text-sm mt-1 opacity-90">
            Peserta
        </div>
    </div>

    <!-- SERTIFIKAT -->
    <div class="bg-gradient-to-br from-purple-600 to-purple-700
                text-white rounded-2xl p-6 shadow-lg">
        <div class="text-sm uppercase tracking-wide opacity-80">
            Sertifikat
        </div>
        <div class="text-4xl font-extrabold mt-2">✔</div>
        <div class="text-sm mt-1 opacity-90">
            Narasumber
        </div>
    </div>

</div>

<!-- LMS MENU -->
<div class="mb-6">
    <h3 class="text-xl font-bold text-gray-800">
        📘 Manajemen Pembelajaran
    </h3>
    <p class="text-gray-500 text-sm mt-1">
        Kelola kegiatan, materi, dan dokumen pendukung pembelajaran.
    </p>
</div>

<div class="grid grid-cols-1 md:grid-cols-3 gap-6">

    <!-- KEGIATAN -->
    <a href="/narasumber/kegiatan"
       class="group bg-white rounded-2xl shadow
              hover:shadow-xl transition-all duration-300
              p-6 border border-gray-100">

        <div class="flex items-center justify-between mb-4">
            <span class="text-3xl">📌</span>
            <span class="text-xs font-semibold px-3 py-1 rounded-full
                         bg-blue-100 text-blue-700">
                Course
            </span>
        </div>

        <h4 class="text-lg font-bold text-gray-800
                   group-hover:text-blue-700 transition">
            Data Kegiatan
        </h4>

        <p class="text-gray-600 text-sm mt-2 mb-4">
            Kelola kegiatan atau kelas yang Anda ampu sebagai narasumber.
        </p>

        <span class="text-blue-700 font-semibold inline-flex items-center gap-1">
            Kelola Kegiatan
            <span class="group-hover:translate-x-1 transition">→</span>
        </span>
    </a>

    <!-- SERTIFIKAT -->
    <a href="/narasumber/sertifikat"
       class="group bg-white rounded-2xl shadow
              hover:shadow-xl transition-all duration-300
              p-6 border border-gray-100">

        <div class="flex items-center justify-between mb-4">
            <span class="text-3xl">🧾</span>
            <span class="text-xs font-semibold px-3 py-1 rounded-full
                         bg-purple-100 text-purple-700">
                Dokumen
            </span>
        </div>

        <h4 class="text-lg font-bold text-gray-800
                   group-hover:text-purple-700 transition">
            Sertifikat Narasumber
        </h4>

        <p class="text-gray-600 text-sm mt-2 mb-4">
            Akses dan unduh sertifikat kegiatan yang telah Anda ikuti.
        </p>

        <span class="text-purple-700 font-semibold inline-flex items-center gap-1">
            Lihat Sertifikat
            <span class="group-hover:translate-x-1 transition">→</span>
        </span>
    </a>

    <!-- LAPORAN -->
    <a href="/narasumber/laporan"
       class="group bg-white rounded-2xl shadow
              hover:shadow-xl transition-all duration-300
              p-6 border border-gray-100">

        <div class="flex items-center justify-between mb-4">
            <span class="text-3xl">⬆️</span>
            <span class="text-xs font-semibold px-3 py-1 rounded-full
                         bg-gray-200 text-gray-700">
                Tugas
            </span>
        </div>

        <h4 class="text-lg font-bold text-gray-800
                   group-hover:text-gray-700 transition">
            Upload Laporan
        </h4>

        <p class="text-gray-600 text-sm mt-2 mb-4">
            Unggah laporan pelaksanaan kegiatan sesuai ketentuan.
        </p>

        <span class="text-gray-700 font-semibold inline-flex items-center gap-1">
            Upload Laporan
            <span class="group-hover:translate-x-1 transition">→</span>
        </span>
    </a>

    <!-- KEAMANAN AKUN -->
    <a href="/narasumber/password"
       class="group bg-white rounded-2xl shadow
              hover:shadow-xl transition-all duration-300
              p-6 border border-gray-100">

        <div class="flex items-center justify-between mb-4">
            <span class="text-3xl">🔐</span>
            <span class="text-xs font-semibold px-3 py-1 rounded-full
                         bg-red-100 text-red-700">
                Akun
            </span>
        </div>

        <h4 class="text-lg font-bold text-gray-800
                   group-hover:text-red-700 transition">
            Keamanan Akun
        </h4>

        <p class="text-gray-600 text-sm mt-2 mb-4">
            Ganti password akun narasumber Anda secara mandiri.
        </p>

        <span class="text-red-700 font-semibold inline-flex items-center gap-1">
            Ganti Password
            <span class="group-hover:translate-x-1 transition">→</span>
        </span>
    </a>

</div>
<script>
    function updateWaktu() {
        const now = new Date();

        const hari = [
            "Minggu", "Senin", "Selasa", "Rabu",
            "Kamis", "Jumat", "Sabtu"
        ];

        const bulan = [
            "Januari", "Februari", "Maret", "April",
            "Mei", "Juni", "Juli", "Agustus",
            "September", "Oktober", "November", "Desember"
        ];

        const namaHari = hari[now.getDay()];
        const tanggal = now.getDate().toString().padStart(2, '0');
        const namaBulan = bulan[now.getMonth()];
        const tahun = now.getFullYear();

        const jam = now.getHours().toString().padStart(2, '0');
        const menit = now.getMinutes().toString().padStart(2, '0');
        const detik = now.getSeconds().toString().padStart(2, '0');

        document.getElementById('tanggal-hari').innerText =
            `${namaHari}, ${tanggal} ${namaBulan} ${tahun}`;

        document.getElementById('jam').innerText =
            `${jam}:${menit}:${detik}`;
    }

    updateWaktu();
    setInterval(updateWaktu, 1000);
</script>

@endsection
