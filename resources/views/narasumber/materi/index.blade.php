@extends('layouts.app')

@section('title','Materi Kegiatan')

@section('content')

<div class="mb-6 flex items-center justify-between">
    <h1 class="text-2xl font-bold text-gray-800">
        📚 Materi – {{ $kegiatan->judul }}
    </h1>

    <a href="/narasumber/kegiatan/{{ $kegiatan->id }}/belajar-mandiri"
       class="px-4 py-2 bg-gray-200 rounded-lg hover:bg-gray-300 text-sm font-semibold">
        ← Kembali
    </a>
</div>

{{-- ALERT --}}
@if(session('success'))
    <div class="mb-4 p-4 bg-green-100 text-green-700 rounded-lg">
        {{ session('success') }}
    </div>
@endif

{{-- FORM UPLOAD --}}
<div class="bg-white p-6 rounded-xl shadow mb-8">
    <h2 class="text-lg font-bold mb-4">➕ Upload Materi</h2>

    <form action="/narasumber/kegiatan/{{ $kegiatan->id }}/materi"
          method="POST"
          enctype="multipart/form-data"
          class="space-y-4">

        @csrf

        <div>
            <label class="block text-sm font-semibold mb-1">Judul Materi</label>
            <input type="text" name="judul" required
                   class="w-full border rounded-lg p-2">
        </div>

        <div>
            <label class="block text-sm font-semibold mb-1">Deskripsi</label>
            <textarea name="deskripsi"
                      class="w-full border rounded-lg p-2"
                      rows="3"></textarea>
        </div>

        <div>
            <label class="block text-sm font-semibold mb-1">File PDF (opsional)</label>
            <input type="file" name="file_pdf" accept=".pdf"
                   class="w-full border rounded-lg p-2">
        </div>

        <div>
            <label class="block text-sm font-semibold mb-1">Link Video (opsional)</label>
            <input type="url" name="video_url"
                   class="w-full border rounded-lg p-2"
                   placeholder="https://youtube.com/...">
        </div>

        <button type="submit"
                class="px-4 py-2 bg-green-600 text-white rounded-lg text-sm font-semibold">
            Simpan Materi
        </button>
    </form>
</div>

{{-- LIST MATERI --}}
<div class="bg-white p-6 rounded-xl shadow">
    <h2 class="text-lg font-bold mb-4">📄 Daftar Materi</h2>

    @forelse($materis as $materi)
        <div class="border-b py-4 flex justify-between items-start">

            {{-- INFO MATERI --}}
            <div>
                <h3 class="font-semibold">{{ $materi->judul }}</h3>

                @if($materi->deskripsi)
                    <p class="text-sm text-gray-600">
                        {{ $materi->deskripsi }}
                    </p>
                @endif

                <div class="mt-2 flex gap-4 text-sm">
                    @if($materi->file_pdf)
                        <a href="{{ asset('storage/'.$materi->file_pdf) }}"
                           target="_blank"
                           class="text-blue-600 font-semibold">
                            📥 Download PDF
                        </a>
                    @endif

                    @if($materi->video_url)
                        <a href="{{ $materi->video_url }}"
                           target="_blank"
                           class="text-red-600 font-semibold">
                            ▶️ Tonton Video
                        </a>
                    @endif
                </div>
            </div>

            {{-- AKSI --}}
<div class="flex gap-2 flex-wrap">

    <!-- KELOLA LATIHAN -->
    <a href="{{ route('narasumber.latihan.index', $materi->id) }}"
       class="px-3 py-1 bg-blue-600 text-white rounded text-sm font-semibold
              hover:bg-blue-700">
        🧠 Latihan
    </a>

    <!-- EDIT -->
    <a href="/narasumber/materi/{{ $materi->id }}/edit"
       class="px-3 py-1 bg-yellow-500 text-white rounded text-sm font-semibold
              hover:bg-yellow-600">
        ✏️ Edit
    </a>

    <!-- HAPUS -->
    <form action="/narasumber/materi/{{ $materi->id }}"
          method="POST"
          onsubmit="return confirm('Yakin hapus materi ini?')">
        @csrf
        @method('DELETE')
        <button type="submit"
                class="px-3 py-1 bg-red-600 text-white rounded text-sm font-semibold
                       hover:bg-red-700">
            🗑️ Hapus
        </button>
    </form>

</div>

        </div>
    @empty
        <p class="text-gray-500">Belum ada materi.</p>
    @endforelse
</div>


@endsection
