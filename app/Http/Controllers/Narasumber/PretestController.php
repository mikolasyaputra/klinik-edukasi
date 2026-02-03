<?php

namespace App\Http\Controllers\Narasumber;

use App\Http\Controllers\Controller;
use App\Models\Kegiatan;

class PretestController extends Controller
{
    public function index(Kegiatan $kegiatan)
    {
        return view('narasumber.pretest.index', compact('kegiatan'));
    }

    public function toggle(Kegiatan $kegiatan)
    {
        // logika buka/tutup pretest
        return back()->with('success','Pretest dibuka');
    }
}


