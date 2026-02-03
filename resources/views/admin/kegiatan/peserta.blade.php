@extends('layouts.admin')

@section('title','Peserta Kegiatan')

@section('content')

<!-- HEADER -->
<div class="mb-8">
    <h2 class="text-2xl font-bold text-blue-900 tracking-tight">
        Peserta Kegiatan
    </h2>
    <p class="text-base text-gray-600 mt-2">
        {{ $kegiatan->judul }} · Tanggal {{ $kegiatan->tanggal }} · Kuota {{ $kegiatan->kuota }}
    </p>
</div>

@if(session('success'))
    <div class="mb-6 rounded-xl bg-green-100 border border-green-200
                px-5 py-4 text-green-700 font-medium shadow-sm">
        {{ session('success') }}
    </div>
@endif

<!-- TABLE CARD -->
<div class="bg-white/95 backdrop-blur rounded-2xl shadow-xl overflow-hidden
            border border-gray-100">

    <div class="px-8 py-5 border-b">
        <h3 class="font-semibold text-lg text-blue-900">
            Daftar Peserta Kegiatan
        </h3>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-base">
            <thead class="bg-blue-50 text-blue-900">
                <tr>
                    <th class="px-6 py-4 text-left font-semibold">Nama</th>
                    <th class="px-6 py-4 text-left font-semibold">NIK</th>
                    <th class="px-6 py-4 text-left font-semibold">Email</th>
                    <th class="px-6 py-4 text-left font-semibold">Status</th>
                    <th class="px-6 py-4 text-left font-semibold">Aksi</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-gray-100">

            @forelse($pendaftarans as $p)
                <tr class="hover:bg-blue-50/60 transition">
                    <td class="px-6 py-4 font-medium">
                        {{ $p->user->name }}
                    </td>

                    <td class="px-6 py-4 text-gray-600">
                        {{ $p->user->nik }}
                    </td>

                    <td class="px-6 py-4 text-gray-600">
                        {{ $p->user->email }}
                    </td>

                    <td class="px-6 py-4">
                        @if($p->status == 'diterima')
                            <span class="px-4 py-1.5 rounded-full text-sm
                                         bg-green-100 text-green-700 font-semibold">
                                Diterima
                            </span>
                        @elseif($p->status == 'ditolak')
                            <span class="px-4 py-1.5 rounded-full text-sm
                                         bg-red-100 text-red-700 font-semibold">
                                Ditolak
                            </span>
                        @else
                            <span class="px-4 py-1.5 rounded-full text-sm
                                         bg-yellow-100 text-yellow-700 font-semibold">
                                Menunggu
                            </span>
                        @endif
                    </td>

                    <td class="px-6 py-4 space-x-2 whitespace-nowrap">

                        @if($p->status == 'menunggu')

                            <form method="POST"
                                  action="/admin/pendaftaran/{{ $p->id }}/terima"
                                  class="inline">
                                @csrf
                                <button
                                    class="px-4 py-2 rounded-full text-sm font-semibold
                                           bg-green-100 text-green-700
                                           hover:bg-green-200 transition">
                                    Terima
                                </button>
                            </form>

                            <form method="POST"
                                  action="/admin/pendaftaran/{{ $p->id }}/tolak"
                                  class="inline">
                                @csrf
                                <button
                                    class="px-4 py-2 rounded-full text-sm font-semibold
                                           bg-red-100 text-red-700
                                           hover:bg-red-200 transition">
                                    Tolak
                                </button>
                            </form>

                        @else
                            <span class="text-gray-400 text-sm">—</span>
                        @endif

                        {{-- HAPUS PESERTA --}}
                        <form method="POST"
                              action="/admin/pendaftaran/{{ $p->id }}"
                              class="inline"
                              onsubmit="return confirm('Yakin ingin menghapus peserta ini dari kegiatan?')">
                            @csrf
                            @method('DELETE')
                            <button
                                class="px-4 py-2 rounded-full text-sm font-semibold
                                       bg-gray-200 text-gray-700
                                       hover:bg-gray-300 transition">
                                Hapus
                            </button>
                        </form>

                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5"
                        class="px-6 py-12 text-center text-gray-500 text-base">
                        Belum ada peserta terdaftar
                    </td>
                </tr>
            @endforelse

            </tbody>
        </table>
    </div>

</div>

<!-- BACK BUTTON -->
<a href="/admin/kegiatan"
   class="inline-flex items-center mt-6
          px-5 py-2.5 rounded-xl font-semibold
          bg-gray-100 text-gray-700
          hover:bg-gray-200 transition">
    ← Kembali ke Kelola Kegiatan
</a>

@endsection
