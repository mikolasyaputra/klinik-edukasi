@extends('layouts.user')

@section('content')
<div class="max-w-7xl mx-auto px-6 py-6">
    <div class="grid grid-cols-12 gap-6">

        <!-- SIDEBAR MENU (TETAP) -->
        <div class="col-span-12 md:col-span-3">
            <div class="bg-white rounded-2xl shadow p-4">
                <h3 class="font-bold text-blue-900 mb-4">Menu Pembelajaran</h3>

                <ul class="space-y-2 text-sm">
                    <li>
                    <a href="{{ route('peserta.belajar.mandiri', $kegiatan->id) }}"
   class="flex items-center gap-2 px-3 py-2 rounded-lg
   {{ request()->routeIs('peserta.belajar.mandiri') ? 'bg-blue-100 text-blue-700 font-semibold' : 'hover:bg-gray-100' }}">
    📘 Belajar Mandiri
</a>

                    </li>

                    <li>
                        <a href="{{ route('peserta.pendampingan', $kegiatan->id) }}"
                           class="flex items-center gap-2 px-3 py-2 rounded-lg
                           {{ request()->routeIs('peserta.pendampingan') ? 'bg-blue-100 text-blue-700 font-semibold' : 'hover:bg-gray-100' }}">
                            🤝 Pendampingan
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('peserta.tugas', $kegiatan->id) }}"
                           class="flex items-center gap-2 px-3 py-2 rounded-lg
                           {{ request()->routeIs('peserta.tugas') ? 'bg-blue-100 text-blue-700 font-semibold' : 'hover:bg-gray-100' }}">
                            📝 Tugas
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('peserta.evaluasi', $kegiatan->id) }}"
                           class="flex items-center gap-2 px-3 py-2 rounded-lg
                           {{ request()->routeIs('peserta.evaluasi') ? 'bg-blue-100 text-blue-700 font-semibold' : 'hover:bg-gray-100' }}">
                            📊 Evaluasi
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('peserta.penilaian', $kegiatan->id) }}"
                           class="flex items-center gap-2 px-3 py-2 rounded-lg
                           {{ request()->routeIs('peserta.penilaian') ? 'bg-blue-100 text-blue-700 font-semibold' : 'hover:bg-gray-100' }}">
                            🏆 Penilaian
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('peserta.biodata', $kegiatan->id) }}"
                           class="flex items-center gap-2 px-3 py-2 rounded-lg
                           {{ request()->routeIs('peserta.biodata') ? 'bg-blue-100 text-blue-700 font-semibold' : 'hover:bg-gray-100' }}">
                            ✍️ Biodata & TTD
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('peserta.sertifikat', $kegiatan->id) }}"
                           class="flex items-center gap-2 px-3 py-2 rounded-lg
                           {{ request()->routeIs('peserta.sertifikat') ? 'bg-blue-100 text-blue-700 font-semibold' : 'hover:bg-gray-100' }}">
                            🎓 Sertifikat
                        </a>
                    </li>
                </ul>
            </div>
        </div>

        <!-- KONTEN DINAMIS (BERUBAH) -->
        <div class="col-span-12 md:col-span-9">
            @yield('konten-pembelajaran')
        </div>

    </div>
</div>
@endsection
