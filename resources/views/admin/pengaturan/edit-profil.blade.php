@extends('layouts.admin')

@section('title','Edit Profil')

@section('content')

<div class="max-w-xl mx-auto">

    <h2 class="text-3xl font-bold text-blue-900 mb-6">
        Edit Profil Admin
    </h2>

    <form method="POST"
          action="{{ route('admin.pengaturan.profil.update') }}"
          class="bg-white rounded-2xl shadow-xl p-8 space-y-6">
        @csrf

        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-1">
                Nama
            </label>
            <input type="text" name="name"
                   value="{{ auth()->user()->name }}"
                   class="w-full rounded-xl border-gray-300 focus:ring-2 focus:ring-blue-200">
        </div>

        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-1">
                Email
            </label>
            <input type="email" name="email"
                   value="{{ auth()->user()->email }}"
                   class="w-full rounded-xl border-gray-300 focus:ring-2 focus:ring-blue-200">
        </div>

        <div class="flex gap-3">
            <button type="submit"
                class="px-6 py-2 rounded-xl bg-blue-700 text-white font-semibold hover:bg-blue-800">
                Simpan
            </button>

            <a href="{{ route('admin.pengaturan') }}"
               class="px-6 py-2 rounded-xl bg-gray-100 hover:bg-gray-200">
                Kembali
            </a>
        </div>
    </form>

</div>

@endsection
