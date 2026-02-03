@extends('layouts.admin')

@section('title','Detail Narasumber')

@section('content')
<div class="p-6">

    {{-- INFO NARASUMBER --}}
    <h2 class="text-lg font-semibold mb-1">
        {{ $narasumber->name }}
    </h2>

    <p class="text-sm text-gray-600 mb-4">
        {{ $narasumber->email }}
    </p>

    <h3 class="font-semibold mb-2">
        Kegiatan yang Diampu
    </h3>

    {{-- TABEL KEGIATAN --}}
    <table class="w-full border text-sm">
        <tr class="bg-gray-100">
            <th class="border p-2">Judul</th>
            <th class="border p-2">Tanggal</th>
            <th class="border p-2">Status</th>
        </tr>

        @forelse($kegiatans as $k)
        <tr>
            <td class="border p-2">
                {{ $k->judul }}
            </td>
            <td class="border p-2">
                {{ $k->tanggal }}
            </td>
            <td class="border p-2">
                {{ ucfirst($k->status) }}
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="3"
                class="border p-4 text-center text-gray-500">
                Belum ada kegiatan
            </td>
        </tr>
        @endforelse
    </table>

    <a href="/admin/narasumber"
       class="inline-block mt-4 px-4 py-2 border rounded">
        ← Kembali
    </a>

</div>
@endsection
