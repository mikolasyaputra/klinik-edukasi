<?php

namespace App\Http\Controllers\Peserta;

use App\Http\Controllers\Controller;
use App\Models\BiodataPeserta;
use App\Models\Kegiatan;
use Illuminate\Http\Request;

class BiodataPesertaController extends Controller
{
    public function form($id)
    {
        $kegiatan = Kegiatan::findOrFail($id);

        $biodata = BiodataPeserta::where('user_id', auth()->id())
                    ->where('kegiatan_id', $id)
                    ->first();

        return view('peserta.biodata.form', compact('kegiatan','biodata'));
    }

    public function store(Request $request, $id)
{
    $request->validate([
        'nik'        => 'required',
        'no_hp'      => 'required',
        'instansi'   => 'required',
        'ttd_base64' => 'required'
    ]);

    BiodataPeserta::updateOrCreate(
        [
            'user_id'     => auth()->id(),
            'kegiatan_id' => $id
        ],
        [
            'nip'           => $request->nip,
            'pangkat_gol'   => $request->pangkat_gol,
            'nik'           => $request->nik,
            'jenis_kelamin' => $request->jenis_kelamin,
            'ttl'           => $request->ttl,
            'agama'         => $request->agama,
            'pendidikan'    => $request->pendidikan,
            'jurusan'       => $request->jurusan,
            'no_hp'         => $request->no_hp,
            'instansi'      => $request->instansi,
            'alamat'        => $request->alamat,
            'kabupaten'     => $request->kabupaten,
            'jabatan' => $request->jabatan,
            'status'        => 'sudah_ttd',
            'ttd_base64'    => $request->ttd_base64,
            'ttd_at'        => now()
        ]
    );

    return back()->with('success', 'Biodata & Tanda Tangan berhasil disimpan');
}

}

