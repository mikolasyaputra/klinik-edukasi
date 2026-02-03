<?php

namespace App\Http\Controllers\Narasumber;

use App\Http\Controllers\Controller;
use App\Models\Latihan;
use App\Models\LatihanSoal;
use Illuminate\Http\Request;

class SoalLatihanController extends Controller
{
    public function index(Latihan $latihan)
    {
        $soal = LatihanSoal::where('latihan_id', $latihan->id)->get();
        return view('narasumber.latihan.soal', compact('latihan','soal'));
    }

    public function store(Request $request, Latihan $latihan)
    {
        LatihanSoal::create([
            'latihan_id' => $latihan->id,
            'pertanyaan' => $request->pertanyaan,
            'opsi_a' => $request->opsi_a,
            'opsi_b' => $request->opsi_b,
            'opsi_c' => $request->opsi_c,
            'opsi_d' => $request->opsi_d,
            'jawaban_benar' => $request->jawaban_benar,
        ]);

        return back()->with('success','Soal berhasil ditambahkan');
    }
}
