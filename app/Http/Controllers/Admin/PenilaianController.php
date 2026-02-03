<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PendaftaranKegiatan;
use App\Models\Kegiatan;
use App\Models\Penilaian;
use Illuminate\Http\Request;

class PenilaianController extends Controller
{
    public function index($id)
    {
        $kegiatan = Kegiatan::findOrFail($id);

        $peserta = PendaftaranKegiatan::with('user')
            ->where('kegiatan_id', $id)
            ->where('status', 'diterima')
            ->get();

        $nilai = Penilaian::where('kegiatan_id', $id)
            ->get()
            ->keyBy('user_id');

        return view('admin.kegiatan.penilaian', compact(
            'kegiatan',
            'peserta',
            'nilai'
        ));
    }

    public function store(Request $request, $id)
    {
        foreach ($request->nilai as $userId => $nilai) {
            Penilaian::updateOrCreate(
                [
                    'kegiatan_id' => $id,
                    'user_id' => $userId,
                ],
                [
                    'nilai' => $nilai,
                    'catatan' => $request->catatan[$userId] ?? null,
                ]
            );
        }

        return back()->with('success', 'Nilai berhasil disimpan');
    }
}
