<?php

namespace App\Http\Controllers\Peserta;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\Sertifikat;

class SertifikatPesertaController extends Controller
{
    public function index()
    {
        $userId = Auth::id();

        $sertifikat = Sertifikat::with('kegiatan')
            ->where('user_id', $userId)
            ->where('peran', 'peserta')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('peserta.sertifikat.index', compact('sertifikat'));
    }
}
