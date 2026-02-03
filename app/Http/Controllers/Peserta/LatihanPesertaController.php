<?php

namespace App\Http\Controllers\Peserta;

use App\Http\Controllers\Controller;
use App\Models\Materi;
use Illuminate\Support\Facades\Auth;

class LatihanPesertaController extends Controller
{
    public function mulai(Materi $materi)
    {
        // ambil latihan + soal (hanya publish)
        $latihan = $materi->latihan()
            ->where('status', 'publish')
            ->with('soal')
            ->first();

        if (!$latihan) {
            return back()->with('error', 'Latihan belum tersedia');
        }

        return view('peserta.latihan.mulai', compact('materi','latihan'));
    }
}
