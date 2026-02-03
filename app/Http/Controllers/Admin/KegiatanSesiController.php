<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kegiatan;
use App\Models\KegiatanSesi;
use Illuminate\Http\Request;

class KegiatanSesiController extends Controller
{
    public function index($id)
    {
        $kegiatan = Kegiatan::with('sesi')->findOrFail($id);
        return view('admin.kegiatan.sesi', compact('kegiatan'));
    }

    public function store(Request $request, $id)
    {
        $request->validate([
            'nama_sesi'     => 'required|string|max:100',
            'zoom_link'     => 'nullable|url',
            'waktu_mulai'   => 'required',
            'waktu_selesai' => 'required',
        ]);

        KegiatanSesi::create([
            'kegiatan_id'  => $id,
            'nama_sesi'    => $request->nama_sesi,
            'zoom_link'    => $request->zoom_link,
            'waktu_mulai'  => $request->waktu_mulai,
            'waktu_selesai'=> $request->waktu_selesai,
        ]);

        return back()->with('success','Sesi berhasil disimpan');
    }

    public function destroy($id)
    {
        KegiatanSesi::destroy($id);
        return back()->with('success','Sesi berhasil dihapus');
    }
}
