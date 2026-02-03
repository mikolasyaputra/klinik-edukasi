@extends('layouts.app')

@section('title','Tambah Latihan')

@section('content')

<div class="max-w-4xl mx-auto px-6">

    <!-- HEADER -->
    <div class="mb-6 flex justify-between items-center">
        <div>
            <h2 class="text-2xl font-bold text-blue-900">
                ➕ Tambah Latihan
            </h2>
            <p class="text-sm text-gray-600">
                Buat latihan terlebih dahulu, lalu tambahkan soal pilihan ganda (A–D)
            </p>
        </div>

        <a href="{{ route('narasumber.latihan.index', $materi->id) }}"
           class="px-4 py-2 rounded-lg bg-gray-200 hover:bg-gray-300">
            ← Kembali
        </a>
    </div>

    <!-- FORM -->
    <form method="POST"
          action="{{ route('narasumber.latihan.store', $materi->id) }}"
          class="bg-white rounded-2xl shadow p-6 space-y-5">

        @csrf

        <!-- JUDUL -->
        <div>
            <label class="block text-sm font-semibold mb-1">
                Judul Latihan
            </label>
            <input type="text" name="judul" required
                   placeholder="Contoh: Latihan Materi 1"
                   class="w-full rounded-lg border px-4 py-2
                          focus:ring focus:ring-blue-200">
        </div>

        <!-- DESKRIPSI -->
        <div>
            <label class="block text-sm font-semibold mb-1">
                Deskripsi (opsional)
            </label>
            <textarea name="deskripsi" rows="4"
                      placeholder="Petunjuk singkat untuk peserta"
                      class="w-full rounded-lg border px-4 py-2
                             focus:ring focus:ring-blue-200"></textarea>
        </div>

        <!-- INFO -->
        <div class="p-4 rounded-lg bg-blue-50 text-blue-700 text-sm">
            ℹ️ Setelah latihan dibuat, Anda akan diarahkan untuk
            <strong>menambahkan soal pilihan ganda (A–D)</strong>.
        </div>

        <!-- SUBMIT -->
        <div class="flex justify-end">
            <button type="submit"
                    class="px-6 py-2 rounded-xl bg-blue-600
                           text-white font-semibold hover:bg-blue-700">
                Simpan & Tambah Soal →
            </button>
        </div>

    </form>

</div>

@endsection
