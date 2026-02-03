@extends('layouts.admin')

@section('title','Detail Kegiatan')

@section('content')

<div class="max-w-7xl mx-auto px-6">

    <!-- HEADER -->
    <div class="mb-8 flex justify-between items-center">
        <div>
            <h2 class="text-3xl font-bold text-blue-900">
                {{ $kegiatan->judul }}
            </h2>
            <p class="text-gray-600 mt-1">
                Detail & Manajemen Kegiatan
            </p>
        </div>

        <a href="/admin/kegiatan"
           class="px-5 py-2 rounded-xl bg-gray-200 text-gray-800 font-semibold hover:bg-gray-300">
            ← Kembali
        </a>
    </div>

    <!-- INFO KEGIATAN -->
    <div class="bg-white rounded-3xl shadow-xl p-8 mb-10 border">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
            <div>
                <p class="text-sm text-gray-500">Tanggal</p>
                <p class="font-semibold text-lg">{{ $kegiatan->tanggal }}</p>
            </div>
            <div>
                <p class="text-sm text-gray-500">Kuota</p>
                <p class="font-semibold text-lg">{{ $kegiatan->kuota }}</p>
            </div>
            <div>
                <p class="text-sm text-gray-500">Jumlah Sesi</p>
                <p class="font-semibold text-lg">{{ $kegiatan->sesi->count() }} Sesi</p>
            </div>
            <div>
                <p class="text-sm text-gray-500">Status</p>
                <span class="px-4 py-1.5 rounded-full text-sm font-semibold
                    {{ $kegiatan->status == 'aktif'
                        ? 'bg-green-100 text-green-700'
                        : 'bg-gray-200 text-gray-700' }}">
                    {{ ucfirst($kegiatan->status) }}
                </span>
            </div>
        </div>
    </div>

    <!-- FITUR ADMIN -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">

        <!-- PENDAMPINGAN / ZOOM -->
        <div class="bg-white rounded-3xl shadow-lg p-6 border">
            <h3 class="text-lg font-bold text-blue-900 mb-2">🤝 Pendampingan</h3>
            <p class="text-sm text-gray-600 mb-4">
                Upload & kelola link Zoom kegiatan
            </p>
            <a href="/admin/kegiatan/{{ $kegiatan->id }}/sesi"
               class="inline-block px-4 py-2 rounded-xl bg-purple-600 text-white text-sm font-semibold">
                Kelola Zoom
            </a>
        </div>

        <!-- EVALUASI -->
        <div class="bg-white rounded-3xl shadow-lg p-6 border">
            <h3 class="text-lg font-bold text-blue-900 mb-2">📊 Evaluasi</h3>
            <p class="text-sm text-gray-600 mb-4">
                Pre-test & Post-test peserta
            </p>
            <a href="/admin/kegiatan/{{ $kegiatan->id }}/evaluasi"
               class="inline-block px-4 py-2 rounded-xl bg-indigo-600 text-white text-sm font-semibold">
                Kelola Evaluasi
            </a>
        </div>

        <!-- SERTIFIKAT -->
        <div class="bg-white rounded-3xl shadow-lg p-6 border">
            <h3 class="text-lg font-bold text-blue-900 mb-2">🎓 Sertifikat</h3>
            <p class="text-sm text-gray-600 mb-4">
                Generate sertifikat peserta
            </p>
            <a href="/admin/kegiatan/{{ $kegiatan->id }}/sertifikat"
               class="inline-block px-4 py-2 rounded-xl bg-emerald-600 text-white text-sm font-semibold">
                Kelola Sertifikat
            </a>
        </div>
        <!-- BIODATA & TTD PESERTA -->
<div class="bg-white rounded-3xl shadow-lg p-6 border">
    <h3 class="text-lg font-bold text-blue-900 mb-2">
        ✍️ Biodata & TTD Peserta
    </h3>
    <p class="text-sm text-gray-600 mb-4">
        Biodata dan tanda tangan digital peserta
    </p>

    <a href="{{ route('admin.biodata.index', $kegiatan->id) }}"
   class="inline-block px-4 py-2 rounded-xl
          bg-blue-700 text-white text-sm font-semibold">
    Lihat Biodata & TTD
</a>
</div>
    </div>

</div>

@endsection
