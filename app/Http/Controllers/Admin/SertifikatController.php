<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kegiatan;
use App\Models\Sertifikat;
use Illuminate\Http\Request;

class SertifikatController extends Controller
{
    public function index()
    {
        $kegiatans = Kegiatan::with('sertifikats')->get();

        return view('admin.sertifikat.index', compact('kegiatans'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'kegiatan_id' => 'required|exists:kegiatans,id',
            'nama'        => 'required|string',
            'role'        => 'required|in:peserta,narasumber',
            'file_url'    => 'required|url',
        ]);

        Sertifikat::create([
            'kegiatan_id' => $request->kegiatan_id,
            'nama'        => $request->nama,
            'role'        => $request->role,
            'file_url'    => $request->file_url,
        ]);

        return redirect()
            ->route('admin.sertifikat.index')
            ->with('success', 'Sertifikat berhasil diupload');
    }

    public function destroy($id)
    {
        Sertifikat::findOrFail($id)->delete();

        return back()->with('success', 'Sertifikat berhasil dihapus');
    }
    public function update(Request $request, $id)
{
    $request->validate([
        'file_url' => 'required|url',
    ]);

    $sertifikat = Sertifikat::findOrFail($id);
    $sertifikat->update([
        'file_url' => $request->file_url,
    ]);

    return back()->with('success', 'Link sertifikat berhasil diperbarui');
}

}
