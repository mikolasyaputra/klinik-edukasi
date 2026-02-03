<?php

namespace App\Http\Controllers\Peserta;

use App\Http\Controllers\Controller;
use App\Models\Kegiatan;
use Carbon\Carbon;

class KegiatanSesiPesertaController extends Controller
{
    public function index($kegiatanId)
{
    $kegiatan = Kegiatan::findOrFail($kegiatanId);

    $sesi = KegiatanSesi::where('kegiatan_id', $kegiatanId)
        ->orderBy('jam_mulai')
        ->get();

    return view('peserta.pendampingan.index', compact('kegiatan','sesi'));
}   
}
