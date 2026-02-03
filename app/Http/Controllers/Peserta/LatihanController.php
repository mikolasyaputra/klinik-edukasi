<?php

namespace App\Http\Controllers\Peserta;

use App\Http\Controllers\Controller;
use App\Models\Materi;

class LatihanController extends Controller
{
    public function show(Materi $materi)
    {
        return view('peserta.latihan.show', compact('materi'));
    }
    
}
