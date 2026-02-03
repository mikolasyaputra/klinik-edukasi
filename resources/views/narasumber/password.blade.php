@extends('layouts.app')

@section('title','Ganti Password')

@section('content')

<div class="max-w-md mx-auto mt-10 bg-white rounded-2xl shadow p-6">

    <h2 class="text-2xl font-bold text-gray-800 mb-4">
        🔐 Ganti Password
    </h2>

    @if(session('success'))
        <div class="bg-green-100 text-green-700 p-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="bg-red-100 text-red-700 p-3 rounded mb-4">
            {{ session('error') }}
        </div>
    @endif

    <form method="POST" action="/narasumber/password" class="space-y-4">
        @csrf

        <input type="password" name="password_lama"
            placeholder="Password Lama"
            class="w-full px-4 py-2 border rounded-lg">

        <input type="password" name="password_baru"
            placeholder="Password Baru"
            class="w-full px-4 py-2 border rounded-lg">

        <input type="password" name="password_baru_confirmation"
            placeholder="Konfirmasi Password Baru"
            class="w-full px-4 py-2 border rounded-lg">

        <button type="submit"
            class="w-full bg-red-600 hover:bg-red-700 text-white py-2 rounded-lg">
            Simpan Password
        </button>
    </form>

    <!-- TOMBOL KEMBALI -->
    <div class="mt-4 text-center">
        <a href="{{ url('/narasumber/dashboard') }}"
           class="inline-flex items-center gap-2
                  text-sm font-semibold text-gray-600
                  hover:text-red-600 transition">
            ← Kembali ke Dashboard
        </a>
    </div>

</div>

@endsection
