<?php

namespace App\Http\Controllers\Narasumber;

use App\Http\Controllers\Controller;
use App\Models\Tugas;
use App\Models\Kegiatan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class TugasController extends Controller
{
    /* ======================
     * LIST TUGAS
     * ====================== */
    public function index($kegiatanId)
    {
        $kegiatan = Kegiatan::findOrFail($kegiatanId);

        $tugas = Tugas::where('kegiatan_id', $kegiatanId)
            ->latest()
            ->get();

        return view('narasumber.tugas.index', compact('kegiatan','tugas'));
    }

    /* ======================
     * SIMPAN TUGAS
     * ====================== */
    public function store(Request $request, $kegiatanId)
    {
        $request->validate([
            'judul' => 'required',
            'deskripsi' => 'required',
            'deadline' => 'required|date',
            'file_soal' => 'nullable|mimes:pdf,doc,docx|max:2048'
        ]);

        $tugas = new Tugas();
        $tugas->kegiatan_id = $kegiatanId;
        $tugas->judul = $request->judul;
        $tugas->deskripsi = $request->deskripsi;
        $tugas->deadline = $request->deadline;

        if ($request->hasFile('file_soal')) {
            $tugas->file_soal = $request->file('file_soal')
                ->store('tugas', 'public');
        }

        $tugas->save();

        return back()->with('success','Tugas berhasil ditambahkan');
    }

    /* ======================
     * FORM EDIT
     * ====================== */
    public function edit(Tugas $tugas)
    {
        return view('narasumber.tugas.edit', compact('tugas'));
    }

    /* ======================
     * UPDATE TUGAS
     * ====================== */
    public function update(Request $request, Tugas $tugas)
    {
        $request->validate([
            'judul' => 'required',
            'deskripsi' => 'required',
            'deadline' => 'required|date',
            'file_soal' => 'nullable|mimes:pdf,doc,docx|max:2048'
        ]);

        $tugas->judul = $request->judul;
        $tugas->deskripsi = $request->deskripsi;
        $tugas->deadline = $request->deadline;

        if ($request->hasFile('file_soal')) {

            if ($tugas->file_soal && Storage::disk('public')->exists($tugas->file_soal)) {
                Storage::disk('public')->delete($tugas->file_soal);
            }

            $tugas->file_soal = $request->file('file_soal')
                ->store('tugas', 'public');
        }

        $tugas->save();

        return redirect('/narasumber/kegiatan/'.$tugas->kegiatan_id.'/tugas')
            ->with('success','Tugas berhasil diperbarui');
    }

    /* ======================
     * HAPUS TUGAS
     * ====================== */
    public function destroy(Tugas $tugas)
    {
        if ($tugas->file_soal && Storage::disk('public')->exists($tugas->file_soal)) {
            Storage::disk('public')->delete($tugas->file_soal);
        }

        $tugas->delete();

        return back()->with('success','Tugas berhasil dihapus');
    }
}
