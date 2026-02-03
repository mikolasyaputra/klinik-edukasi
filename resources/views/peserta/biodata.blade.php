@extends('layouts.user')

@section('title','Biodata Peserta')

@section('content')

<div class="max-w-2xl mx-auto bg-white p-6 rounded-xl shadow">

    <h2 class="text-2xl font-bold mb-6 text-blue-900">
        Biodata & Tanda Tangan Peserta
    </h2>

    @if(session('success'))
        <div class="mb-4 bg-green-100 text-green-700 px-4 py-2 rounded">
            {{ session('success') }}
        </div>
    @endif

    <form method="POST" action="{{ route('peserta.biodata.store', $kegiatan->id) }}">
        @csrf

        {{-- NAMA --}}
        <div class="mb-4">
            <label class="block text-sm font-semibold mb-1">Nama Lengkap</label>
            <input type="text" name="nama_lengkap"
                   value="{{ old('nama_lengkap', $biodata->nama_lengkap ?? auth()->user()->name) }}"
                   class="w-full border px-3 py-2 rounded" required>
        </div>

        {{-- INSTANSI --}}
        <div class="mb-4">
            <label class="block text-sm font-semibold mb-1">Instansi</label>
            <input type="text" name="instansi"
                   value="{{ old('instansi', $biodata->instansi ?? '') }}"
                   class="w-full border px-3 py-2 rounded" required>
        </div>

        {{-- NO HP --}}
        <div class="mb-4">
            <label class="block text-sm font-semibold mb-1">No HP</label>
            <input type="text" name="no_hp"
                   value="{{ old('no_hp', $biodata->no_hp ?? '') }}"
                   class="w-full border px-3 py-2 rounded" required>
        </div>

        {{-- TANDA TANGAN --}}
        <div class="mb-6">
            <label class="block text-sm font-semibold mb-2">
                Tanda Tangan Digital
            </label>

            <canvas id="signature-pad"
                    width="400"
                    height="180"
                    class="border rounded bg-white"></canvas>

            <input type="hidden" name="tanda_tangan" id="tanda_tangan">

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

{{-- SIGNATURE PAD --}}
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

        document.getElementById('tanda_tangan').value =
            signaturePad.toDataURL();
    }
</script>

@endsection
