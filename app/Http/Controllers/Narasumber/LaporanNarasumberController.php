<?php

namespace App\Http\Controllers\Narasumber;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Kegiatan;
use App\Models\LaporanKegiatan;
use Illuminate\Support\Facades\Storage;

class LaporanNarasumberController extends Controller
{
    public function index()
    {
        $kegiatans = Kegiatan::where('narasumber_id', auth()->id())->get();
    
        $laporans = LaporanKegiatan::with('kegiatan')
            ->where('dibuat_oleh', auth()->id())
            ->latest()
            ->get();
    
        return view('narasumber.laporan.index', compact('kegiatans', 'laporans'));
    }
    public function store(Request $request)
    {
        $request->validate([
            'kegiatan_id' => 'required|exists:kegiatans,id',
            'judul'       => 'required|string|max:255',
            'deskripsi'   => 'nullable|string',
            'file_pdf'    => 'required|mimes:pdf|max:5120', // max 5MB
        ]);

        // simpan file
        $filePath = $request->file('file_pdf')
                            ->store('laporan_pdf', 'public');

        LaporanKegiatan::create([
            'kegiatan_id' => $request->kegiatan_id,
            'judul'       => $request->judul,
            'deskripsi'   => $request->deskripsi,
            'file_pdf'    => $filePath,
            'dibuat_oleh' => Auth::id(),
        ]);

        return back()->with('success', 'Laporan PDF berhasil diupload');
    }
    public function edit(LaporanKegiatan $laporan)
{
    // keamanan: hanya pemilik laporan
    if ($laporan->dibuat_oleh !== auth()->id()) {
        abort(403);
    }

    $kegiatans = Kegiatan::where('narasumber_id', auth()->id())->get();

    return view('narasumber.laporan.edit', compact('laporan', 'kegiatans'));
}
public function update(Request $request, LaporanKegiatan $laporan)
{
    if ($laporan->dibuat_oleh !== auth()->id()) {
        abort(403);
    }

    $request->validate([
        'kegiatan_id' => 'required',
        'judul'       => 'required|string|max:255',
        'deskripsi'   => 'nullable|string',
        'file_pdf'    => 'nullable|mimes:pdf|max:5120',
    ]);

    if ($request->hasFile('file_pdf')) {
        Storage::disk('public')->delete($laporan->file_pdf);

        $laporan->file_pdf = $request->file('file_pdf')
                                     ->store('laporan_pdf', 'public');
    }

    $laporan->update([
        'kegiatan_id' => $request->kegiatan_id,
        'judul'       => $request->judul,
        'deskripsi'   => $request->deskripsi,
        'file_pdf'    => $laporan->file_pdf,
    ]);

    return redirect('/narasumber/laporan')
        ->with('success', 'Laporan berhasil diperbarui');
}
public function destroy(LaporanKegiatan $laporan)
{
    if ($laporan->dibuat_oleh !== auth()->id()) {
        abort(403);
    }

    Storage::disk('public')->delete($laporan->file_pdf);
    $laporan->delete();

    return back()->with('success', 'Laporan berhasil dihapus');
}

}
