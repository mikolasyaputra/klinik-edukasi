@extends('layouts.admin')

@section('title','Absensi Peserta')

@section('content')

<h2 class="text-2xl font-bold mb-6">
    Absensi Peserta – {{ $kegiatan->judul }}
</h2>

<table class="w-full bg-white rounded shadow text-sm">
    <thead class="bg-gray-100">
        <tr>
            <th class="p-3 text-left">Nama Peserta</th>
            <th class="p-3 text-center">Pagi</th>
            <th class="p-3 text-center">Siang</th>
        </tr>
    </thead>
    <tbody>
        @foreach($kegiatan->peserta as $p)
        <tr class="border-t">
            <td class="p-3">{{ $p->name }}</td>

            {{-- PAGI --}}
            <td class="p-3 text-center">
                <form method="POST" action="{{ route('admin.absensi.store') }}">
                    @csrf
                    <input type="hidden" name="kegiatan_id" value="{{ $kegiatan->id }}">
                    <input type="hidden" name="user_id" value="{{ $p->id }}">
                    <input type="hidden" name="sesi" value="pagi">

                    <button class="px-3 py-1 bg-green-600 text-white rounded text-xs">
                        Hadir
                    </button>
                </form>
            </td>

            {{-- SIANG --}}
            <td class="p-3 text-center">
                <form method="POST" action="{{ route('admin.absensi.store') }}">
                    @csrf
                    <input type="hidden" name="kegiatan_id" value="{{ $kegiatan->id }}">
                    <input type="hidden" name="user_id" value="{{ $p->id }}">
                    <input type="hidden" name="sesi" value="siang">

                    <button class="px-3 py-1 bg-blue-600 text-white rounded text-xs">
                        Hadir
                    </button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection
