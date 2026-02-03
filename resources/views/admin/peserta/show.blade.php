@extends('layouts.admin')

@section('title','Detail Peserta')

@section('content')

<!-- PAGE HEADER -->
<div class="mb-10 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
    <div>
        <h2 class="text-3xl font-bold text-blue-900 tracking-tight">
            Detail Peserta Kegiatan
        </h2>
        <p class="text-gray-600 mt-1">
            Daftar peserta kegiatan
            <span class="font-semibold text-gray-800">
                {{ $kegiatan->judul }}
            </span>
        </p>
    </div>

    <a href="{{ url()->previous() }}"
       class="px-5 py-2.5 rounded-xl bg-gray-100 text-gray-700 font-semibold hover:bg-gray-200">
        ← Kembali
    </a>
</div>

<!-- CARD -->
<div class="bg-white rounded-2xl shadow-xl border border-gray-100">

    <!-- CARD HEADER -->
    <div class="px-8 py-6 border-b flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <h3 class="font-semibold text-lg text-blue-900">
            Daftar Peserta
        </h3>

        <!-- ACTION BUTTON -->
        <div class="flex gap-2">
            <a href="{{ route('admin.peserta.absensi.pdf', $kegiatan->id) }}"
               class="px-4 py-2 rounded-lg bg-red-600 text-white text-xs font-semibold">
                PDF
            </a>

            <a href="{{ route('admin.peserta.absensi.excel', $kegiatan->id) }}"
               class="px-4 py-2 rounded-lg bg-green-600 text-white text-xs font-semibold">
                Excel
            </a>

            <a href="{{ route('admin.peserta.absensi.print', $kegiatan->id) }}"
               target="_blank"
               class="px-4 py-2 rounded-lg bg-gray-700 text-white text-xs font-semibold">
                Print
            </a>
        </div>
    </div>

    <!-- TABLE -->
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 text-gray-700">
                <tr>
                    <th class="px-6 py-4 text-left font-semibold">Nama</th>
                    <th class="px-6 py-4 text-left font-semibold">Email</th>
                    <th class="px-6 py-4 text-center font-semibold">Pagi</th>
                    <th class="px-6 py-4 text-center font-semibold">Siang</th>
                </tr>
            </thead>

            <tbody class="divide-y">

            @forelse($kegiatan->peserta as $p)

            @php
                $absenPagi = $kegiatan->absensi
                    ->where('user_id', $p->id)
                    ->where('sesi', 'pagi')
                    ->first();

                $absenSiang = $kegiatan->absensi
                    ->where('user_id', $p->id)
                    ->where('sesi', 'siang')
                    ->first();
            @endphp

            <tr class="hover:bg-blue-50/50 transition">
                <td class="px-6 py-4 font-medium text-gray-800">
                    {{ $p->name }}
                </td>

                <td class="px-6 py-4 text-gray-600">
                    {{ $p->email }}
                </td>

                <!-- PAGI -->
                <td class="px-6 py-4 text-center">
                    @if($absenPagi)
                        <span class="text-green-600 font-semibold">Hadir ✔</span>
                    @else
                        <form method="POST" action="{{ route('admin.absensi.store') }}">
                            @csrf
                            <input type="hidden" name="kegiatan_id" value="{{ $kegiatan->id }}">
                            <input type="hidden" name="user_id" value="{{ $p->id }}">
                            <input type="hidden" name="sesi" value="pagi">

                            <button class="px-3 py-1 bg-green-600 text-white rounded text-xs">
                                Hadir
                            </button>
                        </form>
                    @endif
                </td>

                <!-- SIANG -->
                <td class="px-6 py-4 text-center">
                    @if($absenSiang)
                        <span class="text-blue-600 font-semibold">Hadir ✔</span>
                    @else
                        <form method="POST" action="{{ route('admin.absensi.store') }}">
                            @csrf
                            <input type="hidden" name="kegiatan_id" value="{{ $kegiatan->id }}">
                            <input type="hidden" name="user_id" value="{{ $p->id }}">
                            <input type="hidden" name="sesi" value="siang">

                            <button class="px-3 py-1 bg-blue-600 text-white rounded text-xs">
                                Hadir
                            </button>
                        </form>
                    @endif
                </td>
            </tr>

            @empty
                <tr>
                    <td colspan="4" class="px-6 py-14 text-center text-gray-500">
                        Belum ada peserta terdaftar
                    </td>
                </tr>
            @endforelse

            </tbody>
        </table>
    </div>
</div>

@endsection
