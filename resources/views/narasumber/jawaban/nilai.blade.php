@extends('layouts.app')

@section('content')
<div class="p-8">
    <h1 class="text-2xl font-bold text-blue-800">
        Halaman Penilaian Jawaban
    </h1>

    <p class="mt-4 text-gray-600">
        ID Jawaban: <strong>{{ $id }}</strong>
    </p>
</div>
@endsection
