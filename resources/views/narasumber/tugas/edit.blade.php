@extends('layouts.app')

@section('title','Edit Tugas')

@section('content')

<div class="mb-6 flex justify-between items-center">
    <h2 class="text-2xl font-bold">
        ✏️ Edit Tugas
    </h2>

    <a href="/narasumber/kegiatan/{{ $tugas->kegiatan_id }}/tugas"
       class="px-4 py-2 bg-gray-200 rounded-lg text-sm font-semibold">
        ← Kembali
    </a>
</div>

<form action="/narasumber/tugas/{{ $tugas->id }}"
      method="POST"
      enctype="multipart/form-data"
      class="bg-white p-6 rounded-xl shadow space-y-4">

    @csrf
    @method('PUT')

    <div>
        <label class="block text-sm font-semibold">Judul Tugas</label>
        <input type="text"
               name="judul"
               value="{{ $tugas->judul }}"
               class="w-full border rounded-lg p-2"
               required>
    </div>

    <div>
        <label class="block text-sm font-semibold">Deskripsi</label>
        <textarea name="deskripsi"
                  rows="3"
                  class="w-full border rounded-lg p-2"
                  required>{{ $tugas->deskripsi }}</textarea>
    </div>

    <div>
        <label class="block text-sm font-semibold">Deadline</label>
        <input type="date"
               name="deadline"
               value="{{ $tugas->deadline }}"
               class="w-full border rounded-lg p-2"
               required>
    </div>

    <div>
        <label class="block text-sm font-semibold">
            Ganti File Soal (opsional)
        </label>

        @if($tugas->file_soal)
            <p class="text-sm mb-2">
                File saat ini:
                <a href="{{ asset('storage/'.$tugas->file_soal) }}"
                   target="_blank"
                   class="text-blue-600 font-semibold">
                    📥 Download
                </a>
            </p>
        @endif

        <input type="file"
               name="file_soal"
               class="w-full border rounded-lg p-2">
    </div>

    <div class="flex gap-3">
        <button type="submit"
                class="px-4 py-2 bg-green-600 text-white rounded-lg text-sm font-semibold">
            Simpan Perubahan
        </button>

        <a href="/narasumber/kegiatan/{{ $tugas->kegiatan_id }}/tugas"
           class="px-4 py-2 bg-gray-300 rounded-lg text-sm font-semibold">
            Batal
        </a>
    </div>

</form>

@endsection
