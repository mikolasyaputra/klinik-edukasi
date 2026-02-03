<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kegiatan;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $totalKegiatan   = Kegiatan::count();

        $kegiatanAktif   = Kegiatan::where('status', 'aktif')->count();

        $totalPeserta    = User::where('role', 'peserta')->count();

        $totalNarasumber = User::where('role', 'narasumber')->count();

        return view('admin.dashboard', compact(
            'totalKegiatan',
            'kegiatanAktif',
            'totalPeserta',
            'totalNarasumber'
        ));
    }
}
