@extends('layouts.app')

@section('title','Upload Laporan')

@section('content')

<div class="mb-6 flex items-center justify-between">
    <div>
        <h1 class="text-2xl font-bold text-gray-800">
            Upload Laporan Kegiatan (PDF)
        </h1>
        <p class="text-gray-600 mt-1">
            Upload laporan kegiatan dalam bentuk PDF
        </p>
    </div>

    <a href="/narasumber/dashboard"
       class="px-4 py-2 bg-gray-200 rounded hover:bg-gray-300">
        ← Kembali ke Dashboard
    </a>
</div>

@if (session('success'))
    <div class="mb-6 p-3 bg-green-100 text-green-700 rounded">
        {{ session('success') }}
    </div>
@endif

<!-- GRID -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-8">

    <!-- ================= FORM UPLOAD ================= -->
    <div class="bg-white rounded-xl shadow p-6">

        <form action="/narasumber/laporan" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="mb-4">
                <label class="block text-sm font-medium mb-1">Kegiatan</label>
                <select name="kegiatan_id" class="w-full border rounded p-2" required>
                    <option value="">-- Pilih Kegiatan --</option>
                    @foreach ($kegiatans as $item)
                        <option value="{{ $item->id }}">
                            {{ $item->judul }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium mb-1">Judul Laporan</label>
                <input type="text" name="judul"
                       class="w-full border rounded p-2"
                       required>
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium mb-1">Deskripsi</label>
                <textarea name="deskripsi"
                          class="w-full border rounded p-2"
                          rows="3"></textarea>
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium mb-1">File Laporan (PDF)</label>
                <input type="file" name="file_pdf"
                       accept="application/pdf"
                       class="w-full border rounded p-2"
                       required>
            </div>

            <button type="submit"
                    class="w-full px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                Upload PDF
            </button>
        </form>
    </div>

    <!-- ================= LIST LAPORAN ================= -->
    <div class="bg-white rounded-xl shadow p-6">

        <h2 class="text-lg font-semibold mb-4">
            📂 Laporan Saya
        </h2>

        @if($laporans->count())
            <div class="space-y-4">
                @foreach($laporans as $laporan)
                    <div class="border rounded-lg p-4 flex items-center justify-between bg-gray-50">
                        <div>
                            <p class="font-semibold text-gray-800">
                                {{ $laporan->judul }}
                            </p>
                            <p class="text-sm text-gray-600">
                                {{ $laporan->kegiatan->judul ?? '-' }}
                            </p>
                            <p class="text-xs text-gray-500">
                                Upload: {{ $laporan->created_at->format('d M Y') }}
                            </p>
                        </div>

                        <div class="flex items-center gap-2">
    <a href="{{ asset('storage/'.$laporan->file_pdf) }}"
       target="_blank"
       class="px-3 py-2 text-sm bg-blue-600 text-white rounded hover:bg-blue-700">
        📄 Lihat
    </a>

    <a href="/narasumber/laporan/{{ $laporan->id }}/edit"
       class="px-3 py-2 text-sm bg-yellow-500 text-white rounded hover:bg-yellow-600">
        ✏️ Edit
    </a>

    <form action="/narasumber/laporan/{{ $laporan->id }}"
          method="POST"
          onsubmit="return confirm('Yakin hapus laporan ini?')">
        @csrf
        @method('DELETE')
        <button type="submit"
                class="px-3 py-2 text-sm bg-red-600 text-white rounded hover:bg-red-700">
            🗑 Hapus
        </button>
    </form>
</div>
</div>
                @endforeach
            </div>
        @else
            <p class="text-sm text-gray-500">
                Belum ada laporan yang diupload.
            </p>
        @endif
    </div>

</div>

@endsection
