@extends('layouts.app')

@section('title','Latihan Mandiri')

@section('content')

<div class="max-w-6xl mx-auto px-6">

    <!-- HEADER -->
    <div class="mb-8 flex justify-between items-center gap-4">

    <!-- LEFT -->
    <div>
        <h2 class="text-2xl font-bold text-blue-900">
            📝 Latihan Mandiri
        </h2>
        <p class="text-gray-600 text-sm">
            Materi: {{ $materi->judul }}
        </p>
    </div>

    <!-- RIGHT -->
    <div class="flex gap-3">

        <!-- BACK -->
        <a href="/narasumber/kegiatan/{{ $materi->kegiatan_id }}/materi"
           class="px-4 py-2 rounded-xl bg-gray-200
                  text-gray-700 font-semibold
                  hover:bg-gray-300">
            ← Kembali
        </a>

        <!-- TAMBAH -->
        <a href="{{ route('narasumber.latihan.create', $materi->id) }}"
           class="px-5 py-2 rounded-xl bg-blue-600
                  text-white font-semibold
                  hover:bg-blue-700">
            ➕ Tambah Latihan
        </a>

    </div>

</div>

    <!-- LIST -->
    <div class="bg-white rounded-2xl shadow border overflow-hidden">

        <table class="w-full text-sm">
            <thead class="bg-gray-100 text-gray-700">
                <tr>
                    <th class="px-6 py-3 text-left">Judul</th>
                    <th class="px-6 py-3">Status</th>
                    <th class="px-6 py-3">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($latihan as $l)
                <tr class="border-t">
                    <td class="px-6 py-4">
                        <p class="font-semibold">{{ $l->judul }}</p>
                        <p class="text-xs text-gray-500">{{ $l->deskripsi }}</p>
                    </td>

                    <td class="px-6 py-4 text-center">
                        @if($l->status == 'publish')
                            <span class="px-3 py-1 rounded-full text-xs
                                         bg-green-100 text-green-700">
                                Publish
                            </span>
                        @else
                            <span class="px-3 py-1 rounded-full text-xs
                                         bg-gray-200 text-gray-700">
                                Draft
                            </span>
                        @endif
                    </td>

                    <td class="px-6 py-4 text-center space-x-2">
                    <a href="{{ route('narasumber.soal.index', $l->id) }}"
   class="text-blue-600 hover:underline text-sm">
   Kelola Soal
</a>
<form action="{{ route('narasumber.latihan.destroy', [$materi->id, $l->id]) }}"
      method="POST"
      onsubmit="return confirm('Yakin hapus latihan ini beserta semua soalnya?')"
      class="inline-block">
    @csrf
    @method('DELETE')

    <button class="text-red-600 text-sm font-semibold hover:underline">
        🗑 Hapus
    </button>
</form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="3" class="px-6 py-8 text-center text-gray-500">
                        Belum ada latihan
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>

    </div>

</div>

@endsection
