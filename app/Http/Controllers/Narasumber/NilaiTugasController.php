<?php

namespace App\Http\Controllers\Narasumber;

use App\Http\Controllers\Controller;
use App\Models\Tugas;
use App\Models\JawabanTugas;
use Illuminate\Http\Request;

class NilaiTugasController extends Controller
{
    // halaman nilai
    public function index($tugasId)
    {
        $tugas = Tugas::findOrFail($tugasId);

        $jawaban = JawabanTugas::with('user')
            ->where('tugas_id', $tugasId)
            ->get();

        return view('narasumber.tugas.nilai', compact('tugas','jawaban'));
    }

    // simpan nilai
    public function simpan(Request $request, $id)
    {
        $request->validate([
            'nilai' => 'required|numeric|min:0|max:100',
            'catatan' => 'nullable'
        ]);

        $jawaban = JawabanTugas::findOrFail($id);
        $jawaban->nilai = $request->nilai;
        $jawaban->catatan = $request->catatan;
        $jawaban->status = 'dinilai';
        $jawaban->save();

        return back()->with('success','Nilai berhasil disimpan');
    }
}
