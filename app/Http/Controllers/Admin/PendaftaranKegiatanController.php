<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PendaftaranKegiatan;
use App\Models\Kegiatan;

class PendaftaranKegiatanController extends Controller
{
    public function index($kegiatanId)
    {
        $kegiatan = Kegiatan::findOrFail($kegiatanId);

        $pendaftarans = PendaftaranKegiatan::with('user')
            ->where('kegiatan_id', $kegiatanId)
            ->get();

        return view('admin.kegiatan.peserta',
            compact('kegiatan','pendaftarans'));
    }

    public function terima($id)
    {
        PendaftaranKegiatan::where('id',$id)
            ->update(['status'=>'diterima']);

        return back()->with('success','Peserta diterima');
    }

    public function tolak($id)
    {
        PendaftaranKegiatan::where('id',$id)
            ->update(['status'=>'ditolak']);

        return back()->with('success','Peserta ditolak');
    }

    public function destroy($id)
    {
        $pendaftaran = PendaftaranKegiatan::findOrFail($id);
        $pendaftaran->delete();

        return back()->with('success', 'Peserta berhasil dihapus dari kegiatan');
    }
}
