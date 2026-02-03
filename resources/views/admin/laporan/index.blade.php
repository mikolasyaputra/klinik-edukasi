@extends('layouts.admin')

@section('title','Laporan Narasumber')

@section('content')

<!-- PAGE HEADER -->
<div class="mb-10">
    <h2 class="text-3xl font-bold text-blue-900 tracking-tight">
        Laporan Narasumber
    </h2>
    <p class="text-gray-600 mt-1">
        Daftar laporan yang diunggah oleh narasumber pada setiap kegiatan
    </p>
</div>

<!-- CARD -->
<div class="bg-white rounded-2xl shadow-xl border border-gray-100">

    <!-- CARD HEADER -->
    <div class="px-8 py-6 border-b flex flex-col gap-4">

        <h3 class="font-semibold text-lg text-blue-900">
            Data Laporan
        </h3>

        <!-- FILTER -->
        <form method="GET" class="flex flex-wrap gap-2">

            <select name="kegiatan_id"
                    class="border rounded-lg px-3 py-2 text-sm">
                <option value="">Semua Kegiatan</option>
                @foreach($kegiatans as $k)
                    <option value="{{ $k->id }}"
                        {{ request('kegiatan_id')==$k->id?'selected':'' }}>
                        {{ $k->judul }}
                    </option>
                @endforeach
            </select>

            <input type="date"
                   name="tanggal"
                   value="{{ request('tanggal') }}"
                   class="border rounded-lg px-3 py-2 text-sm">

            <button type="submit"
                    class="px-4 py-2 bg-blue-600 text-white rounded-lg text-sm">
                Filter
            </button>

            @if(request()->has('kegiatan_id') || request()->has('tanggal'))
                <a href="/admin/laporan-narasumber"
                   class="px-4 py-2 bg-gray-200 rounded-lg text-sm">
                    Reset
                </a>
            @endif
        </form>

    </div>

    <!-- TABLE -->
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 text-gray-700">
                <tr>
                    <th class="px-6 py-4 text-left font-semibold">
                        Judul Laporan
                    </th>
                    <th class="px-6 py-4 text-left font-semibold">
                        Narasumber
                    </th>
                    <th class="px-6 py-4 text-left font-semibold">
                        Kegiatan
                    </th>
                    <th class="px-6 py-4 text-left font-semibold">
                        Dokumen
                    </th>
                    <th class="px-6 py-4 text-left font-semibold">
                        Tanggal Unggah
                    </th>
                </tr>
            </thead>

            <tbody class="divide-y">
            @forelse ($laporans as $item)
                <tr class="hover:bg-blue-50/50 transition">

                    <!-- JUDUL -->
                    <td class="px-6 py-4 font-medium text-gray-800">
                        {{ $item->judul }}
                    </td>

                    <!-- NARASUMBER -->
                    <td class="px-6 py-4 text-gray-700">
                        {{ optional($item->narasumber)->name ?? '-' }}
                    </td>

                    <!-- KEGIATAN -->
                    <td class="px-6 py-4 text-gray-700">
                        {{ optional($item->kegiatan)->judul ?? '-' }}
                    </td>

                    <!-- FILE -->
                    <td class="px-6 py-4">
                        <a href="{{ asset('storage/'.$item->file_pdf) }}"
                           target="_blank"
                           class="inline-flex items-center gap-2
                                  px-4 py-2 rounded-lg text-xs font-semibold
                                  bg-blue-100 text-blue-700
                                  hover:bg-blue-200 transition">
                            📄 Download PDF
                        </a>
                    </td>

                    <!-- TANGGAL -->
                    <td class="px-6 py-4 text-gray-600 whitespace-nowrap">
                        {{ $item->created_at->format('d M Y') }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5"
                        class="px-6 py-14 text-center text-gray-500">
                        <p class="font-semibold text-lg">
                            Belum ada laporan narasumber
                        </p>
                        <p class="text-sm mt-1">
                            Laporan akan muncul setelah narasumber mengunggah dokumen
                        </p>
                    </td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>

    <!-- PAGINATION -->
    @if(method_exists($laporans, 'links'))
        <div class="px-8 py-5 border-t">
            {{ $laporans->links() }}
        </div>
    @endif

</div>

@endsection
