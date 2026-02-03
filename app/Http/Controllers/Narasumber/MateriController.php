<?php

namespace App\Http\Controllers\Narasumber;

use App\Http\Controllers\Controller;
use App\Models\Materi;
use App\Models\Kegiatan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MateriController extends Controller
{
    /* =======================
     * LIST MATERI
     * ======================= */
    public function index($kegiatanId)
    {
        $kegiatan = Kegiatan::findOrFail($kegiatanId);

        $materis = Materi::where('kegiatan_id', $kegiatanId)
            ->latest()
            ->get();

        return view('narasumber.materi.index', compact('kegiatan','materis'));
    }

    /* =======================
     * SIMPAN MATERI
     * ======================= */
    public function store(Request $request, $kegiatanId)
    {
        $request->validate([
            'judul'     => 'required',
            'deskripsi' => 'nullable',
            'file_pdf'  => 'nullable|mimes:pdf|max:2048',
            'video_url' => 'nullable|url'
        ]);

        $materi = new Materi();
        $materi->kegiatan_id = $kegiatanId;
        $materi->judul       = $request->judul;
        $materi->deskripsi   = $request->deskripsi;

        if ($request->hasFile('file_pdf')) {
            $materi->file_pdf = $request->file('file_pdf')
                ->store('materi', 'public');
        }

        $materi->video_url = $request->video_url;
        $materi->save();

        return back()->with('success', 'Materi berhasil ditambahkan');
    }

    /* =======================
     * FORM EDIT
     * ======================= */
    public function edit(Materi $materi)
    {
        $kegiatan = Kegiatan::findOrFail($materi->kegiatan_id);

        return view('narasumber.materi.edit', compact('materi','kegiatan'));
    }

    /* =======================
     * UPDATE MATERI
     * ======================= */
    public function update(Request $request, Materi $materi)
    {
        $request->validate([
            'judul'     => 'required',
            'deskripsi' => 'nullable',
            'file_pdf'  => 'nullable|mimes:pdf|max:2048',
            'video_url' => 'nullable|url'
        ]);

        $materi->judul     = $request->judul;
        $materi->deskripsi = $request->deskripsi;

        // Ganti file PDF jika upload baru
        if ($request->hasFile('file_pdf')) {

            if ($materi->file_pdf && Storage::disk('public')->exists($materi->file_pdf)) {
                Storage::disk('public')->delete($materi->file_pdf);
            }

            $materi->file_pdf = $request->file('file_pdf')
                ->store('materi', 'public');
        }

        $materi->video_url = $request->video_url;
        $materi->save();

        return redirect('/narasumber/kegiatan/'.$materi->kegiatan_id.'/materi')
            ->with('success', 'Materi berhasil diperbarui');
    }

    /* =======================
     * HAPUS MATERI
     * ======================= */
    public function destroy(Materi $materi)
    {
        if ($materi->file_pdf && Storage::disk('public')->exists($materi->file_pdf)) {
            Storage::disk('public')->delete($materi->file_pdf);
        }

        $materi->delete();

        return back()->with('success', 'Materi berhasil dihapus');
    }
}
