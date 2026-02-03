<?php

namespace App\Http\Controllers\Narasumber;

use App\Http\Controllers\Controller;
use App\Models\Kegiatan;

class EvaluasiController extends Controller
{
    public function index($kegiatan)
    {
        $kegiatan = Kegiatan::findOrFail($kegiatan);
        return view('narasumber.evaluasi.index', compact('kegiatan'));
    }
}
