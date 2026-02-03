@extends('layouts.admin')

@section('title','Verifikasi Akun')

@section('content')

<div class="min-h-screen bg-gradient-to-br from-slate-50 via-white to-blue-50 p-6">

    <!-- HEADER -->
    <div class="mb-10">
        <span class="inline-block mb-2 px-4 py-1 rounded-full
                     bg-blue-100 text-blue-700 text-xs font-semibold">
            🔐 Account Approval
        </span>

        <h2 class="text-3xl font-extrabold text-blue-900 tracking-tight">
            Verifikasi Akun
        </h2>

        <p class="text-gray-600 mt-2 max-w-2xl">
            Kelola persetujuan akun peserta dan narasumber yang mendaftar ke
            Sistem Klinik Edukasi BGTK Riau.
        </p>
    </div>

    {{-- ALERT --}}
    @if(session('success'))
        <div class="mb-8 rounded-2xl
                    bg-green-100 border border-green-200
                    px-6 py-4 text-green-700 font-semibold shadow-sm">
            {{ session('success') }}
        </div>
    @endif

    <!-- TABLE CARD -->
    <div class="bg-white rounded-2xl shadow-xl overflow-hidden
                border border-gray-100">

        <div class="px-8 py-5 border-b flex items-center justify-between">
            <h3 class="font-bold text-lg text-blue-900">
                🧾 Akun Menunggu Verifikasi
            </h3>

            <span class="text-sm text-gray-500">
                Total: {{ $users->count() }}
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm md:text-base">

                <!-- HEAD -->
                <thead class="bg-slate-50 text-gray-700 border-b">
                    <tr>
                        <th class="px-6 py-4 text-left font-semibold">Nama</th>
                        <th class="px-6 py-4 text-left font-semibold">NIK</th>
                        <th class="px-6 py-4 text-left font-semibold">Email</th>
                        <th class="px-6 py-4 text-left font-semibold">Peran</th>
                        <th class="px-6 py-4 text-left font-semibold">Aksi</th>
                    </tr>
                </thead>

                <!-- BODY -->
                <tbody class="divide-y divide-gray-100">

                @forelse($users as $u)
                    <tr class="hover:bg-blue-50/60 transition">

                        <td class="px-6 py-4 font-semibold text-gray-800">
                            {{ $u->name }}
                        </td>

                        <td class="px-6 py-4 text-gray-600">
                            {{ $u->nik }}
                        </td>

                        <td class="px-6 py-4 text-gray-600">
                            {{ $u->email }}
                        </td>

                        <td class="px-6 py-4">
                            <span class="inline-flex items-center px-3 py-1
                                         rounded-full text-xs font-semibold
                                {{ $u->role == 'narasumber'
                                    ? 'bg-purple-100 text-purple-700'
                                    : 'bg-blue-100 text-blue-700' }}">
                                {{ ucfirst($u->role) }}
                            </span>
                        </td>

                        <td class="px-6 py-4">
                            <div class="flex flex-wrap gap-2">

                                <!-- SETUJUI -->
                                <form method="POST"
                                      action="/admin/verifikasi-akun/{{ $u->id }}/terima">
                                    @csrf
                                    <button
                                        class="inline-flex items-center gap-1
                                               px-4 py-2 rounded-xl
                                               bg-green-600 hover:bg-green-700
                                               text-white text-sm font-semibold transition">
                                        ✔ Setujui
                                    </button>
                                </form>

                                <!-- TOLAK -->
                                <form method="POST"
                                      action="/admin/verifikasi-akun/{{ $u->id }}/tolak"
                                      onsubmit="return confirm('Tolak akun ini?')">
                                    @csrf
                                    <button
                                        class="inline-flex items-center gap-1
                                               px-4 py-2 rounded-xl
                                               bg-red-600 hover:bg-red-700
                                               text-white text-sm font-semibold transition">
                                        ✖ Tolak
                                    </button>
                                </form>

                            </div>
                        </td>

                    </tr>
                @empty
                    <tr>
                        <td colspan="5"
                            class="px-6 py-14 text-center text-gray-500 text-base">
                            🎉 Tidak ada akun yang menunggu verifikasi
                        </td>
                    </tr>
                @endforelse

                </tbody>
            </table>
        </div>

    </div>

</div>

@endsection
