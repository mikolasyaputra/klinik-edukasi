@extends('layouts.admin')

@section('title','Manajemen Kegiatan')

@section('content')

<!-- PAGE HEADER -->
<div class="mb-10 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
    <div>
        <h2 class="text-3xl font-bold text-blue-900 tracking-tight">
            Manajemen Kegiatan
        </h2>
        <p class="text-gray-600 mt-1">
            Kelola seluruh kegiatan Klinik Edukasi BGTK Riau secara terpusat
        </p>
    </div>

    <a href="/admin/kegiatan/create"
       class="inline-flex items-center gap-2
              px-6 py-3 rounded-xl
              bg-blue-700 text-white font-semibold
              hover:bg-blue-800 transition shadow-lg">
        + Tambah Kegiatan
    </a>
</div>

<!-- CARD -->
<div class="bg-white rounded-2xl shadow-xl border border-gray-100">

    <!-- CARD HEADER -->
    <div class="px-8 py-6 border-b flex flex-col gap-4">

        <h3 class="font-semibold text-lg text-blue-900">
            Daftar Kegiatan
        </h3>

        <!-- FILTER -->
        <form method="GET" class="flex flex-wrap gap-2">

            <select name="jenjang" class="border rounded-lg px-3 py-2 text-sm">
                <option value="">Semua Jenjang</option>
                @foreach(['SLB','SD','SMP','SMA','SMK'] as $j)
                    <option value="{{ $j }}" {{ request('jenjang')==$j?'selected':'' }}>
                        {{ $j }}
                    </option>
                @endforeach
            </select>

            <select name="jenis_kegiatan" class="border rounded-lg px-3 py-2 text-sm">
                <option value="">Semua Jenis</option>
                <option value="daring" {{ request('jenis_kegiatan')=='daring'?'selected':'' }}>Daring</option>
                <option value="luring" {{ request('jenis_kegiatan')=='luring'?'selected':'' }}>Luring</option>
            </select>

            <select name="status" class="border rounded-lg px-3 py-2 text-sm">
                <option value="">Semua Status</option>
                <option value="aktif" {{ request('status')=='aktif'?'selected':'' }}>Aktif</option>
                <option value="nonaktif" {{ request('status')=='nonaktif'?'selected':'' }}>Nonaktif</option>
            </select>

            <button class="px-4 py-2 bg-blue-600 text-white rounded-lg text-sm">
                Filter
            </button>
        </form>
    </div>

    <!-- TABLE -->
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 text-gray-700 sticky top-0 z-10">
                <tr>
                    <th class="px-6 py-4 text-left font-semibold">Judul</th>
                    <th class="px-6 py-4 text-left font-semibold">Deskripsi</th>
                    <th class="px-6 py-4 text-center font-semibold">Jenjang</th>
                    <th class="px-6 py-4 text-center font-semibold">Jenis</th>
                    <th class="px-6 py-4 text-left font-semibold">Narasumber</th>
                    <th class="px-6 py-4 text-left font-semibold">Lokasi</th>
                    <th class="px-6 py-4 text-left font-semibold">Tanggal</th>
                    <th class="px-6 py-4 text-left font-semibold">Kuota</th>
                    <th class="px-6 py-4 text-left font-semibold">Status</th>
                    <th class="px-6 py-4 text-center font-semibold">Aksi</th>
                </tr>
            </thead>

            <tbody class="divide-y">
            @forelse($kegiatans as $k)
                <tr class="hover:bg-blue-50/50 transition">

                    <td class="px-6 py-4 font-semibold text-gray-800">
                        {{ $k->judul }}
                    </td>

                    <td class="px-6 py-4 text-gray-600">
                        {{ \Illuminate\Support\Str::limit($k->deskripsi,70,'...') }}
                    </td>

                    <td class="px-6 py-4 text-center">
                        <span class="px-3 py-1 rounded-full text-xs font-semibold bg-indigo-100 text-indigo-700">
                            {{ $k->jenjang }}
                        </span>
                    </td>

                    <td class="px-6 py-4 text-center">
                        <span class="px-3 py-1 rounded-full text-xs font-semibold
                            {{ $k->jenis_kegiatan=='daring'
                                ? 'bg-blue-100 text-blue-700'
                                : 'bg-green-100 text-green-700' }}">
                            {{ ucfirst($k->jenis_kegiatan) }}
                        </span>
                    </td>

                    <td class="px-6 py-4 text-gray-700">
                        {{ optional($k->narasumber)->name ?? '-' }}
                    </td>

                    <td class="px-6 py-4 text-gray-600">
                        {{ $k->jenis_kegiatan=='luring' && $k->lokasi ? $k->lokasi : '-' }}
                    </td>

                    @php
                        $today = \Carbon\Carbon::today();
                        $tgl = \Carbon\Carbon::parse($k->tanggal);
                        $selisih = $today->diffInDays($tgl,false);
                    @endphp
                    <td class="px-6 py-4">
                        <div>{{ $tgl->format('d M Y') }}</div>
                        <div class="mt-1">
                            @if($selisih>0)
                                <span class="text-xs px-2 py-0.5 rounded-full bg-blue-100 text-blue-700">H-{{ $selisih }}</span>
                            @elseif($selisih==0)
                                <span class="text-xs px-2 py-0.5 rounded-full bg-green-100 text-green-700">Hari Ini</span>
                            @else
                                <span class="text-xs px-2 py-0.5 rounded-full bg-gray-200 text-gray-600">Selesai</span>
                            @endif
                        </div>
                    </td>

                    @php
                        $terdaftar = $k->pendaftarans->where('status','diterima')->count();
                        $persen = $k->kuota>0 ? ($terdaftar/$k->kuota)*100 : 0;
                    @endphp
                    <td class="px-6 py-4">
                        <div class="text-xs font-semibold mb-1">
                            {{ $terdaftar }} / {{ $k->kuota }}
                        </div>
                        <div class="w-full bg-gray-200 h-2 rounded-full">
                            <div class="h-2 rounded-full
                                {{ $persen>=100?'bg-red-500':($persen>=75?'bg-yellow-500':'bg-green-500') }}"
                                style="width: {{ min(100,$persen) }}%">
                            </div>
                        </div>
                    </td>

                    <td class="px-6 py-4">
                        <span class="px-3 py-1 rounded-full text-xs font-semibold
                            {{ $k->status=='aktif'
                                ? 'bg-green-100 text-green-700'
                                : 'bg-gray-200 text-gray-600' }}">
                            {{ ucfirst($k->status) }}
                        </span>
                    </td>

