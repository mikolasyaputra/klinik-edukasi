@extends('layouts.user')

@section('title','Sertifikat')

@section('content')
<div class="p-6 max-w-4xl mx-auto">

    <h1 class="text-2xl font-bold mb-6">🏅 Sertifikat Saya</h1>

    @if($sertifikat->isEmpty())
        <div class="bg-yellow-50 border border-yellow-200 rounded p-4">
            <p class="text-yellow-700 font-medium">
                Sertifikat belum tersedia
            </p>
            <p class="text-sm text-yellow-600">
                Sertifikat akan muncul setelah admin mengunggahnya.
            </p>
        </div>
    @else
        <div class="space-y-4">
            @foreach($sertifikat as $s)
            <div class="bg-white shadow rounded p-4 flex justify-between items-center">
                <div>
                    <h2 class="font-semibold">
                        {{ $s->kegiatan->judul }}
                    </h2>
                    <p class="text-sm text-gray-500">
                        Nama: {{ $s->nama_penerima }}
                    </p>
                </div>

                <a href="{{ $s->link }}"
                   target="_blank"
                   class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                    📄 Buka Sertifikat
                </a>
            </div>
            @endforeach
        </div>
    @endif

</div>
@endsection
