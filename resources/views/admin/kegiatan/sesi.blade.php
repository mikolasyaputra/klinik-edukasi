@extends('layouts.admin')

@section('title','Kelola Sesi Kegiatan')

@section('content')

<div class="max-w-4xl bg-white rounded-2xl shadow-xl p-8">

    <h2 class="text-2xl font-bold text-blue-900 mb-6">
        Kelola Sesi – {{ $kegiatan->judul }}
    </h2>

    @if(session('success'))
        <div class="mb-4 bg-green-50 text-green-700 px-4 py-3 rounded-xl">
            {{ session('success') }}
        </div>
    @endif

    <!-- FORM TAMBAH SESI -->
    <form method="POST" action="/admin/kegiatan/{{ $kegiatan->id }}/sesi"
          class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-8">
        @csrf

        <input type="text" name="nama_sesi"
               placeholder="Sesi 1"
               required
               class="rounded-xl border-gray-300">

        <input type="url" name="zoom_link"
               placeholder="Link Zoom (opsional)"
               class="rounded-xl border-gray-300">

        <input type="time" name="waktu_mulai"
               required
               class="rounded-xl border-gray-300">

        <input type="time" name="waktu_selesai"
               required
               class="rounded-xl border-gray-300">

        <button type="submit"
                class="md:col-span-4 px-6 py-2 rounded-xl
                       bg-blue-700 text-white font-semibold
                       hover:bg-blue-800">
            Tambah Sesi
        </button>
    </form>

    <!-- LIST SESI -->
    <div class="space-y-3">
        @forelse($kegiatan->sesi as $s)
            <div class="flex justify-between items-center
                        p-4 border rounded-xl bg-blue-50">

                <div>
                    <p class="font-semibold">{{ $s->nama_sesi }}</p>
                    <p class="text-sm text-gray-600">
                        {{ $s->waktu_mulai }} – {{ $s->waktu_selesai }}
                    </p>

                    @if($s->zoom_link)
                        <a href="{{ $s->zoom_link }}" target="_blank"
                           class="text-blue-700 underline text-sm">
                            Buka Zoom
                        </a>
                    @endif
                </div>

                <form method="POST" action="/admin/kegiatan/sesi/{{ $s->id }}">
                    @csrf
                    @method('DELETE')
                    <button class="text-red-600 font-semibold">
                        Hapus
                    </button>
                </form>
            </div>
        @empty
            <p class="text-gray-500 italic">Belum ada sesi</p>
        @endforelse
    </div>

    <div class="mt-6">
        <a href="/admin/kegiatan"
           class="px-6 py-2 rounded-xl bg-gray-200 font-semibold">
            Kembali
        </a>
    </div>

</div>

@endsection
