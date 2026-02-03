@extends('layouts.user')

@section('title','Dashboard Peserta')

@section('content')

<div class="max-w-7xl mx-auto px-6">

    <!-- PAGE HEADER -->
    <div class="mb-12">
    <h2 class="text-3xl font-bold text-blue-900 tracking-tight">
        👋 Halo, {{ auth()->user()->name }}
    </h2>
    <p class="text-gray-600 mt-1">
        Selamat Datang di Dashboard Peserta
    </p>
</div>


    <!-- STATISTICS -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-14">

        <!-- TOTAL -->
        <div class="relative rounded-2xl shadow-xl
                    bg-gradient-to-br from-blue-600 to-blue-800
                    p-8 text-white overflow-hidden">
            <p class="text-sm uppercase tracking-widest opacity-80">
                Total Pendaftaran
            </p>
            <p class="text-4xl font-extrabold mt-3">
                {{ $total }}
            </p>
            <div class="absolute -bottom-12 -right-12 w-32 h-32
                        bg-white/10 rounded-full"></div>
        </div>

        <!-- DITERIMA -->
        <div class="relative rounded-2xl shadow-xl
                    bg-gradient-to-br from-emerald-500 to-green-700
                    p-8 text-white overflow-hidden">
            <p class="text-sm uppercase tracking-widest opacity-80">
                Diterima
            </p>
            <p class="text-4xl font-extrabold mt-3">
                {{ $diterima }}
            </p>
            <div class="absolute -bottom-12 -right-12 w-32 h-32
                        bg-white/10 rounded-full"></div>
        </div>

        <!-- MENUNGGU -->
        <div class="relative rounded-2xl shadow-xl
                    bg-gradient-to-br from-yellow-300 to-yellow-500
                    p-8 text-blue-900 overflow-hidden">
            <p class="text-sm uppercase tracking-widest opacity-70">
                Menunggu
            </p>
            <p class="text-4xl font-extrabold mt-3">
                {{ $menunggu }}
            </p>
            <div class="absolute -bottom-12 -right-12 w-32 h-32
                        bg-white/30 rounded-full"></div>
        </div>

    </div>

    <!-- TABLE CARD -->
    <div class="bg-white rounded-2xl shadow-xl border border-gray-100 overflow-hidden">

        <!-- TABLE HEADER -->
        <div class="px-8 py-6 border-b flex items-center justify-between">
            <div>
                <h3 class="text-lg font-semibold text-blue-900">
                    Kegiatan yang Diikuti
                </h3>
                <p class="text-sm text-gray-500">
                    Riwayat pendaftaran kegiatan
                </p>
            </div>
        </div>

        <!-- TABLE -->
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 text-gray-700">
                    <tr>
                        <th class="px-6 py-4 text-left font-semibold">
                            Judul Kegiatan
                        </th>
                        <th class="px-6 py-4 text-left font-semibold">
                            Tanggal
                        </th>
                        <th class="px-6 py-4 text-left font-semibold">
                            Status
                        </th>
                        <th class="px-6 py-4 text-left font-semibold">
                            Aksi
                        </th>
                    </tr>
                </thead>

                <tbody class="divide-y">

                @forelse($pendaftarans as $p)
                    <tr class="hover:bg-blue-50/50 transition">

                        <!-- JUDUL -->
                        <td class="px-6 py-4 font-medium text-gray-800">
    {{ $p->kegiatan->judul ?? '-' }}
</td>

<td class="px-6 py-4 text-gray-600 whitespace-nowrap">
    {{ $p->kegiatan->tanggal ?? '-' }}
</td>
                        <!-- STATUS -->
                        <td class="px-6 py-4">
                            @if($p->status === 'diterima')
                                <span class="inline-flex px-3 py-1 rounded-full
                                             text-xs font-semibold
                                             bg-green-100 text-green-700">
                                    Diterima
                                </span>
                            @elseif($p->status === 'ditolak')
                                <span class="inline-flex px-3 py-1 rounded-full
                                             text-xs font-semibold
                                             bg-red-100 text-red-700">
                                    Ditolak
                                </span>
                            @else
                                <span class="inline-flex px-3 py-1 rounded-full
                                             text-xs font-semibold
                                             bg-yellow-100 text-yellow-700">
                                    Menunggu
                                </span>
                            @endif
                        </td>

                        <!-- AKSI -->
                        <td class="px-6 py-4">
                            @if($p->status === 'diterima')
                                <a href="/peserta/pembelajaran/{{ $p->kegiatan_id }}"
                                   class="inline-flex items-center
                                          px-4 py-2 rounded-lg
                                          bg-blue-600 text-white
                                          text-xs font-semibold
                                          hover:bg-blue-700 transition">
                                    Masuk Pembelajaran
                                </a>
                            @else
                                <span class="text-gray-400 text-xs italic">
                                    Tidak tersedia
                                </span>
                            @endif
                        </td>

                    </tr>
                @empty
                    <tr>
                        <td colspan="4"
                            class="px-6 py-14 text-center text-gray-500">
                            <p class="font-semibold text-lg">
                                Belum mengikuti kegiatan
                            </p>
                            <p class="text-sm mt-1">
                                Silakan mendaftar kegiatan yang tersedia
                            </p>
                        </td>
                    </tr>
                @endforelse

                </tbody>
            </table>
        </div>

    </div>

</div>

@endsection
