@extends('layouts.admin')

@section('content')

@php
    if(auth()->user()->role !== 'admin'){
        abort(403);
    }
@endphp

<div class="max-w-5xl mx-auto px-6 py-8">

    {{-- HEADER --}}
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-800">Pengaturan Akun</h1>
        <p class="text-gray-500 mt-1">Kelola akun administrator dan keamanan sistem</p>
    </div>

    {{-- ALERT --}}
    @if(session('success'))
        <div class="mb-4 bg-green-100 text-green-700 px-4 py-3 rounded-lg">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="mb-4 bg-red-100 text-red-700 px-4 py-3 rounded-lg">
            {{ session('error') }}
        </div>
    @endif

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

        {{-- ================= PROFIL ADMIN ================= --}}
        <div class="bg-white rounded-xl shadow p-6">
            <h2 class="text-lg font-semibold text-gray-800 mb-4">
                Profil Administrator
            </h2>

            <form method="POST" action="/admin/profile/update" class="space-y-4">
                @csrf

                <div>
                    <label class="text-sm text-gray-600">Nama</label>
                    <input type="text" name="name"
                        value="{{ auth()->user()->name }}"
                        class="w-full mt-1 px-4 py-2 border rounded-lg">
                </div>

                <div>
                    <label class="text-sm text-gray-600">Email</label>
                    <input type="email" name="email"
                        value="{{ auth()->user()->email }}"
                        class="w-full mt-1 px-4 py-2 border rounded-lg">
                </div>

                <button class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg">
                    Simpan Profil
                </button>
            </form>
        </div>

        {{-- ================= GANTI PASSWORD ================= --}}
        <div class="bg-white rounded-xl shadow p-6">
            <h2 class="text-lg font-semibold text-gray-800 mb-4">
                Keamanan Akun
            </h2>

            <form method="POST" action="{{ route('pengaturan.password') }}" class="space-y-4">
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

                <button class="bg-yellow-400 hover:bg-yellow-500 text-blue-900 px-6 py-2 rounded-lg">
                    Ganti Password
                </button>
            </form>
        </div>

    </div>

    {{-- ================= MANAJEMEN ADMIN ================= --}}
    <div class="mt-10 bg-white rounded-xl shadow p-6">
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-lg font-semibold text-gray-800">
                Manajemen Admin
            </h2>

            <button onclick="toggleAdminForm()"
                class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg">
                + Tambah Admin
            </button>
        </div>

        <div id="adminForm" class="hidden border-t pt-6">
            <form method="POST" action="/admin/store" class="grid grid-cols-1 md:grid-cols-2 gap-4">
                @csrf

                <input type="text" name="name" placeholder="Nama Admin"
                    class="px-4 py-2 border rounded-lg">

                <input type="email" name="email" placeholder="Email Admin"
                    class="px-4 py-2 border rounded-lg">

                <input type="password" name="password" placeholder="Password"
                    class="px-4 py-2 border rounded-lg">

                <input type="password" name="password_confirmation"
                    placeholder="Konfirmasi Password"
                    class="px-4 py-2 border rounded-lg">

                <div class="md:col-span-2">
                    <button class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg">
                        Simpan Admin
                    </button>
                </div>
            </form>
        </div>
    </div>

</div>

<script>
function toggleAdminForm() {
    document.getElementById('adminForm').classList.toggle('hidden');
}
</script>

@endsection
