@extends('layouts.user')

@section('title','Upload Tugas')

@section('content')
<div class="max-w-xl mx-auto p-6">

    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold">
            📤 Upload Tugas
        </h2>

        <a href="javascript:history.back()"
           class="px-4 py-2 bg-gray-200 rounded-lg text-sm font-semibold">
            ← Kembali
        </a>
    </div>

    <div class="bg-white rounded-xl shadow p-6">

        <h3 class="font-semibold text-lg mb-2">
            {{ $tugas->judul }}
        </h3>

        <p class="text-gray-600 mb-4">
            {{ $tugas->deskripsi }}
        </p>

        @if(session('success'))
            <div class="mb-4 p-3 bg-green-100 text-green-700 rounded">
                {{ session('success') }}
            </div>
        @endif

        <form method="POST"
              action="/peserta/tugas/{{ $tugas->id }}/upload"
              enctype="multipart/form-data"
              class="space-y-4">
            @csrf

            <div>
                <label class="block text-sm font-medium mb-1">
                    File Jawaban (PDF / DOC / ZIP)
                </label>
                <input type="file" name="file_jawaban"
                       class="w-full border p-2 rounded" required>
            </div>

            <button class="px-5 py-2 bg-green-600 text-white rounded-lg">
                📤 Upload Jawaban
            </button>
        </form>

    </div>
</div>
@endsection
