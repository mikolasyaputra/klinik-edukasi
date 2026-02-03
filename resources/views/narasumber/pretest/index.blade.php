@extends('layouts.app')

@section('title','Pretest')

@section('content')

<div class="max-w-5xl mx-auto px-6">

    {{-- HEADER --}}
    <div class="mb-6 flex justify-between items-center">
        <h2 class="text-2xl font-bold text-blue-900">
            📝 Pretest – {{ $kegiatan->judul }}
        </h2>

        <a href="/narasumber/kegiatan/{{ $kegiatan->id }}"
           class="px-4 py-2 bg-gray-200 rounded-lg">
            ← Kembali
        </a>
    </div>

    @if(session('success'))
        <div class="mb-4 p-3 bg-green-100 text-green-700 rounded">
            {{ session('success') }}
        </div>
    @endif

    {{-- FORM TAMBAH SOAL --}}
    <div class="bg-white rounded-xl shadow p-6 mb-8">
        <h3 class="font-bold mb-4">➕ Tambah Soal Pretest</h3>

        <form method="POST"
              action="{{ route('narasumber.pretest.store', $kegiatan->id) }}"
              class="space-y-3">
            @csrf

            <textarea name="pertanyaan"
                      class="w-full border rounded p-2"
                      placeholder="Pertanyaan" required></textarea>

            <div class="grid grid-cols-2 gap-3">
                <input name="opsi_a" placeholder="Opsi A" class="border p-2 rounded">
                <input name="opsi_b" placeholder="Opsi B" class="border p-2 rounded">
                <input name="opsi_c" placeholder="Opsi C" class="border p-2 rounded">
                <input name="opsi_d" placeholder="Opsi D" class="border p-2 rounded">
            </div>

            <select name="jawaban_benar" class="border p-2 rounded w-full">
                <option value="">Jawaban Benar</option>
                <option value="A">A</option>
                <option value="B">B</option>
                <option value="C">C</option>
                <option value="D">D</option>
            </select>

            <button class="px-4 py-2 bg-blue-600 text-white rounded">
                Simpan Soal
            </button>
        </form>
    </div>

    {{-- LIST SOAL --}}
    <div class="bg-white rounded-xl shadow p-6">
        <h3 class="font-bold mb-4">📋 Daftar Soal</h3>

        @forelse($soal as $s)
            <div class="border-b py-3">
                <p class="font-semibold">
                    {{ $loop->iteration }}. {{ $s->pertanyaan }}
                </p>
                <p class="text-sm text-gray-600">
                    A. {{ $s->opsi_a }} |
                    B. {{ $s->opsi_b }} |
                    C. {{ $s->opsi_c }} |
                    D. {{ $s->opsi_d }}
                </p>
                <p class="text-sm text-green-700">
                    ✔ Jawaban: {{ $s->jawaban_benar }}
                </p>

                <form method="POST"
                      action="{{ route('narasumber.pretest.destroy', $s->id) }}"
                      onsubmit="return confirm('Hapus soal ini?')">
                    @csrf
                    @method('DELETE')
                    <button class="text-red-600 text-sm mt-1">
                        Hapus
                    </button>
                </form>
            </div>
        @empty
            <p class="text-gray-500">Belum ada soal.</p>
        @endforelse
    </div>

</div>
@endsection
