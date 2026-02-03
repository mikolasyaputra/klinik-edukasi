<?php

namespace App\Http\Controllers\Narasumber;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\Kegiatan;

class SertifikatNarasumberController extends Controller
{
    public function index()
    {
        // Ambil kegiatan SELESAI yang diampu narasumber
        $kegiatan = Kegiatan::where('narasumber_id', Auth::id())
            ->where('status', 'selesai')
            ->orderBy('tanggal', 'desc')
            ->get();

        return view('narasumber.sertifikat.index', compact('kegiatan'));
    }
}
