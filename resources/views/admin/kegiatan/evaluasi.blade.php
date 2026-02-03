@extends('layouts.admin')

@section('title','Evaluasi Kegiatan')

@section('content')

@php
    $evaluasi = $evaluasi ?? collect();
@endphp

<h2 class="text-2xl font-bold mb-4">Evaluasi Kegiatan</h2>

<form method="POST" class="mb-6">
    @csrf

    <select name="tipe" class="border p-2 w-full mb-2" required>
        <option value="">-- Pilih Tipe --</option>
        <option value="pre">Pre-Test</option>
        <option value="post">Post-Test</option>
    </select>

    <textarea name="pertanyaan"
              placeholder="Pertanyaan evaluasi"
              class="border p-2 w-full mb-2"
              required></textarea>

    <button class="bg-indigo-600 text-white px-4 py-2 rounded">
        Tambah Soal
    </button>
</form>

<table class="w-full border">
    <tr class="bg-gray-100">
        <th class="border p-2">Tipe</th>
        <th class="border p-2">Pertanyaan</th>
    </tr>

    @foreach($evaluasi as $e)
    <tr>
        <td class="border p-2 uppercase">{{ $e->tipe }}</td>
        <td class="border p-2">{{ $e->pertanyaan }}</td>
    </tr>
    @endforeach
</table>

@endsection
