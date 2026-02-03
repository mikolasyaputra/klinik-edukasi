<?php

namespace App\Http\Controllers\Narasumber;

use App\Http\Controllers\Controller;
use App\Models\Kegiatan;
use App\Models\PretestSoal;
use Illuminate\Http\Request;

class PretestNarasumberController extends Controller
{
    public function index($kegiatanId)
    {
        $kegiatan = Kegiatan::findOrFail($kegiatanId);
        $soal = PretestSoal::where('kegiatan_id', $kegiatanId)->get();

        return view('narasumber.pretest.index', compact('kegiatan','soal'));
    }

    public function store(Request $request, $kegiatanId)
    {
        $request->validate([
            'pertanyaan' => 'required',
            'opsi_a' => 'required',
            'opsi_b' => 'required',
            'opsi_c' => 'required',
            'opsi_d' => 'required',
            'jawaban_benar' => 'required|in:A,B,C,D',
        ]);

        PretestSoal::create([
            'kegiatan_id' => $kegiatanId,
            'pertanyaan' => $request->pertanyaan,
            'opsi_a' => $request->opsi_a,
            'opsi_b' => $request->opsi_b,
            'opsi_c' => $request->opsi_c,
            'opsi_d' => $request->opsi_d,
            'jawaban_benar' => $request->jawaban_benar,
        ]);

        return back()->with('success','Soal pretest berhasil ditambahkan');
    }

    public function destroy(PretestSoal $soal)
    {
        $soal->delete();
        return back()->with('success','Soal berhasil dihapus');
    }
}
