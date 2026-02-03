@extends('layouts.user')

@section('title','Pembelajaran')

@section('content')

<div class="max-w-7xl mx-auto px-6">

    <!-- HEADER -->
    <div class="mb-10 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <h2 class="text-3xl font-bold text-blue-900 tracking-tight">
                {{ $kegiatan->judul }}
            </h2>
            <p class="text-gray-600 mt-1">
                Pembelajaran Klinik Edukasi BGTK Riau
            </p>
        </div>

        <a href="/peserta/dashboard"
           class="inline-flex items-center gap-2
                  px-5 py-2.5 rounded-xl
                  bg-gray-100 text-gray-700 font-semibold
                  hover:bg-gray-200 transition">
            ← Kembali ke Dashboard
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">

        <!-- MENU PEMBELAJARAN (SELALU ADA) -->
        <aside class="bg-white rounded-2xl shadow-xl border p-6 h-fit">

            <h3 class="font-semibold text-lg text-blue-900 mb-5">
                Menu Pembelajaran
            </h3>

            <ul class="space-y-2 text-sm font-medium">

                @php
                $menus = [
                    ['label'=>'Belajar Mandiri','icon'=>'📘','url'=>'belajar-mandiri'],
                    ['label'=>'Pendampingan','icon'=>'🤝','url'=>'pendampingan'],
                    ['label'=>'Tugas','icon'=>'📝','url'=>'tugas'],
                    ['label'=>'Evaluasi','icon'=>'📊','url'=>'evaluasi'],
                    ['label'=>'Penilaian','icon'=>'🏆','url'=>'penilaian'],
                    ['label'=>'Sertifikat','icon'=>'🎓','url'=>'sertifikat'],
                ];
                @endphp

                @foreach($menus as $menu)
                    <li>
                        <a href="/peserta/pembelajaran/{{ $kegiatan->id }}/{{ $menu['url'] }}"
                           class="flex items-center gap-3 px-4 py-3 rounded-lg transition
                           {{ request()->is('peserta/pembelajaran/*/'.$menu['url'])
                                ? 'bg-blue-100 text-blue-700 font-semibold'
                                : 'text-gray-700 hover:bg-blue-50 hover:text-blue-700' }}">
                            <span>{{ $menu['icon'] }}</span>
                            <span>{{ $menu['label'] }}</span>
                        </a>
                    </li>
                @endforeach

            </ul>
        </aside>

        <!-- KONTEN DINAMIS -->
        <section class="lg:col-span-3 space-y-8">
            @yield('pembelajaran-content')
        </section>

    </div>

</div>

@endsection
