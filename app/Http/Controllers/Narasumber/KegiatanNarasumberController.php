<?php

namespace App\Http\Controllers\Narasumber;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\Kegiatan;

class KegiatanNarasumberController extends Controller
{
    public function index()
    {
        $kegiatan = Kegiatan::where('narasumber_id', Auth::id())
            ->orderBy('tanggal', 'asc')
            ->get();

        return view('narasumber.kegiatan.index', compact('kegiatan'));
    }

    public function show($id)
    {
        $kegiatan = Kegiatan::where('id', $id)
            ->where('narasumber_id', Auth::id())
            ->firstOrFail();

        return view('narasumber.kegiatan.show', compact('kegiatan'));
    }
}
