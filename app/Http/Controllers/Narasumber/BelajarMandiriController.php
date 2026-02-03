<?php

namespace App\Http\Controllers\Narasumber;

use App\Http\Controllers\Controller;
use App\Models\Kegiatan;

class BelajarMandiriController extends Controller
{
    public function index($id)
    {
        $kegiatan = Kegiatan::findOrFail($id);

        return view('narasumber.belajar-mandiri.index', compact('kegiatan'));
    }
}
