@extends('layouts.admin')

@section('title','Penilaian Peserta')

@section('content')

<h2 class="text-2xl font-bold mb-4">
    Penilaian Peserta – {{ $kegiatan->judul }}
</h2>

<form method="POST" action="{{ url('/admin/kegiatan/'.$kegiatan->id.'/penilaian') }}">
@csrf

<table class="w-full border">
    <tr class="bg-gray-100">
        <th class="border p-2">Nama</th>
        <th class="border p-2">Email</th>
        <th class="border p-2">Nilai</th>
        <th class="border p-2">Catatan</th>
        <th class="border p-2">Sertifikat</th>
    </tr>

    @foreach($peserta as $p)
    <tr>
        <td class="border p-2">{{ $p->user->name }}</td>
        <td class="border p-2">{{ $p->user->email }}</td>

        <td class="border p-2">
            <input type="number"
                   name="nilai[{{ $p->user_id }}]"
                   value="{{ $nilai[$p->user_id]->nilai ?? '' }}"
                   class="border p-1 w-20"
                   min="0" max="100" required>
        </td>

        <td class="border p-2">
            <input type="text"
                   name="catatan[{{ $p->user_id }}]"
                   value="{{ $nilai[$p->user_id]->catatan ?? '' }}"
                   class="border p-1 w-full">
        </td>

        <td class="border p-2 text-center">
            @if(($nilai[$p->user_id]->nilai ?? 0) >= 75)
                <a href="{{ url('/admin/kegiatan/'.$kegiatan->id.'/sertifikat/'.$p->user_id) }}"
                   target="_blank"
                   class="bg-blue-600 text-white px-3 py-1 rounded">
                    Cetak
                </a>
            @else
                <span class="text-gray-400 text-sm">Belum Lulus</span>
            @endif
        </td>
    </tr>
    @endforeach
</table>

<button class="bg-green-600 text-white px-4 py-2 rounded mt-4">
    Simpan Semua Nilai
</button>

</form>

@endsection
