@extends('layouts.app')

@section('title','Edit Laporan')

@section('content')

<div class="mb-6 flex items-center justify-between">
    <div>
        <h1 class="text-2xl font-bold text-gray-800">
            ✏️ Edit Laporan Kegiatan
        </h1>
        <p class="text-gray-600 mt-1">
            Perbarui judul, deskripsi, atau file laporan PDF
        </p>
    </div>

    <a href="/narasumber/laporan"
       class="px-4 py-2 bg-gray-200 rounded hover:bg-gray-300">
        ← Kembali
    </a>
</div>

@if ($errors->any())
    <div class="mb-4 p-4 bg-red-100 text-red-700 rounded">
        <ul class="list-disc list-inside">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="bg-white rounded-xl shadow p-6 max-w-xl">

    <form action="/narasumber/laporan/{{ $laporan->id }}"
          method="POST"
          enctype="multipart/form-data">
        @csrf
        @method('PUT')

        {{-- KEGIATAN --}}
        <div class="mb-4">
            <label class="block text-sm font-medium mb-1">Kegiatan</label>
            <select name="kegiatan_id"
                    class="w-full border rounded p-2"
                    required>
                @foreach ($kegiatans as $k)
                    <option value="{{ $k->id }}"
                        {{ $laporan->kegiatan_id == $k->id ? 'selected' : '' }}>
                        {{ $k->judul }}
                    </option>
                @endforeach
            </select>
        </div>

        {{-- JUDUL --}}
        <div class="mb-4">
            <label class="block text-sm font-medium mb-1">
                Judul Laporan
            </label>
            <input type="text"
                   name="judul"
                   value="{{ old('judul', $laporan->judul) }}"
                   class="w-full border rounded p-2"
                   required>
        </div>

        {{-- DESKRIPSI --}}
        <div class="mb-4">
            <label class="block text-sm font-medium mb-1">
                Deskripsi
            </label>
            <textarea name="deskripsi"
                      class="w-full border rounded p-2"
                      rows="3">{{ old('deskripsi', $laporan->deskripsi) }}</textarea>
        </div>

        {{-- FILE --}}
        <div class="mb-4">
            <label class="block text-sm font-medium mb-1">
                Ganti File PDF (Opsional)
            </label>

            <input type="file"
                   name="file_pdf"
                   accept="application/pdf"
                   class="w-full border rounded p-2">

            @if($laporan->file_pdf)
                <p class="text-sm text-gray-600 mt-2">
                    📄 File saat ini:
                    <a href="{{ asset('storage/'.$laporan->file_pdf) }}"
                       target="_blank"
                       class="text-blue-600 underline">
                        Lihat PDF
                    </a>
                </p>
            @endif
        </div>

        {{-- BUTTON --}}
        <div class="flex gap-3">
            <button type="submit"
                    class="px-5 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                💾 Simpan Perubahan
            </button>

            <a href="/narasumber/laporan"
               class="px-5 py-2 bg-gray-300 rounded hover:bg-gray-400">
                Batal
            </a>
        </div>

    </form>
</div>

@endsection
