@extends('layouts.user')

@section('title','Biodata Peserta')

@section('content')

<div class="max-w-3xl mx-auto bg-white p-6 rounded-2xl shadow">

    {{-- BACK BUTTON --}}
    <div class="mb-4">
        <a href="{{ url()->previous() }}"
           class="inline-flex items-center gap-2 text-sm
                  text-blue-700 hover:text-blue-900 font-semibold">
            ← Kembali
        </a>
    </div>

    <h2 class="text-2xl font-bold mb-2 text-blue-900">
        Biodata & Tanda Tangan Peserta
    </h2>

    <p class="text-gray-600 mb-6">
        Kegiatan: <b>{{ $kegiatan->judul }}</b>
    </p>

    @if(session('success'))
        <div class="mb-4 bg-green-100 text-green-700 px-4 py-2 rounded">
            {{ session('success') }}
        </div>
    @endif

    <form method="POST"
          action="{{ route('peserta.biodata.store', $kegiatan->id) }}">
        @csrf

        {{-- NAMA (READ ONLY) --}}
        <div class="mb-4">
            <label class="block text-sm font-semibold mb-1">Nama Lengkap</label>
            <input type="text"
                   value="{{ auth()->user()->name }}"
                   class="w-full border px-3 py-2 rounded bg-gray-100"
                   readonly>
        </div>

        {{-- NIP --}}
        <div class="mb-4">
            <label class="block text-sm font-semibold mb-1">NIP</label>
            <input type="text" name="nip"
                   value="{{ old('nip', $biodata->nip ?? '') }}"
                   class="w-full border px-3 py-2 rounded">
        </div>

        {{-- PANGKAT / GOL --}}
        <div class="mb-4">
            <label class="block text-sm font-semibold mb-1">Pangkat / Gol</label>
            <input type="text" name="pangkat_gol"
                   value="{{ old('pangkat_gol', $biodata->pangkat_gol ?? '') }}"
                   class="w-full border px-3 py-2 rounded">
        </div>

        {{-- NIK --}}
        <div class="mb-4">
            <label class="block text-sm font-semibold mb-1">NIK</label>
            <input type="text" name="nik"
                   value="{{ old('nik', $biodata->nik ?? '') }}"
                   class="w-full border px-3 py-2 rounded"
                   required>
        </div>

        {{-- JENIS KELAMIN --}}
        <div class="mb-4">
            <label class="block text-sm font-semibold mb-1">Jenis Kelamin</label>
            <select name="jenis_kelamin"
                    class="w-full border px-3 py-2 rounded">
                <option value="">-- Pilih --</option>
                <option value="Laki-laki"
                    {{ old('jenis_kelamin', $biodata->jenis_kelamin ?? '') == 'Laki-laki' ? 'selected' : '' }}>
                    Laki-laki
                </option>
                <option value="Perempuan"
                    {{ old('jenis_kelamin', $biodata->jenis_kelamin ?? '') == 'Perempuan' ? 'selected' : '' }}>
                    Perempuan
                </option>
            </select>
        </div>

        {{-- TEMPAT / TGL LAHIR --}}
        <div class="mb-4">
            <label class="block text-sm font-semibold mb-1">Tempat / Tgl Lahir</label>
            <input type="text" name="ttl"
                   placeholder="Contoh: Pekanbaru, 12 Januari 1990"
                   value="{{ old('ttl', $biodata->ttl ?? '') }}"
                   class="w-full border px-3 py-2 rounded">
        </div>

        {{-- AGAMA --}}
        <div class="mb-4">
            <label class="block text-sm font-semibold mb-1">Agama</label>
            <input type="text" name="agama"
                   value="{{ old('agama', $biodata->agama ?? '') }}"
                   class="w-full border px-3 py-2 rounded">
        </div>

        {{-- PENDIDIKAN --}}
        <div class="mb-4">
            <label class="block text-sm font-semibold mb-1">Pendidikan</label>
            <input type="text" name="pendidikan"
                   value="{{ old('pendidikan', $biodata->pendidikan ?? '') }}"
                   class="w-full border px-3 py-2 rounded">
        </div>

        {{-- JURUSAN --}}
        <div class="mb-4">
            <label class="block text-sm font-semibold mb-1">Jurusan</label>
            <input type="text" name="jurusan"
                   value="{{ old('jurusan', $biodata->jurusan ?? '') }}"
                   class="w-full border px-3 py-2 rounded">
        </div>

        {{-- EMAIL --}}
        <div class="mb-4">
            <label class="block text-sm font-semibold mb-1">Email</label>
            <input type="email"
                   value="{{ auth()->user()->email }}"
                   class="w-full border px-3 py-2 rounded bg-gray-100"
                   readonly>
        </div>

        {{-- NO HP --}}
        <div class="mb-4">
            <label class="block text-sm font-semibold mb-1">No HP / WA</label>
            <input type="text" name="no_hp"
                   value="{{ old('no_hp', $biodata->no_hp ?? '') }}"
                   class="w-full border px-3 py-2 rounded"
                   required>
        </div>

        {{-- INSTANSI --}}
        <div class="mb-4">
            <label class="block text-sm font-semibold mb-1">Instansi Asal</label>
            <input type="text" name="instansi"
                   value="{{ old('instansi', $biodata->instansi ?? '') }}"
                   class="w-full border px-3 py-2 rounded"
                   required>
        </div>

        {{-- ALAMAT --}}
        <div class="mb-4">
            <label class="block text-sm font-semibold mb-1">Alamat</label>
            <textarea name="alamat"
                      class="w-full border px-3 py-2 rounded"
                      rows="2">{{ old('alamat', $biodata->alamat ?? '') }}</textarea>
        </div>

        {{-- KABUPATEN --}}
        <div class="mb-4">
            <label class="block text-sm font-semibold mb-1">Kabupaten</label>
            <input type="text" name="kabupaten"
                   value="{{ old('kabupaten', $biodata->kabupaten ?? '') }}"
                   class="w-full border px-3 py-2 rounded">
        </div>

        {{-- STATUS --}}
        <div class="mb-4">
            <label class="block text-sm font-semibold mb-1">Status</label>
            <input type="text" name="status"
                   placeholder="PNS / PPPK / Honorer / Lainnya"
                   value="{{ old('status', $biodata->status ?? '') }}"
                   class="w-full border px-3 py-2 rounded">
        </div>

        {{-- TANDA TANGAN --}}
        <div class="mb-6">
            <label class="block text-sm font-semibold mb-2">
                Tanda Tangan Digital
            </label>

            <canvas id="signature-pad"
                    width="420"
                    height="180"
                    class="border rounded bg-white"></canvas>

            <input type="hidden" name="ttd_base64" id="ttd_base64">

            <div class="mt-2 flex gap-2">
                <button type="button"
                        onclick="clearPad()"
                        class="px-3 py-1 bg-gray-500 text-white rounded text-xs">
                    Ulangi
                </button>
            </div>
        </div>

        {{-- SUBMIT --}}
        <button type="submit"
                onclick="saveSignature(event)"
                class="w-full px-4 py-2 bg-blue-700 text-white rounded font-semibold">
            Simpan Biodata & TTD
        </button>

    </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/signature_pad@4.0.0/dist/signature_pad.umd.min.js"></script>
<script>
    const canvas = document.getElementById('signature-pad');
    const signaturePad = new SignaturePad(canvas);

    function clearPad() {
        signaturePad.clear();
    }

    function saveSignature(e) {
        if (signaturePad.isEmpty()) {
            e.preventDefault();
            alert('Silakan tanda tangan terlebih dahulu');
            return;
        }

        document.getElementById('ttd_base64').value =
            signaturePad.toDataURL();
    }
</script>

@endsection
