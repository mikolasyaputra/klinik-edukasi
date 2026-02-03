@extends('layouts.user')

@section('title','Latihan Mandiri')

@section('content')

<div class="max-w-5xl mx-auto px-6">

    <div class="mb-6 flex justify-between items-center">
        <h2 class="text-2xl font-bold text-blue-900">
            📝 Latihan: {{ $materi->judul }}
        </h2>

        <a href="{{ url()->previous() }}"
           class="px-4 py-2 rounded-lg bg-gray-200 hover:bg-gray-300">
            ← Kembali
        </a>
    </div>

    @foreach($latihan->soal as $s)
        <div class="bg-white p-5 rounded-xl shadow mb-4">
            <p class="font-semibold mb-2">
                {{ $loop->iteration }}. {{ $s->pertanyaan }}
            </p>

            <div class="space-y-1 text-sm">
                <div>A. {{ $s->opsi_a }}</div>
                <div>B. {{ $s->opsi_b }}</div>
                <div>C. {{ $s->opsi_c }}</div>
                <div>D. {{ $s->opsi_d }}</div>
            </div>
        </div>
    @endforeach

</div>

@endsection
