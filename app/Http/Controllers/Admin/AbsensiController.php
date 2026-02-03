<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Absensi;
use App\Models\Kegiatan;
use Illuminate\Http\Request;
use Carbon\Carbon;

class AbsensiController extends Controller
{
    // TAMPIL ABSENSI PESERTA PER KEGIATAN
    public function index($kegiatanId)
    {
        $kegiatan = Kegiatan::with('peserta')->findOrFail($kegiatanId);

        return view('admin.absensi.index', compact('kegiatan'));
    }

    // SIMPAN ABSENSI PAGI / SIANG
    public function store(Request $request)
    {
        Absensi::updateOrCreate(
            [
                'kegiatan_id' => $request->kegiatan_id,
                'user_id'     => $request->user_id,
                'sesi'        => $request->sesi,
            ],
            [
                'status'      => 'hadir',
                'waktu_absen' => Carbon::now()
            ]
        );

        return back()->with('success', 'Absensi tersimpan');
    }
}
