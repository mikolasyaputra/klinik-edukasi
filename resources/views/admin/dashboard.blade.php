@extends('layouts.admin')

@section('title','Dashboard Admin')

@section('content')

<div class="min-h-screen bg-gradient-to-br from-slate-50 via-white to-yellow-50 p-6">

    <!-- HEADER -->
    <div class="mb-10 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <h1 class="text-3xl font-extrabold text-blue-900 tracking-tight">
                Dashboard Administrator
            </h1>
            <p class="text-gray-600 mt-1">
                Sistem Klinik Edukasi Online · BGTK Riau
            </p>
        </div>

        <div class="text-sm text-gray-600 text-right">
    <div id="clock" class="font-semibold text-blue-900"></div>
    <div class="text-xs">
        {{ now()->translatedFormat('l, d F Y') }}
    </div>
</div>

    </div>

    <!-- STATISTIC CARDS -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-12">

        <!-- TOTAL KEGIATAN -->
        <div class="relative overflow-hidden rounded-2xl shadow-lg
                    bg-gradient-to-br from-blue-700 to-blue-900 p-6 text-white">
            <p class="text-sm opacity-80">Total Kegiatan</p>
            <h2 class="text-4xl font-extrabold mt-2">
                {{ $totalKegiatan ?? 0 }}
            </h2>
            <span class="text-xs opacity-70">Seluruh periode</span>
            <div class="absolute -right-8 -bottom-8 w-32 h-32 bg-white/10 rounded-full"></div>
        </div>

        <!-- TOTAL PESERTA -->
        <div class="relative overflow-hidden rounded-2xl shadow-lg
                    bg-gradient-to-br from-yellow-400 to-yellow-500 p-6 text-blue-900">
            <p class="text-sm opacity-80">Total Peserta</p>
            <h2 class="text-4xl font-extrabold mt-2">
                {{ $totalPeserta ?? 0 }}
            </h2>
            <span class="text-xs opacity-70">Terdaftar</span>
            <div class="absolute -right-8 -bottom-8 w-32 h-32 bg-white/30 rounded-full"></div>
        </div>

        <!-- TOTAL NARASUMBER -->
        <div class="relative overflow-hidden rounded-2xl shadow-lg
                    bg-gradient-to-br from-indigo-700 to-indigo-900 p-6 text-white">
            <p class="text-sm opacity-80">Total Narasumber</p>
            <h2 class="text-4xl font-extrabold mt-2">
                {{ $totalNarasumber ?? 0 }}
            </h2>
            <span class="text-xs opacity-70">Aktif</span>
            <div class="absolute -right-8 -bottom-8 w-32 h-32 bg-white/10 rounded-full"></div>
        </div>

        <!-- KEGIATAN AKTIF -->
        <div class="relative overflow-hidden rounded-2xl shadow-lg
                    bg-gradient-to-br from-amber-500 to-orange-500 p-6 text-blue-900">
            <p class="text-sm opacity-80">Kegiatan Aktif</p>
            <h2 class="text-4xl font-extrabold mt-2">
                {{ $kegiatanAktif ?? 0 }}
            </h2>
            <span class="text-xs opacity-70">Sedang berlangsung</span>
            <div class="absolute -right-8 -bottom-8 w-32 h-32 bg-white/30 rounded-full"></div>
        </div>

    </div>

    <!-- ADMIN CONTROL CENTER -->
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-blue-900">
            🧭 Pusat Kontrol Admin
        </h2>
        <p class="text-gray-600 text-sm mt-1">
            Kelola seluruh data, pengguna, dan aktivitas sistem.
        </p>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">

        @php
        $menus = [
            ['title'=>'Verifikasi Akun','desc'=>'Persetujuan akun peserta & narasumber','url'=>'/admin/verifikasi-akun'],
            ['title'=>'Data Narasumber','desc'=>'Manajemen data narasumber','url'=>'/admin/narasumber'],
            ['title'=>'Kelola Kegiatan','desc'=>'Tambah, ubah, dan atur kegiatan','url'=>'/admin/kegiatan'],
            ['title'=>'Monitoring & Laporan','desc'=>'Pantau laporan kegiatan','url'=>'/admin/laporan'],
            ['title'=>'Manajemen Sertifikat','desc'=>'Kelola sertifikat peserta','url'=>'/admin/sertifikat'],
            ['title'=>'Data Peserta','desc'=>'Riwayat dan data peserta','url'=>'/admin/peserta'],
        ];
        @endphp

        @foreach($menus as $menu)
        <a href="{{ $menu['url'] }}"
           class="group relative bg-white rounded-2xl p-6 shadow-md
                  hover:shadow-xl transition-all duration-300 overflow-hidden">

            <!-- TOP ACCENT -->
            <div class="absolute inset-x-0 top-0 h-1
                        bg-gradient-to-r from-blue-700 to-yellow-400"></div>

            <h3 class="text-lg font-bold text-blue-900
                       group-hover:text-blue-700 transition">
                {{ $menu['title'] }}
            </h3>

            <p class="text-sm text-gray-600 mt-1 leading-relaxed">
                {{ $menu['desc'] }}
            </p>

            <span class="inline-flex items-center gap-1
                         text-sm font-semibold text-blue-700 mt-4">
                Kelola
                <span class="group-hover:translate-x-1 transition">→</span>
            </span>

            <!-- GLOW -->
            <div class="absolute -bottom-10 -right-10
                        w-32 h-32 bg-yellow-300/20
                        rounded-full blur-2xl
                        opacity-0 group-hover:opacity-100 transition"></div>

        </a>
        @endforeach

    </div>

</div>
<script>
    function updateClock() {
        const now = new Date();
        const hours = String(now.getHours()).padStart(2, '0');
        const minutes = String(now.getMinutes()).padStart(2, '0');
        const seconds = String(now.getSeconds()).padStart(2, '0');

        document.getElementById('clock').innerHTML =
            `${hours}:${minutes}:${seconds} WIB`;
    }

    setInterval(updateClock, 1000);
    updateClock();
</script>

@endsection
