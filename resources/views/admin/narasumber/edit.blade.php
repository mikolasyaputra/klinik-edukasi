@extends('layouts.admin')

@section('title','Edit Narasumber')

@section('content')

<div class="max-w-xl bg-white rounded-2xl shadow-xl p-8">

    <!-- HEADER -->
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-blue-900">
            Edit Narasumber
        </h2>
        <p class="text-gray-600 text-sm mt-1">
            Perbarui data narasumber
        </p>
    </div>

    <!-- FORM -->
    <form action="/admin/narasumber/{{ $narasumber->id }}" method="POST">
        @csrf
        @method('PUT')

        <!-- NAMA -->
        <div class="mb-4">
            <label class="block text-sm font-semibold text-gray-700 mb-2">
                Nama Narasumber
            </label>
            <input type="text"
                   name="name"
                   value="{{ $narasumber->name }}"
                   required
                   class="w-full rounded-xl border-gray-300 focus:ring-blue-500 focus:border-blue-500">
        </div>

        <!-- EMAIL -->
        <div class="mb-4">
            <label class="block text-sm font-semibold text-gray-700 mb-2">
                Email
            </label>
            <input type="email"
                   name="email"
                   value="{{ $narasumber->email }}"
                   required
                   class="w-full rounded-xl border-gray-300 focus:ring-blue-500 focus:border-blue-500">
        </div>

        <!-- STATUS -->
        <div class="mb-6">
            <label class="block text-sm font-semibold text-gray-700 mb-2">
                Status
            </label>
            <select name="status"
                    class="w-full rounded-xl border-gray-300 focus:ring-blue-500 focus:border-blue-500">
                <option value="aktif" {{ $narasumber->status == 'aktif' ? 'selected' : '' }}>
                    Aktif
                </option>
                <option value="tidak_aktif" {{ $narasumber->status == 'nonaktif' ? 'selected' : '' }}>
                    Nonaktif
                </option>
            </select>
        </div>

        <!-- BUTTON -->
        <div class="flex gap-3">
            <button type="submit"
                class="px-6 py-2 rounded-xl bg-blue-700 text-white font-semibold hover:bg-blue-800 transition">
                Simpan Perubahan
            </button>

            <a href="/admin/narasumber"
               class="px-6 py-2 rounded-xl bg-gray-200 font-semibold hover:bg-gray-300 transition">
                Kembali
            </a>
        </div>
    </form>

</div>

@endsection
