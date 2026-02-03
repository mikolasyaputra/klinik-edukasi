@extends('layouts.user')

@section('title','Latihan')

@section('content')

<div class="max-w-4xl mx-auto px-6">

    <div class="mb-6 flex justify-between items-center">
        <h2 class="text-2xl font-bold text-blue-900">
            📝 Latihan – {{ $materi->judul }}
        </h2>

        <a href="{{ url()->previous() }}"
           class="px-4 py-2 rounded-lg bg-gray-200 hover:bg-gray-300">
            ← Kembali
        </a>
    </div>

    <div class="bg-white rounded-2xl shadow p-6">
        <p class="text-gray-600">
            Halaman latihan untuk materi ini belum diisi.
        </p>
    </div>

</div>

@endsection
