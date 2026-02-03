@extends('layouts.user')

@section('title','Belajar Mandiri')

@section('content')

<div class="max-w-7xl mx-auto px-6">

    <!-- HEADER + BACK -->
    <div class="mb-8 flex justify-between items-center">
        <div>
            <h2 class="text-3xl font-extrabold text-blue-900">
                📘 Belajar Mandiri
            </h2>
            <p class="text-gray-600 mt-1">
                {{ $kegiatan->judul }}
            </p>
        </div>

        <a href="/peserta/pembelajaran/{{ $kegiatan->id }}"
           class="px-5 py-2 rounded-xl bg-gray-200
                  text-gray-800 font-semibold hover:bg-gray-300">
            ← Kembali ke Pembelajaran
        </a>
    </div>

    <!-- LIST MATERI -->
    <div class="space-y-6">

        @forelse($kegiatan->materi as $m)
        <div class="bg-white rounded-2xl shadow border p-6">

            <!-- JUDUL -->
            <h3 class="text-lg font-bold text-blue-900 mb-1">
                {{ $m->judul }}
            </h3>

            <p class="text-sm text-gray-600 mb-4">
                {{ $m->deskripsi }}
            </p>

            <!-- AKSES MATERI -->
            <div class="flex flex-wrap gap-4 mb-6">
                @if($m->file_pdf)
                    <a href="{{ asset('storage/'.$m->file_pdf) }}"
                       target="_blank"
                       class="px-4 py-2 rounded-xl
                              bg-blue-600 text-white text-sm font-semibold
                              hover:bg-blue-700">
                        📄 Buka Modul (PDF)
                    </a>
                @endif

                @if($m->video_url)
                    <a href="{{ $m->video_url }}"
                       target="_blank"
                       class="px-4 py-2 rounded-xl
                              bg-red-600 text-white text-sm font-semibold
                              hover:bg-red-700">
                        ▶️ Tonton Video
                    </a>
                @endif
            </div>

            <!-- LATIHAN -->
            <div class="border-t pt-4 mt-4">
                <h4 class="font-semibold text-gray-800 mb-2">
                    📝 Latihan Mandiri
                </h4>

                @if($m->latihan->count())
                    @foreach($m->latihan as $latihan)
                    <a href="{{ route('latihan.mulai', $m->id) }}"
   class="px-4 py-2 rounded-xl bg-green-600 text-white
          text-sm font-semibold hover:bg-green-700">
    Mulai Latihan →
</a>

                    @endforeach
                @else
                    <p class="text-sm text-gray-500">
                        Belum ada latihan
                    </p>
                @endif
            </div>

        </div>
        @empty
        <div class="bg-white rounded-xl shadow p-8 text-center text-gray-500">
            Belum ada materi pembelajaran
        </div>
        @endforelse

    </div>

</div>

@endsection
