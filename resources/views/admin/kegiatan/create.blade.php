@extends('layouts.admin')

@section('title','Tambah Kegiatan')

@section('content')

<div class="max-w-3xl mx-auto">

    <h2 class="text-2xl font-bold text-blue-900 mb-6">
        Tambah Kegiatan
    </h2>

    <form action="/admin/kegiatan" method="POST"
          class="bg-white p-6 rounded-xl shadow space-y-5">
        @csrf

        {{-- JUDUL --}}
        <div>
            <label class="font-semibold">Judul Kegiatan</label>
            <input type="text" name="judul"
                   class="w-full border rounded p-2 mt-1"
                   required>
        </div>

        {{-- DESKRIPSI --}}
        <div>
            <label class="font-semibold">Deskripsi</label>
            <textarea name="deskripsi" rows="4"
                      class="w-full border rounded p-2 mt-1"
                      required></textarea>
        </div>

        {{-- JENJANG --}}
        <div>
            <label class="font-semibold">Jenjang</label>
            <select name="jenjang"
                    class="w-full border rounded p-2 mt-1"
                    required>
                <option value="">-- Pilih Jenjang --</option>
                <option value="SLB">SLB</option>
                <option value="SD">SD</option>
                <option value="SMP">SMP</option>
                <option value="SMA">SMA</option>
                <option value="SMK">SMK</option>
            </select>
        </div>

        {{-- JENIS KEGIATAN --}}
        <div>
            <label class="font-semibold">Jenis Kegiatan</label>
            <select name="jenis_kegiatan"
                    class="w-full border rounded p-2 mt-1"
                    required>
                <option value="">-- Pilih Jenis --</option>
                <option value="daring">Daring</option>
                <option value="luring">Luring</option>
            </select>
        </div>

        {{-- LOKASI --}}
        <div>
            <label class="font-semibold">Lokasi (Luring)</label>
            <input type="text" name="lokasi"
                   class="w-full border rounded p-2 mt-1"
                   placeholder="Isi jika kegiatan luring">
        </div>

        {{-- TANGGAL --}}
        <div>
            <label class="font-semibold">Tanggal Kegiatan</label>
            <input type="date" name="tanggal"
                   class="w-full border rounded p-2 mt-1"
                   required>
        </div>

        {{-- KUOTA --}}
        <div>
            <label class="font-semibold">Kuota Peserta</label>
            <input type="number" name="kuota"
                   class="w-full border rounded p-2 mt-1"
                   required>
        </div>

        {{-- STATUS --}}
        <div>
            <label class="font-semibold">Status</label>
            <select name="status"
                    class="w-full border rounded p-2 mt-1"
                    required>
                <option value="aktif">Aktif</option>
                <option value="nonaktif">Nonaktif</option>
            </select>
        </div>

        {{-- NARASUMBER --}}
<div>
    <label class="font-semibold">Narasumber</label>

    <select name="narasumber_id"
            class="w-full border rounded p-2 mt-1"
            required>
        <option value="">-- Pilih Narasumber --</option>

        @foreach($narasumbers as $narasumber)
            <option value="{{ $narasumber->id }}">
                {{ $narasumber->name }}
            </option>
        @endforeach
    </select>
</div>


        {{-- BUTTON --}}
        <div class="flex justify-end gap-3 pt-4">
            <a href="/admin/kegiatan"
               class="px-4 py-2 bg-gray-200 rounded">
                Batal
            </a>

            <button type="submit"
                    class="px-6 py-2 bg-blue-700 text-white rounded font-semibold">
                Simpan
            </button>
        </div>

    </form>
</div>

@endsection
