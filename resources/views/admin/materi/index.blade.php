@extends('layouts.admin')

@section('content')

<h2 class="text-2xl font-bold mb-4">
    Materi - {{ $kegiatan->judul }}
</h2>

@if(session('success'))
    <div class="mb-4 p-3 bg-green-100 text-green-700 rounded">
        {{ session('success') }}
    </div>
@endif

<div class="bg-white p-6 rounded-xl shadow mb-6">
    <form action="{{ route('materi.store', $kegiatan->id) }}"
          method="POST" enctype="multipart/form-data"
          class="space-y-4">
        @csrf

        <input type="text" name="judul"
               class="w-full border rounded px-3 py-2"
               placeholder="Judul Materi" required>

        <textarea name="deskripsi"
                  class="w-full border rounded px-3 py-2"
                  placeholder="Deskripsi"></textarea>

        <input type="file" name="file_pdf" class="w-full">

        <input type="url" name="video_url"
               class="w-full border rounded px-3 py-2"
               placeholder="Link Video (opsional)">

        <button class="bg-blue-600 text-white px-4 py-2 rounded">
            Simpan Materi
        </button>
    </form>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
@foreach($materis as $materi)
    <div class="bg-white p-4 rounded-xl shadow">
        <h3 class="font-semibold">{{ $materi->judul }}</h3>
        <p class="text-sm text-gray-600">{{ $materi->deskripsi }}</p>

        <div class="mt-2 space-x-2">
            @if($materi->file_pdf)
                <a href="{{ asset('storage/'.$materi->file_pdf) }}"
                   target="_blank"
                   class="text-blue-600 text-sm">
                    📄 PDF
                </a>
            @endif

            @if($materi->video_url)
                <a href="{{ $materi->video_url }}"
                   target="_blank"
                   class="text-red-600 text-sm">
                    ▶ Video
                </a>
            @endif
        </div>
    </div>
@endforeach
</div>

@endsection
