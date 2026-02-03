@extends('layouts.admin')

@section('title','Edit Kegiatan')

@section('content')

<div class="max-w-3xl mx-auto">

    <h2 class="text-2xl font-bold text-blue-900 mb-6">
        Edit Kegiatan
    </h2>

    <form action="/admin/kegiatan/{{ $kegiatan->id }}"
          method="POST"
          class="bg-white p-6 rounded-xl shadow space-y-5">
        @csrf
        @method('PUT')

        {{-- JUDUL --}}
        <div>
            <label class="font-semibold">Judul Kegiatan</label>
            <input type="text" name="judul"
                   value="{{ $kegiatan->judul }}"
                   class="w-full border rounded p-2 mt-1"
                   required>
        </div>

        {{-- DESKRIPSI --}}
        <div>
            <label class="font-semibold">Deskripsi</label>
            <textarea name="deskripsi" rows="4"
                      class="w-full border rounded p-2 mt-1"
                      required>{{ $kegiatan->deskripsi }}</textarea>
        </div>

        {{-- JENJANG --}}
        <div>
            <label class="font-semibold">Jenjang</label>
            <select name="jenjang"
                    class="w-full border rounded p-2 mt-1"
                    required>
                <option value="SLB" {{ $kegiatan->jenjang=='SLB'?'selected':'' }}>SLB</option>
                <option value="SD" {{ $kegiatan->jenjang=='SD'?'selected':'' }}>SD</option>
                <option value="SMP" {{ $kegiatan->jenjang=='SMP'?'selected':'' }}>SMP</option>
                <option value="SMA" {{ $kegiatan->jenjang=='SMA'?'selected':'' }}>SMA</option>
                <option value="SMK" {{ $kegiatan->jenjang=='SMK'?'selected':'' }}>SMK</option>
            </select>
        </div>

        {{-- JENIS KEGIATAN --}}
        <div>
            <label class="font-semibold">Jenis Kegiatan</label>
            <select name="jenis_kegiatan"
                    class="w-full border rounded p-2 mt-1"
                    required>
                <option value="daring" {{ $kegiatan->jenis_kegiatan=='daring'?'selected':'' }}>Daring</option>
                <option value="luring" {{ $kegiatan->jenis_kegiatan=='luring'?'selected':'' }}>Luring</option>
            </select>
        </div>

        {{-- LOKASI --}}
        <div>
            <label class="font-semibold">Lokasi (Luring)</label>
            <input type="text" name="lokasi"
                   value="{{ $kegiatan->lokasi }}"
                   class="w-full border rounded p-2 mt-1">
        </div>

        {{-- TANGGAL --}}
        <div>
            <label class="font-semibold">Tanggal Kegiatan</label>
            <input type="date" name="tanggal"
                   value="{{ $kegiatan->tanggal }}"
                   class="w-full border rounded p-2 mt-1"
                   required>
        </div>

        {{-- KUOTA --}}
        <div>
            <label class="font-semibold">Kuota Peserta</label>
            <input type="number" name="kuota"
                   value="{{ $kegiatan->kuota }}"
                   class="w-full border rounded p-2 mt-1"
                   required>
        </div>

        {{-- STATUS --}}
        <div>
            <label class="font-semibold">Status</label>
            <select name="status"
                    class="w-full border rounded p-2 mt-1"
                    required>
                <option value="aktif" {{ $kegiatan->status=='aktif'?'selected':'' }}>Aktif</option>
                <option value="nonaktif" {{ $kegiatan->status=='nonaktif'?'selected':'' }}>Nonaktif</option>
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
            <option value="{{ $narasumber->id }}"
                {{ $kegiatan->narasumber_id == $narasumber->id ? 'selected' : '' }}>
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
                Update
            </button>
        </div>

    </form>
</div>

@endsection