<!-- AKSI (RAPIH & STABIL) -->
<td class="px-4 py-4 text-center align-top w-[180px]">
    <div class="grid grid-cols-2 gap-2">

        <a href="/admin/kegiatan/{{ $k->id }}"
           class="px-2 py-1.5 rounded-md text-xs font-semibold
                  bg-emerald-100 text-emerald-700 hover:bg-emerald-200">
            Detail
        </a>

        <a href="/admin/kegiatan/{{ $k->id }}/peserta"
           class="px-2 py-1.5 rounded-md text-xs font-semibold
                  bg-indigo-100 text-indigo-700 hover:bg-indigo-200">
            Peserta
        </a>

        <a href="/admin/kegiatan/{{ $k->id }}/edit"
           class="px-2 py-1.5 rounded-md text-xs font-semibold
                  bg-blue-100 text-blue-700 hover:bg-blue-200">
            Edit
        </a>

        <form method="POST"
              action="/admin/kegiatan/{{ $k->id }}"
              onsubmit="return confirm('Yakin menghapus kegiatan ini?')">
            @csrf
            @method('DELETE')

            <button type="submit"
                class="w-full px-2 py-1.5 rounded-md text-xs font-semibold
                       bg-red-100 text-red-700 hover:bg-red-200">
                Hapus
            </button>
        </form>

    </div>
</td>
                </tr>
            @empty
                <tr>
                    <td colspan="10" class="px-6 py-14 text-center text-gray-500">
                        Belum ada kegiatan
                    </td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection
