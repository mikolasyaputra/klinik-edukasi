@extends('layouts.admin')

@section('title','Tambah Narasumber')

@section('content')

<!-- HEADER -->
<div class="mb-8">
    <h2 class="text-2xl font-bold text-blue-900 tracking-tight">
        Tambah Narasumber
    </h2>
    <p class="text-base text-gray-600 mt-2">
        Tambahkan narasumber baru ke dalam sistem Klinik Edukasi BGTK Riau
    </p>
</div>

<!-- FORM CARD -->
<div class="max-w-xl bg-white/95 backdrop-blur
            rounded-2xl shadow-xl border border-gray-100 p-8">

    @if(session('success'))
        <div class="mb-6 bg-green-50 text-green-700 px-4 py-3 rounded-lg">
            {{ session('success') }}
        </div>
    @endif

    <form method="POST" action="/admin/narasumber" class="space-y-6">
        @csrf

        <!-- NAMA -->
        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-1">
                Nama Narasumber
            </label>
            <input
                type="text"
                name="name"
                placeholder="Masukkan nama lengkap narasumber"
                required
                class="w-full rounded-xl border border-gray-300
                       px-4 py-2.5
                       focus:ring-2 focus:ring-blue-500
                       focus:border-blue-500 transition">
        </div>

        <!-- EMAIL -->
        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-1">
                Email Narasumber
            </label>
            <input
                type="email"
                name="email"
                placeholder="Email aktif narasumber"
                required
                class="w-full rounded-xl border border-gray-300
                       px-4 py-2.5
                       focus:ring-2 focus:ring-blue-500
                       focus:border-blue-500 transition">
        </div>

        <!-- ACTION -->
        <div class="flex items-center gap-3 pt-4">
            <button
                type="submit"
                class="inline-flex items-center justify-center
                       px-6 py-2.5 rounded-xl
                       bg-blue-700 text-white font-semibold
                       hover:bg-blue-800 transition shadow">
                Simpan Narasumber
            </button>

            <a href="/admin/narasumber"
               class="inline-flex items-center justify-center
                      px-6 py-2.5 rounded-xl
                      bg-gray-100 text-gray-700 font-semibold
                      hover:bg-gray-200 transition">
                Batal
            </a>
        </div>

        <p class="text-sm text-gray-500 pt-2">
            Password akan dibuat otomatis dan diberikan kepada narasumber.
        </p>
    </form>
</div>

@endsection
