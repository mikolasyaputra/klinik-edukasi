@extends('layouts.app')

@section('title','Edit Materi')

@section('content')

<h2 class="text-2xl font-bold mb-6">✏️ Edit Materi</h2>

<form action="/narasumber/materi/{{ $materi->id }}"
      method="POST"
      enctype="multipart/form-data"
      class="bg-white p-6 rounded-xl shadow space-y-4">

    @csrf
    @method('PUT')

    <div>
        <label class="block text-sm font-semibold">Judul</label>
        <input type="text" name="judul" value="{{ $materi->judul }}"
               class="w-full border rounded-lg p-2" required>
    </div>

    <div>
        <label class="block text-sm font-semibold">Deskripsi</label>
        <textarea name="deskripsi"
                  class="w-full border rounded-lg p-2"
                  rows="3">{{ $materi->deskripsi }}</textarea>
    </div>

    <div>
        <label class="block text-sm font-semibold">Ganti PDF (opsional)</label>
        <input type="file" name="file_pdf"
               class="w-full border rounded-lg p-2">
    </div>

    <div>
        <label class="block text-sm font-semibold">Link Video</label>
        <input type="url" name="video_url"
               value="{{ $materi->video_url }}"
               class="w-full border rounded-lg p-2">
    </div>

    <div class="flex gap-3">
        <button type="submit"
                class="px-4 py-2 bg-green-600 text-white rounded-lg text-sm">
            Simpan
        </button>

        <a href="/narasumber/kegiatan/{{ $kegiatan->id }}/materi"
           class="px-4 py-2 bg-gray-300 rounded-lg text-sm">
            Batal
        </a>
    </div>

</form>

@endsection
