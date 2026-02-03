@extends('layouts.admin')

@section('title','Upload Sertifikat')

@section('content')

<div class="max-w-7xl mx-auto">

    <!-- HEADER -->
    <div class="mb-10">
        <h2 class="text-3xl font-extrabold text-blue-900 flex items-center gap-2">
            🎓 Upload Sertifikat
        </h2>
        <p class="text-gray-600 mt-1">
            Kelola sertifikat peserta & narasumber berdasarkan kegiatan
        </p>
    </div>

    @if(session('success'))
        <div class="mb-6 bg-green-50 border border-green-200 text-green-700 px-6 py-4 rounded-xl">
            ✅ {{ session('success') }}
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

        <!-- FORM -->
        <form method="POST" action="{{ route('admin.sertifikat.store') }}" class="space-y-6">
            @csrf

            <!-- KEGIATAN -->
            <div>
                <label class="text-sm font-semibold text-gray-700">Kegiatan</label>
                <select name="kegiatan_id" required
                        class="mt-1 w-full rounded-lg border-gray-300">
                    <option value="">— Pilih Kegiatan —</option>
                    @foreach($kegiatans as $k)
                        <option value="{{ $k->id }}">{{ $k->judul }}</option>
                    @endforeach
                </select>
            </div>

            <!-- NAMA MANUAL -->
            <div>
                <label class="text-sm font-semibold text-gray-700">
                    Nama Penerima Sertifikat
                </label>
                <input type="text"
                       name="nama"
                       required
                       placeholder="Contoh: Mikola Saputra"
                       class="mt-1 w-full rounded-lg border-gray-300">
            </div>

            <!-- PERAN -->
            <div>
                <label class="text-sm font-semibold text-gray-700">Peran</label>
                <select name="role" required
                        class="mt-1 w-full rounded-lg border-gray-300">
                    <option value="">— Pilih Peran —</option>
                    <option value="peserta">Peserta</option>
                    <option value="narasumber">Narasumber</option>
                </select>
            </div>

            <!-- LINK -->
            <div>
                <label class="text-sm font-semibold text-gray-700">
                    Link Sertifikat (Google Drive)
                </label>
                <input type="url"
                       name="file_url"
                       required
                       placeholder="https://drive.google.com/..."
                       class="mt-1 w-full rounded-lg border-gray-300">
            </div>

            <button type="submit"
                    class="w-full py-3 rounded-xl bg-blue-700 text-white font-bold hover:bg-blue-800 transition">
                Upload Sertifikat
            </button>
        </form>

        <!-- DAFTAR SERTIFIKAT -->
        <div class="lg:col-span-2 space-y-6">
            <h3 class="text-xl font-bold text-blue-900">
                📂 Sertifikat per Kegiatan
            </h3>

            @forelse($kegiatans as $k)
                <div class="bg-white rounded-2xl shadow border">
                    <div class="px-6 py-4 border-b flex justify-between items-center">
                        <h4 class="font-bold text-gray-800">{{ $k->judul }}</h4>
                        <span class="text-sm font-semibold text-blue-600">
                            {{ $k->sertifikats->count() }} Sertifikat
                        </span>
                    </div>

                    <div class="divide-y">
                        @forelse($k->sertifikats as $s)
                        <div class="px-6 py-4 flex justify-between items-center">
    <div>
        <p class="font-semibold">{{ $s->nama }}</p>
        <span class="text-xs text-gray-500">
            {{ ucfirst($s->role) }}
        </span>
    </div>

    <div class="flex items-center gap-4">

<!-- BUKA -->
<a href="{{ $s->file_url }}" target="_blank"
   class="text-blue-600 font-semibold hover:underline">
    🔗 Buka
</a>

<!-- EDIT LINK -->
<details class="relative">
    <summary class="cursor-pointer text-yellow-600 font-semibold hover:underline">
        ✏️ Edit
    </summary>

    <div class="absolute right-0 mt-2 bg-white border rounded shadow p-4 w-72 z-10">
        <form method="POST"
              action="{{ route('admin.sertifikat.update', $s->id) }}"
              class="space-y-3">
            @csrf
            @method('PUT')

            <input type="url"
                   name="file_url"
                   value="{{ $s->file_url }}"
                   required
                   class="w-full rounded border-gray-300 text-sm">

            <button type="submit"
                    class="w-full bg-yellow-500 text-white py-1 rounded hover:bg-yellow-600">
                Simpan
            </button>
        </form>
    </div>
</details>

<!-- HAPUS -->
<form method="POST"
      action="{{ route('admin.sertifikat.destroy', $s->id) }}"
      onsubmit="return confirm('Yakin hapus sertifikat ini?')">
    @csrf
    @method('DELETE')
    <button type="submit"
            class="text-red-600 font-semibold hover:underline">
        🗑 Hapus
    </button>
</form>

</div>

</div>
    @empty
      <div class="px-6 py-4 text-gray-500 text-sm">
      Belum ada sertifikat
                  </div>
        @endforelse
            </div>
                </div>
            @empty
                <p class="text-gray-500">Belum ada kegiatan</p>
            @endforelse
        </div>

    </div>
</div>
@endsection
