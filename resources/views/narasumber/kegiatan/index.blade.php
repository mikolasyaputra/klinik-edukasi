@extends('layouts.app')

@section('title','Data Kegiatan')

@section('content')

<!-- HEADER -->
<div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-8">
    <div>
        <h1 class="text-3xl font-extrabold text-gray-800">
            📘 Data Kegiatan Narasumber
        </h1>
        <p class="text-gray-600 mt-1">
            Daftar kelas atau kegiatan yang Anda ampu sebagai narasumber.
        </p>
    </div>

    <a href="/narasumber/dashboard"
       class="inline-flex items-center gap-2
              px-4 py-2 rounded-xl
              bg-gray-100 text-gray-700
              hover:bg-gray-200 transition">
        ← Kembali ke Dashboard
    </a>
</div>

<!-- TABLE CARD -->
<div class="bg-white rounded-2xl shadow-lg overflow-hidden">

    <div class="overflow-x-auto">
        <table class="min-w-full border-collapse">

            <!-- TABLE HEAD -->
            <thead class="bg-slate-50 border-b">
                <tr>
                    <th class="px-6 py-4 text-left text-sm font-semibold text-gray-600">
                        #
                    </th>
                    <th class="px-6 py-4 text-left text-sm font-semibold text-gray-600">
                        Nama Kegiatan
                    </th>
                    <th class="px-6 py-4 text-left text-sm font-semibold text-gray-600">
                        Tanggal
                    </th>
                    <th class="px-6 py-4 text-left text-sm font-semibold text-gray-600">
                        Status
                    </th>
                    <th class="px-6 py-4 text-left text-sm font-semibold text-gray-600">
                        Aksi
                    </th>
                </tr>
            </thead>

            <!-- TABLE BODY -->
            <tbody class="divide-y">

            @forelse ($kegiatan as $item)
                <tr class="hover:bg-slate-50 transition">

                    <td class="px-6 py-4 text-gray-500">
                        {{ $loop->iteration }}
                    </td>

                    <td class="px-6 py-4">
                        <div class="font-semibold text-gray-800">
                            {{ $item->judul }}
                        </div>
                        <div class="text-xs text-gray-400">
                            Kegiatan / Course
                        </div>
                    </td>

                    <td class="px-6 py-4 text-gray-600">
                        {{ \Carbon\Carbon::parse($item->tanggal)->translatedFormat('d F Y') }}
                    </td>

                    <td class="px-6 py-4">
                    @php
                        $hariIni = \Carbon\Carbon::today();
                        $tanggalKegiatan = \Carbon\Carbon::parse($item->tanggal);
                        $status = $tanggalKegiatan->lt($hariIni) ? 'Selesai' : 'Berjalan';
                    @endphp
                    <span class="inline-flex items-center px-3 py-1
                        text-xs font-semibold rounded-full
                        {{ $status == 'Selesai'
                            ? 'bg-green-100 text-green-700'
                            : 'bg-yellow-100 text-yellow-700' }}">
                        ● {{ $status }}
                    </span>
                    </td>
                    <td class="px-6 py-4">
                        <a href="/narasumber/kegiatan/{{ $item->id }}"
                           class="inline-flex items-center gap-1
                                  text-blue-700 font-semibold
                                  hover:text-blue-900">
                            Detail
                            <span>→</span>
                        </a>
                    </td>

                </tr>
            @empty
                <tr>
                    <td colspan="5" class="px-6 py-10 text-center text-gray-500">
                        Belum ada kegiatan yang Anda ampu.
                    </td>
                </tr>
            @endforelse

            </tbody>
        </table>
    </div>

</div>

@endsection
