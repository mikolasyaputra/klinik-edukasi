@extends('layouts.admin')

@section('title','Ganti Password')

@section('content')

<div class="max-w-xl mx-auto">

    <h2 class="text-3xl font-bold text-blue-900 mb-6">
        Ganti Password
    </h2>

    <form method="POST"
          action="{{ route('admin.pengaturan.password.update') }}"
          class="bg-white rounded-2xl shadow-xl p-8 space-y-6">
        @csrf

        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-1">
                Password Lama
            </label>
            <input type="password" name="password_lama"
                   class="w-full rounded-xl border-gray-300 focus:ring-2 focus:ring-blue-200">
            @error('password_lama')
                <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-1">
                Password Baru
            </label>
            <input type="password" name="password"
                   class="w-full rounded-xl border-gray-300 focus:ring-2 focus:ring-blue-200">
        </div>

        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-1">
                Konfirmasi Password Baru
            </label>
            <input type="password" name="password_confirmation"
                   class="w-full rounded-xl border-gray-300 focus:ring-2 focus:ring-blue-200">
        </div>

        <div class="flex gap-3">
            <button type="submit"
                class="px-6 py-2 rounded-xl bg-yellow-500 text-white font-semibold hover:bg-yellow-600">
                Simpan Password
            </button>

            <a href="{{ route('admin.pengaturan') }}"
               class="px-6 py-2 rounded-xl bg-gray-100 hover:bg-gray-200">
                Kembali
            </a>
        </div>
    </form>

</div>

@endsection
