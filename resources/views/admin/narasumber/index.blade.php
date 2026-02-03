@extends('layouts.admin')

@section('title','Manajemen Narasumber')

@section('content')

<!-- PAGE HEADER -->
<div class="mb-10 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
    <div>
        <h2 class="text-3xl font-bold text-blue-900 tracking-tight">
            Manajemen Narasumber
        </h2>
        <p class="text-gray-600 mt-1">
            Kelola data narasumber yang terdaftar pada sistem LMS
        </p>
    </div>

    <a href="/admin/narasumber/create"
       class="inline-flex items-center gap-2 px-6 py-3 rounded-xl
              bg-blue-700 text-white font-semibold hover:bg-blue-800 transition shadow-lg">
        + Tambah Narasumber
    </a>
</div>

<!-- EXPORT -->
<div class="flex flex-wrap gap-3 mb-6">
    <a href="{{ route('admin.narasumber.rekap.pdf') }}"
       class="px-5 py-2.5 rounded-xl bg-red-600 text-white font-semibold hover:bg-red-700 shadow">
        📄 PDF
    </a>

    <a href="{{ route('admin.narasumber.rekap.excel') }}"
       class="px-5 py-2.5 rounded-xl bg-green-600 text-white font-semibold hover:bg-green-700 shadow">
        📊 Excel
    </a>

    <a href="{{ route('admin.narasumber.rekap.print') }}"
       target="_blank"
       class="px-5 py-2.5 rounded-xl bg-gray-700 text-white font-semibold hover:bg-gray-800 shadow">
        🖨 Cetak
    </a>
</div>

@if(session('success'))
<div class="mb-6 bg-green-50 border border-green-200 text-green-700 px-5 py-4 rounded-xl">
    {{ session('success') }}
</div>
@endif

<!-- CARD -->
<div class="bg-white rounded-2xl shadow-xl border border-gray-100">

    <!-- CARD HEADER -->
    <div class="px-8 py-6 border-b flex flex-col gap-4">
        <h3 class="font-semibold text-lg text-blue-900">
            Daftar Narasumber
        </h3>

        <!-- FILTER -->
        <form method="GET" class="flex flex-wrap gap-2">

            <select name="status"
                    class="border rounded-lg px-3 py-2 text-sm">
                <option value="">Semua Status</option>
                <option value="aktif" {{ request('status')=='aktif'?'selected':'' }}>
                    Aktif
                </option>
                <option value="nonaktif" {{ request('status')=='nonaktif'?'selected':'' }}>
                    Nonaktif
                </option>
            </select>

            <button type="submit"
                    class="px-4 py-2 bg-blue-600 text-white rounded-lg text-sm">
                Filter
            </button>

            @if(request()->has('status'))
                <a href="/admin/narasumber"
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
                    <th class="px-6 py-4 text-left font-semibold">Nama</th>
                    <th class="px-6 py-4 text-left font-semibold">Email</th>
                    <th class="px-6 py-4 text-center font-semibold">Total Kegiatan</th>
                    <th class="px-6 py-4 text-center font-semibold">Status</th>
                    <th class="px-6 py-4 text-center font-semibold w-48">Aksi</th>
                </tr>
            </thead>

            <tbody class="divide-y">
            @forelse($narasumbers as $n)
                <tr class="hover:bg-blue-50/50 transition">

                    <td class="px-6 py-4 font-medium text-gray-800">
                        {{ $n->name }}
                    </td>

                    <td class="px-6 py-4 text-gray-600">
                        {{ $n->email }}
                    </td>

                    <td class="px-6 py-4 text-center font-semibold text-gray-700">
                        {{ $n->kegiatans_count ?? 0 }}
                    </td>

                    <!-- STATUS TOGGLE -->
                    <td class="px-6 py-4 text-center">
                        <form method="POST" action="/admin/narasumber/{{ $n->id }}/toggle-status">
                            @csrf
                            <button type="submit"
                                class="px-3 py-1 rounded-full text-xs font-semibold
                                {{ $n->status=='aktif'
                                    ? 'bg-green-100 text-green-700'
                                    : 'bg-gray-200 text-gray-600' }}">
                                {{ ucfirst($n->status) }}
                            </button>
                        </form>
                    </td>

                    <!-- AKSI -->
                    <td class="px-6 py-4">
                        <div class="flex items-center justify-center gap-2">

                            <a href="/admin/narasumber/{{ $n->id }}"
                               class="px-3 py-2 rounded-lg text-xs font-semibold
                                      bg-blue-100 text-blue-700 hover:bg-blue-200">
                                Detail
                            </a>

                            <a href="/admin/narasumber/{{ $n->id }}/edit"
                               class="px-3 py-2 rounded-lg text-xs font-semibold
                                      bg-yellow-100 text-yellow-700 hover:bg-yellow-200">
                                Edit
                            </a>

                            <form action="/admin/narasumber/{{ $n->id }}"
                                  method="POST"
                                  onsubmit="return confirm('Yakin ingin menghapus narasumber ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                    class="px-3 py-2 rounded-lg text-xs font-semibold
                                           bg-red-100 text-red-700 hover:bg-red-200">
                                    Hapus
                                </button>
                            </form>

                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="px-6 py-14 text-center text-gray-500">
                        Belum ada data narasumber
                    </td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection
