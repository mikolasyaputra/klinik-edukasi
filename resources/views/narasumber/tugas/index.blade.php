@extends('layouts.app')

@section('title','Tugas Kegiatan')

@section('content')

<div class="mb-6 flex justify-between items-center">
    <h2 class="text-2xl font-bold">
        📝 Tugas – {{ $kegiatan->judul }}
    </h2>

    <a href="/narasumber/kegiatan/{{ $kegiatan->id }}/belajar-mandiri"
       class="px-4 py-2 bg-gray-200 rounded-lg text-sm font-semibold">
        ← Kembali
    </a>
</div>

@if(session('success'))
    <div class="mb-4 p-4 bg-green-100 text-green-700 rounded-lg">
        {{ session('success') }}
    </div>
@endif

{{-- FORM TAMBAH --}}
<div class="bg-white p-6 rounded-xl shadow mb-8">
    <h3 class="font-bold mb-4">➕ Tambah Tugas</h3>

    <form method="POST"
          action="/narasumber/kegiatan/{{ $kegiatan->id }}/tugas"
          enctype="multipart/form-data"
          class="space-y-4">
        @csrf

        <input type="text" name="judul" placeholder="Judul tugas"
               class="w-full border p-2 rounded-lg" required>

        <textarea name="deskripsi" rows="3"
                  class="w-full border p-2 rounded-lg"
                  placeholder="Deskripsi tugas" required></textarea>

        <input type="date" name="deadline"
               class="w-full border p-2 rounded-lg" required>

        <input type="file" name="file_soal"
               class="w-full border p-2 rounded-lg">

        <button class="px-4 py-2 bg-green-600 text-white rounded-lg">
            Simpan
        </button>
    </form>
</div>

{{-- LIST TUGAS --}}
<div class="bg-white p-6 rounded-xl shadow">
    <h3 class="font-bold mb-4">📄 Daftar Tugas</h3>

    @forelse($tugas as $item)
        <div class="border-b py-4 flex justify-between">
            <div>
                <h4 class="font-semibold">{{ $item->judul }}</h4>
                <p class="text-sm text-gray-600">{{ $item->deskripsi }}</p>
                <p class="text-sm text-red-600">
                    Deadline: {{ $item->deadline }}
                </p>

                @if($item->file_soal)
                    <a href="{{ asset('storage/'.$item->file_soal) }}"
                       target="_blank"
                       class="text-blue-600 text-sm font-semibold">
                        📥 Download Soal
                    </a>
                @endif
            </div>

            <div class="flex gap-2">

    {{-- TOMBOL NILAI (INI KUNCI SEMUANYA) --}}
    <a href="/narasumber/tugas/{{ $item->id }}/nilai"
       class="px-3 py-1 bg-orange-600 text-white rounded text-sm">
        Nilai
    </a>

    <a href="/narasumber/tugas/{{ $item->id }}/edit"
       class="px-3 py-1 bg-yellow-500 text-white rounded text-sm">
        Edit
    </a>

    <form method="POST"
          action="/narasumber/tugas/{{ $item->id }}"
          onsubmit="return confirm('Yakin hapus tugas ini?')">
        @csrf
        @method('DELETE')
        <button class="px-3 py-1 bg-red-600 text-white rounded text-sm">
            Hapus
        </button>
    </form>
</div>
        </div>
    @empty
        <p class="text-gray-500">Belum ada tugas.</p>
    @endforelse
</div>

@endsection
