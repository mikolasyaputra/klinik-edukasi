@extends('layouts.app')

@section('title','Pengumpulan Tugas')

@section('content')

<!-- HEADER -->
<div class="mb-8 flex justify-between items-center">
    <div>
        <h2 class="text-2xl font-bold text-blue-900">
            📥 Pengumpulan Tugas – {{ $kegiatan->judul }}
        </h2>
        <p class="text-gray-600 text-sm">
            Monitoring pengumpulan tugas peserta
        </p>
    </div>

    <a href="/narasumber/kegiatan/{{ $kegiatan->id }}"
       class="px-4 py-2 bg-gray-200 rounded-lg text-sm font-semibold hover:bg-gray-300">
        ← Kembali
    </a>
</div>

<!-- INFO -->
<div class="mb-6 bg-yellow-50 border border-yellow-200 rounded-xl p-5">
    <p class="text-yellow-800 text-sm">
        Halaman ini menampilkan status pengumpulan tugas peserta.
        Fitur detail pengumpulan, penilaian, dan unduhan file akan dikembangkan.
    </p>
</div>

<!-- PLACEHOLDER TABLE -->
<div class="bg-white p-6 rounded-xl shadow">

    <table class="w-full border-collapse">
        <thead>
            <tr class="border-b text-left text-sm text-gray-600">
                <th class="py-2">Nama Peserta</th>
                <th class="py-2">Judul Tugas</th>
                <th class="py-2">Status</th>
                <th class="py-2">Waktu Upload</th>
                <th class="py-2">Aksi</th>
            </tr>
        </thead>
        <tbody>
            <tr class="border-b text-sm">
                <td class="py-3 text-gray-500">—</td>
                <td class="py-3 text-gray-500">—</td>
                <td class="py-3 text-gray-500">—</td>
                <td class="py-3 text-gray-500">—</td>
                <td class="py-3 text-gray-400">
                    Detail
                </td>
            </tr>
        </tbody>
    </table>

    <p class="text-xs text-gray-400 mt-4">
        *Data akan tampil setelah peserta mengumpulkan tugas
    </p>

</div>

@endsection
