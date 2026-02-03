@extends('layouts.user')

@section('title', 'Tugas')

@section('content')
<div class="p-6 max-w-4xl mx-auto">

    {{-- HEADER + BACK --}}
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold">
            Tugas Kegiatan
        </h1>

        <a href="{{ route('peserta.pembelajaran', $kegiatan->id) }}"
           class="px-4 py-2 bg-gray-200 hover:bg-gray-300
                  text-gray-800 rounded-lg text-sm font-medium">
            ← Kembali
        </a>
    </div>

    {{-- INFO KEGIATAN --}}
    <div class="bg-white rounded-xl shadow p-6 mb-6">
        <h2 class="text-lg font-semibold mb-2">
            {{ $kegiatan->judul }}
        </h2>

        <p class="text-gray-600">
            {{ $kegiatan->deskripsi }}
        </p>
    </div>

    {{-- FLASH MESSAGE --}}
    @if(session('success'))
        <div class="bg-green-50 border border-green-200
                    text-green-700 rounded-lg p-4 mb-6">
            {{ session('success') }}
        </div>
    @endif

    {{-- DAFTAR TUGAS --}}
    @foreach($tugas as $item)
    @php
    $pengumpulan = $item->pengumpulan->first();
@endphp
        <div class="bg-white rounded-xl shadow p-6 mb-5">

            <div class="flex justify-between items-start">
                <div>
                    <h3 class="text-lg font-semibold mb-1">
                        {{ $item->judul }}
                    </h3>

                    <p class="text-gray-600 mb-2">
                        {{ $item->deskripsi }}
                    </p>

                    <p class="text-sm text-gray-500">
                        Deadline:
                        <span class="font-medium">
                            {{ \Carbon\Carbon::parse($item->deadline)->format('d M Y') }}
                        </span>
                    </p>
                </div>

                {{-- STATUS --}}
                @if($pengumpulan)
                    <span class="inline-flex px-3 py-1 rounded-full text-xs font-semibold
                        {{ $pengumpulan->status === 'terlambat'
                            ? 'bg-red-100 text-red-700'
                            : 'bg-green-100 text-green-700' }}">
                        {{ ucfirst($pengumpulan->status) }}
                    </span>
                @else
                    <span class="inline-flex px-3 py-1 rounded-full text-xs font-semibold
                                bg-gray-200 text-gray-700">
                        Belum Upload
                    </span>
                @endif

            </div>

            {{-- DOWNLOAD SOAL --}}
            @if($item->file_soal)
                <a href="{{ asset('storage/'.$item->file_soal) }}"
                   target="_blank"
                   class="inline-block mt-4 px-4 py-2
                          bg-blue-600 hover:bg-blue-700
                          text-white rounded-lg text-sm font-semibold">
                    📥 Download Soal
                </a>
            @endif

            {{-- JAWABAN SUDAH DIUPLOAD --}}
            @if($pengumpulan)
                <div class="mt-4 p-4 bg-gray-50 rounded-lg border">
                    <p class="text-sm font-medium text-gray-700">
                        📎 Jawaban kamu:
                    </p>

                    <a href="{{ asset('storage/'.$pengumpulan->file_jawaban) }}"
                       target="_blank"
                       class="text-blue-600 font-semibold text-sm">
                        📥 Download Jawaban
                    </a>

                    <p class="text-xs text-gray-500 mt-1">
                        Diupload pada {{ $pengumpulan->waktu_kumpul }}
                    </p>
                </div>
            @endif

            {{-- FORM UPLOAD --}}
            <form method="POST"
                  action="/peserta/tugas/{{ $item->id }}/upload"
                  enctype="multipart/form-data"
                  class="mt-4 border-t pt-4 space-y-3">
                @csrf

                <label class="block text-sm font-medium text-gray-700">
                    Upload / Upload Ulang Jawaban
                </label>

                <input type="file" name="file_jawaban"
                       class="block w-full text-sm border rounded-lg p-2">

                @if(now()->gt($item->deadline))
                    <p class="text-sm text-red-600 italic">
                        ⚠️ Upload akan ditandai terlambat
                    </p>
                @endif

                <button type="submit"
                        class="px-5 py-2 bg-green-600 hover:bg-green-700
                               text-white rounded-lg text-sm font-semibold">
                    📤 Upload Jawaban
                </button>
            </form>

        </div>
    @endforeach

</div>
@endsection
