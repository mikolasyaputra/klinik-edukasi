<?php

namespace App\Http\Controllers\Peserta;

use App\Http\Controllers\Controller;
use App\Models\PendaftaranKegiatan;
use Illuminate\Support\Facades\Auth;

class DashboardPesertaController extends Controller
{
    public function index()
{
    $userId = Auth::id();

    $pendaftarans = PendaftaranKegiatan::with('kegiatan')
        ->where('user_id', $userId)
        ->orderBy('created_at', 'desc')
        ->get();

    $total = $pendaftarans->count();
    $diterima = $pendaftarans->where('status', 'diterima')->count();
    $menunggu = $pendaftarans->where('status', 'menunggu')->count();

    return view('peserta.dashboard', compact(
        'pendaftarans',
        'total',
        'diterima',
        'menunggu'
    ));
}
}
