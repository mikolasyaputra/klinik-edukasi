<?php

namespace App\Http\Controllers\Narasumber;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\JawabanTugas; // ✅ WAJIB

class JawabanController extends Controller
{
    public function nilai($jawaban)
    {
        $jawaban = JawabanTugas::with('user')->findOrFail($jawaban);

        return view('narasumber.jawaban.nilai', compact('jawaban'));
    }

    public function simpanNilai(Request $request, $jawaban)
    {
        $request->validate([
            'nilai' => 'required|numeric|min:0|max:100',
        ]);

        $jawaban = JawabanTugas::findOrFail($jawaban);

        $jawaban->update([
            'nilai' => $request->nilai,
            'status' => 'dinilai', // opsional tapi DISARANKAN
        ]);

        return back()->with('success', 'Nilai berhasil disimpan');
    }
}
