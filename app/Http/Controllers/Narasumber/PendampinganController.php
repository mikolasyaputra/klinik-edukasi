<?php

namespace App\Http\Controllers\Narasumber;

use App\Http\Controllers\Controller;
use App\Models\Kegiatan;

class PendampinganController extends Controller
{
    public function index($kegiatan)
    {
        $kegiatan = Kegiatan::with('sesi')->findOrFail($kegiatan);

        return view(
            'narasumber.pendampingan.index',
            compact('kegiatan')
        );
    }
}
