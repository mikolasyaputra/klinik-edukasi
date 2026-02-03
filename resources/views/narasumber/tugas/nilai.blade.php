@extends('layouts.app')

@section('title','Penilaian Tugas')

@section('content')

<!-- HEADER -->
<div class="mb-6 flex justify-between items-center">
    <h2 class="text-2xl font-bold">
        📝 Penilaian Tugas – {{ $tugas->judul }}
    </h2>

    <a href="/narasumber/kegiatan/{{ $tugas->kegiatan_id }}/tugas"
       class="px-4 py-2 bg-gray-200 rounded-lg text-sm font-semibold hover:bg-gray-300">
        ← Kembali
    </a>
</div>

@if(session('success'))
<div class="mb-4 p-3 bg-green-100 text-green-700 rounded">
    {{ session('success') }}
</div>
@endif

<p class="text-sm text-gray-600 mb-4">
    Daftar jawaban peserta untuk tugas ini. Silakan beri nilai pada jawaban yang masuk.
</p>

<table class="w-full bg-white rounded shadow text-sm">
    <thead class="bg-gray-100">
        <tr>
            <th class="p-3 text-left">Peserta</th>
            <th class="p-3 text-center">Jawaban</th>
            <th class="p-3 text-center">Nilai</th>
            <th class="p-3 text-center">Aksi</th>
        </tr>
    </thead>
    <tbody>
    @forelse($jawaban as $j)
<tr class="border-t">
    <td class="p-3">{{ $j->user->name }}</td>

    <td class="p-3 text-center">
        <a href="{{ asset('storage/'.$j->file_jawaban) }}"
           target="_blank"
           class="text-blue-600 font-semibold">
           Lihat
        </a>
    </td>

    <td class="p-3 text-center">
        {{ $j->nilai ?? '-' }}
    </td>

    <td class="p-3 text-center">
        @if(is_null($j->nilai))
        <form method="POST"
              action="{{ route('narasumber.jawaban.nilai.store', $j->id) }}"
              class="flex gap-2 justify-center">
            @csrf

            <input type="number" name="nilai"
                   min="0" max="100"
                   class="border w-20 px-2 rounded"
                   placeholder="0-100"
                   required>

            <button class="bg-blue-600 text-white px-3 py-1 rounded text-xs">
                Simpan
            </button>
        </form>
        @else
            <span class="text-green-600 font-semibold">
                ✔ Dinilai
            </span>
        @endif
    </td>
</tr>
@empty

        <tr>
            <td colspan="4" class="p-4 text-center text-gray-500">
                Belum ada jawaban peserta
            </td>
        </tr>
        @endforelse
    </tbody>
</table>

@endsection
