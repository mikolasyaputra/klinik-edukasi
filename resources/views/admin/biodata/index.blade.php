@extends('layouts.admin')

@section('title','Biodata Peserta')

@section('content')

{{-- HEADER + BACK --}}
<div class="mb-6 flex items-center justify-between">
    <div>
        <h2 class="text-3xl font-bold text-blue-900">
            Biodata & TTD Peserta
        </h2>
        <p class="text-gray-600">
            Kegiatan: <b>{{ $kegiatan->judul }}</b>
        </p>
    </div>

    <a href="{{ url()->previous() }}"
       class="inline-flex items-center gap-2
              px-4 py-2 bg-gray-200 hover:bg-gray-300
              text-gray-800 rounded-lg text-sm font-semibold">
        ← Kembali
    </a>
</div>

<div class="bg-white rounded-xl shadow border overflow-x-auto">

<table class="w-full text-sm">
<thead class="bg-gray-100 text-gray-700">
<tr>
    <th class="px-4 py-3">Nama</th>
    <th class="px-4 py-3">NIP</th>
    <th class="px-4 py-3">Instansi</th>
    <th class="px-4 py-3">No HP</th>
    <th class="px-4 py-3 text-center">Status</th>
    <th class="px-4 py-3 text-center">TTD</th>
    <th class="px-4 py-3 text-center">Aksi</th>
</tr>
</thead>

<tbody class="divide-y">
@forelse($biodata as $b)
<tr class="hover:bg-gray-50">

    <td class="px-4 py-3 font-semibold">
        {{ $b->user->name }}
    </td>

    <td class="px-4 py-3">
        {{ $b->nip ?? '-' }}
    </td>

    <td class="px-4 py-3">
        {{ $b->instansi }}
    </td>

    <td class="px-4 py-3">
        {{ $b->no_hp }}
    </td>

    <td class="px-4 py-3 text-center">
        @if($b->status === 'sudah_ttd')
            <span class="px-3 py-1 bg-green-100 text-green-700 rounded-full text-xs font-semibold">
                Sudah TTD
            </span>
        @else
            <span class="px-3 py-1 bg-red-100 text-red-700 rounded-full text-xs font-semibold">
                Belum TTD
            </span>
        @endif
    </td>

    <td class="px-4 py-3 text-center">
        @if($b->ttd_base64)
            <img src="{{ $b->ttd_base64 }}"
                 class="h-14 mx-auto border rounded bg-white">
        @else
            <span class="text-gray-400 text-xs">Belum ada</span>
        @endif
    </td>

    <td class="px-4 py-3 text-center space-x-1">
        {{-- DETAIL --}}
        <a href="{{ route('admin.biodata.show', [$kegiatan->id, $b->user_id]) }}"
           class="inline-block px-3 py-1 bg-blue-600 text-white rounded text-xs font-semibold">
            Detail
        </a>

        {{-- PDF --}}
        <a href="{{ route('admin.biodata.pdf', [$kegiatan->id, $b->user_id]) }}"
           target="_blank"
           class="inline-block px-3 py-1 bg-red-600 text-white rounded text-xs font-semibold">
            PDF
        </a>

        {{-- PRINT --}}
        <a href="{{ route('admin.biodata.print', [$kegiatan->id, $b->user_id]) }}"
           target="_blank"
           class="inline-block px-3 py-1 bg-gray-700 text-white rounded text-xs font-semibold">
            Print
        </a>
    </td>

</tr>
@empty
<tr>
    <td colspan="7" class="text-center py-8 text-gray-500">
        Belum ada biodata peserta
    </td>
</tr>
@endforelse
</tbody>
</table>

</div>

@endsection
