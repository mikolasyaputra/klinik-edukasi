@extends('layouts.admin')

@section('title','Kelola Tugas')

@section('content')

<h2 class="text-2xl font-bold mb-4">
    Kelola Tugas – {{ $kegiatan->judul }}
</h2>

@if(session('success'))
<div class="bg-green-100 text-green-700 p-3 rounded mb-4">
    {{ session('success') }}
</div>
@endif

<form method="POST" action="/admin/kegiatan/{{ $kegiatan->id }}/tugas" class="mb-6">
    @csrf

    <input type="text"
           name="judul"
           placeholder="Judul Tugas"
           class="border p-2 w-full mb-2"
           required>

    <textarea name="deskripsi"
              placeholder="Deskripsi"
              class="border p-2 w-full mb-2"></textarea>

    <input type="date"
           name="deadline"
           class="border p-2 w-full mb-2">

    <button class="bg-blue-600 text-white px-4 py-2 rounded">
        Tambah Tugas
    </button>
</form>

<table class="w-full border">
    <tr class="bg-gray-100">
        <th class="border p-2">Judul</th>
        <th class="border p-2">Deadline</th>
    </tr>

    @forelse($tugas as $t)
    <tr>
        <td class="border p-2">{{ $t->judul }}</td>
        <td class="border p-2">{{ $t->deadline ?? '-' }}</td>
    </tr>
    @empty
    <tr>
        <td colspan="2" class="text-center p-4">
            Belum ada tugas
        </td>
    </tr>
    @endforelse
</table>

@endsection
