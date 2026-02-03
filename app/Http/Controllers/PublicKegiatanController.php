<?php

namespace App\Http\Controllers;

use App\Models\Kegiatan;
use Illuminate\Http\Request;

class PublicKegiatanController extends Controller
{
    public function index(Request $request)
    {
        $query = Kegiatan::query();

        // SEARCH JUDUL KEGIATAN
        if ($request->filled('q')) {
            $query->where('judul', 'like', '%' . $request->q . '%');
        }

        // FILTER BULAN DARI TANGGAL
        if ($request->filled('bulan')) {
            $query->whereMonth('tanggal', $request->bulan);
        }

        $kegiatan = $query
            ->orderBy('tanggal', 'desc')
            ->get();

        return view('public.kegiatan', compact('kegiatan'));
    }
}
