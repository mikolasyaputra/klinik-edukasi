<?php

namespace App\Http\Controllers\Narasumber;

use App\Http\Controllers\Controller;
use App\Models\Kegiatan;

class PengumpulanController extends Controller
{
    public function index($kegiatanId)
    {
        $kegiatan = Kegiatan::findOrFail($kegiatanId);

        return view('narasumber.pengumpulan.index', compact('kegiatan'));
    }
}
