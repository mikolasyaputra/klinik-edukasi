@extends('layouts.user')

@section('title', 'Pengaturan Akun')

@section('content')

<div class="max-w-3xl mx-auto bg-white p-6 rounded-2xl shadow">

    {{-- BACK BUTTON --}}
    <div class="mb-4">
        <a href="{{ url()->previous() }}"
           class="inline-flex items-center gap-2 text-sm
                  text-blue-700 hover:text-blue-900 font-semibold">
            ← Kembali
        </a>
    </div>

    <h2 class="text-2xl font-bold text-blue-900 mb-2">
        Pengaturan Akun
    </h2>

    <p class="text-gray-600 mb-6">
        Kelola keamanan dan informasi akun Anda.
    </p>

    {{-- INFO AKUN --}}
    <div class="space-y-4 mb-8">
        <div>
            <label class="block text-sm font-semibold mb-1">
                Nama
            </label>
            <input type="text"
                   value="{{ auth()->user()->name }}"
                   class="w-full border px-3 py-2 rounded bg-gray-100"
                   readonly>
        </div>

        <div>
            <label class="block text-sm font-semibold mb-1">
                Email
            </label>
            <input type="email"
                   value="{{ auth()->user()->email }}"
                   class="w-full border px-3 py-2 rounded bg-gray-100"
                   readonly>
        </div>

        <p class="text-xs text-gray-500">
            Perubahan nama dan email dilakukan melalui admin.
        </p>
    </div>

    {{-- GANTI PASSWORD --}}
    <hr class="my-6">

    <h3 class="text-lg font-bold text-gray-800 mb-4">
        🔐 Ganti Password
    </h3>

    @if(session('success'))
        <div class="mb-4 bg-green-100 text-green-700 px-4 py-2 rounded">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="mb-4 bg-red-100 text-red-700 px-4 py-2 rounded">
            {{ session('error') }}
        </div>
    @endif

    <form method="POST" action="{{ route('pengaturan.password') }}">
        @csrf

        <div class="mb-4">
            <label class="block text-sm font-semibold mb-1">
                Password Lama
            </label>
            <input type="password"
                   name="password_lama"
                   class="w-full border px-3 py-2 rounded"
                   required>
        </div>

        <div class="mb-4">
            <label class="block text-sm font-semibold mb-1">
                Password Baru
            </label>
            <input type="password"
                   name="password_baru"
                   class="w-full border px-3 py-2 rounded"
                   required>
        </div>

        <div class="mb-6">
            <label class="block text-sm font-semibold mb-1">
                Konfirmasi Password Baru
            </label>
            <input type="password"
                   name="password_baru_confirmation"
                   class="w-full border px-3 py-2 rounded"
                   required>
        </div>

        <button type="submit"
                class="w-full bg-blue-700 hover:bg-blue-800
                       text-white py-2 rounded font-semibold">
            Simpan Password
        </button>
    </form>

</div>

@endsection
