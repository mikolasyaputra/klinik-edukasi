@extends('layouts.admin')

@section('title','Data Peserta')

@section('content')

<!-- PAGE HEADER -->
<div class="mb-10">
    <h2 class="text-3xl font-bold text-blue-900 tracking-tight">
        Data Peserta per Kegiatan
    </h2>
    <p class="text-gray-600 mt-1">
        Rekapitulasi jumlah peserta pada setiap kegiatan Klinik Edukasi BGTK Riau
    </p>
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

            <input type="text"
                   name="q"
                   value="{{ request('q') }}"
                   placeholder="Cari nama kegiatan..."
                   class="border rounded-lg px-3 py-2 text-sm w-64">

            <button type="submit"
                    class="px-4 py-2 bg-blue-600 text-white rounded-lg text-sm">
                Filter
            </button>

            @if(request()->has('q'))
                <a href="{{ route('admin.peserta.index') }}"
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
                        Nama Kegiatan
                    </th>
                    <th class="px-6 py-4 text-center font-semibold w-48">
                        Jumlah Peserta
                    </th>
                    <th class="px-6 py-4 text-center font-semibold w-56">
                        Aksi
                    </th>
                </tr>
            </thead>

            <tbody class="divide-y">
            @forelse($kegiatan as $k)
                <tr class="hover:bg-blue-50/50 transition">

                    <td class="px-6 py-4 font-medium text-gray-800">
                        {{ $k->judul }}
                    </td>

                    <td class="px-6 py-4 text-center">
                        <span class="px-4 py-1 rounded-full text-xs font-semibold
                                     bg-indigo-100 text-indigo-700">
                            {{ $k->jumlah_peserta }} Peserta
                        </span>
                    </td>

                    <td class="px-6 py-4 text-center">
                        <div class="flex items-center justify-center gap-2 flex-wrap">

                            <a href="{{ route('admin.peserta.show', $k->id) }}"
                               class="px-4 py-2 rounded-lg text-xs font-semibold
                                      bg-blue-100 text-blue-700 hover:bg-blue-200">
                                Detail
                            </a>

                            <a href="{{ route('admin.peserta.cetak', $k->id) }}"
                               target="_blank"
                               class="px-4 py-2 rounded-lg text-xs font-semibold
                                      bg-gray-100 text-gray-700 hover:bg-gray-200">
                                Cetak
                            </a>

                            <a href="{{ route('admin.peserta.pdf', $k->id) }}"
                               class="px-4 py-2 rounded-lg text-xs font-semibold
                                      bg-red-100 text-red-700 hover:bg-red-200">
                                PDF
                            </a>

                            <a href="{{ route('admin.peserta.excel', $k->id) }}"
                               class="px-4 py-2 rounded-lg text-xs font-semibold
                                      bg-green-100 text-green-700 hover:bg-green-200">
                                Excel
                            </a>

                        </div>
                    </td>

                </tr>
            @empty
                <tr>
                    <td colspan="3" class="px-6 py-14 text-center text-gray-500">
                        Belum ada data kegiatan
                    </td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>

    <!-- PAGINATION -->
    @if(method_exists($kegiatan,'links'))
        <div class="px-8 py-5 border-t">
            {{ $kegiatan->links() }}
        </div>
    @endif

</div>

@endsection
