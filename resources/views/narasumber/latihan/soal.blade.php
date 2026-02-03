@extends('layouts.app')

@section('title','Soal Latihan')

@section('content')

<div class="max-w-5xl mx-auto px-6">

<div class="mb-6 flex justify-between items-center">
    <h2 class="text-2xl font-bold text-blue-900">
        🧠 Soal Latihan – {{ $latihan->judul }}
    </h2>

    <a href="{{ route('narasumber.latihan.index', $latihan->materi_id) }}"
       class="px-4 py-2 rounded-lg bg-gray-200 text-gray-700
              hover:bg-gray-300 text-sm font-semibold">
        ← Kembali ke Daftar Latihan
    </a>
</div>


    @if(session('success'))
        <div class="mb-4 p-3 bg-green-100 text-green-700 rounded-lg">
            {{ session('success') }}
        </div>
    @endif

    <!-- FORM TAMBAH SOAL -->
    <form method="POST"
          action="{{ route('narasumber.soal.store', $latihan->id) }}"
          class="bg-white rounded-xl shadow p-6 space-y-4 mb-8">

        @csrf

        <div>
            <label class="font-semibold">Pertanyaan</label>
            <textarea name="pertanyaan" required
                      class="w-full border rounded-lg p-2"></textarea>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <input name="opsi_a" placeholder="Opsi A" class="border rounded-lg p-2">
            <input name="opsi_b" placeholder="Opsi B" class="border rounded-lg p-2">
            <input name="opsi_c" placeholder="Opsi C" class="border rounded-lg p-2">
            <input name="opsi_d" placeholder="Opsi D" class="border rounded-lg p-2">
        </div>

        <div>
            <label class="font-semibold">Jawaban Benar</label>
            <select name="jawaban_benar"
                    class="border rounded-lg p-2 w-full">
                <option value="A">A</option>
                <option value="B">B</option>
                <option value="C">C</option>
                <option value="D">D</option>
            </select>
        </div>

        <button class="px-5 py-2 bg-blue-600 text-white rounded-lg">
            Simpan Soal
        </button>
    </form>

    <!-- LIST SOAL -->
    @foreach($soal as $s)
        <div class="bg-white p-4 rounded-lg shadow mb-3">
            <p class="font-semibold">{{ $loop->iteration }}. {{ $s->pertanyaan }}</p>
            <p class="text-sm text-gray-600">
                A. {{ $s->opsi_a }} |
                B. {{ $s->opsi_b }} |
                C. {{ $s->opsi_c }} |
                D. {{ $s->opsi_d }}
            </p>
            <p class="text-sm text-green-700 font-semibold">
                ✔ Jawaban: {{ $s->jawaban_benar }}
            </p>
        </div>
    @endforeach

</div>

@endsection
