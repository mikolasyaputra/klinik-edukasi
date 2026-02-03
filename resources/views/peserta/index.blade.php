<?php

namespace App\Http\Controllers\Peserta;

use App\Http\Controllers\Controller;
use App\Models\Kegiatan;
use App\Models\PendaftaranKegiatan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class KegiatanPesertaController extends Controller
{
    public function index()
    {
        $kegiatans = Kegiatan::where('status','aktif')->get();
        return view('peserta.kegiatan.index', compact('kegiatans'));
    }

    public function daftar($id)
    {
        $userId = Auth::id();

        // Cek sudah daftar
        $sudah = PendaftaranKegiatan::where('kegiatan_id',$id)
                    ->where('user_id',$userId)
                    ->exists();

        if ($sudah) {
            return back()->with('error','Kamu sudah mendaftar kegiatan ini');
        }

        // Cek kuota
        $jumlah = PendaftaranKegiatan::where('kegiatan_id',$id)->count();
        $kegiatan = Kegiatan::findOrFail($id);

        if ($jumlah >= $kegiatan->kuota) {
            return back()->with('error','Kuota kegiatan sudah penuh');
        }

        // Simpan pendaftaran
        PendaftaranKegiatan::create([
            'kegiatan_id' => $id,
            'user_id' => $userId,
            'status' => 'menunggu'
        ]);

        return back()->with('success','Berhasil mendaftar, menunggu verifikasi');
    }
}
