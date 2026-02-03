@extends('layouts.app')

@section('title','Sertifikat Narasumber')

@section('content')

<div class="mb-6 flex items-center justify-between">
    <div>
        <h1 class="text-2xl font-bold text-gray-800">
            Sertifikat Narasumber
        </h1>
        <p class="text-gray-600 mt-1">
            Sertifikat tersedia untuk kegiatan yang telah selesai
        </p>
    </div>

    <a href="/narasumber/dashboard"
       class="px-4 py-2 bg-gray-200 rounded-lg hover:bg-gray-300">
        ← Kembali ke Dashboard
    </a>
</div>

<div class="bg-white rounded-xl shadow overflow-hidden">
    <table class="min-w-full border-collapse">
        <thead class="bg-gray-100">
            <tr>
                <th class="px-4 py-3 text-left text-sm font-semibold">No</th>
                <th class="px-4 py-3 text-left text-sm font-semibold">Judul Kegiatan</th>
                <th class="px-4 py-3 text-left text-sm font-semibold">Tanggal</th>
                <th class="px-4 py-3 text-left text-sm font-semibold">Status</th>
                <th class="px-4 py-3 text-left text-sm font-semibold">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y">
        @forelse ($kegiatan as $item)
            <tr>
                <td class="px-4 py-3">{{ $loop->iteration }}</td>
                <td class="px-4 py-3 font-medium">{{ $item->judul }}</td>
                <td class="px-4 py-3">
                    {{ \Carbon\Carbon::parse($item->tanggal)->translatedFormat('d F Y') }}
                </td>
                <td class="px-4 py-3">
                    <span class="px-2 py-1 text-xs rounded bg-green-100 text-green-700">
                        Selesai
                    </span>
                </td>
                <td class="px-4 py-3">
                    <a href="#"
                       class="inline-block px-3 py-1 text-sm bg-blue-600 text-white rounded hover:bg-blue-700">
                        Unduh Sertifikat
                    </a>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="5" class="px-4 py-6 text-center text-gray-500">
                    Belum ada sertifikat tersedia.
                </td>
            </tr>
        @endforelse
        </tbody>
    </table>
</div>

@endsection
