<?php

namespace App\Http\Controllers\Peserta;

use App\Http\Controllers\Controller;
use App\Models\Kegiatan;
use App\Models\Tugas;
use App\Models\JawabanTugas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TugasPesertaController extends Controller
{
    public function index($id)
    {
        $kegiatan = Kegiatan::findOrFail($id);
    
        $tugas = Tugas::with(['pengumpulan.user'])
            ->where('kegiatan_id', $id)
            ->get();
    
        return view('narasumber.tugas.index', compact('kegiatan','tugas'));
    }
    

    public function create($tugasId)
    {
        $tugas = Tugas::findOrFail($tugasId);
        return view('peserta.tugas.upload', compact('tugas'));
    }

    public function store(Request $request, $tugasId)
    {
        $request->validate([
            'file_jawaban' => 'required|mimes:pdf,doc,docx,zip|max:5120'
        ]);

        $path = $request->file('file_jawaban')
            ->store('jawaban_tugas', 'public');

        JawabanTugas::updateOrCreate(
            [
                'tugas_id' => $tugasId,
                'user_id' => Auth::id(),
            ],
            [
                'file_jawaban' => $path,
                'status' => 'dikirim',
            ]
        );

        return back()->with('success', 'Jawaban berhasil diupload');
    }
}
