@extends('layouts.admin')

@section('title','Kelola Tugas')

@section('content')

@php
    $tugas = $tugas ?? collect();
@endphp

<h2 class="text-2xl font-bold mb-4">Kelola Tugas</h2>

<form method="POST" class="mb-6">
    @csrf
    <input type="text" name="judul" placeholder="Judul Tugas"
           class="border p-2 w-full mb-2" required>

    <textarea name="deskripsi" placeholder="Deskripsi"
              class="border p-2 w-full mb-2"></textarea>

    <input type="date" name="deadline"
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

    @foreach($tugas as $t)
    <tr>
        <td class="border p-2">{{ $t->judul }}</td>
        <td class="border p-2">{{ $t->deadline }}</td>
    </tr>
    @endforeach
</table>

@endsection
