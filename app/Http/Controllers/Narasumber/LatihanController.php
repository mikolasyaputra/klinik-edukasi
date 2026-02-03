<?php

namespace App\Http\Controllers\Narasumber;

use App\Http\Controllers\Controller;
use App\Models\Latihan;
use App\Models\Materi;
use Illuminate\Http\Request;

class LatihanController extends Controller
{
    // LIST LATIHAN PER MATERI
    public function index(Materi $materi)
    {
        $latihan = Latihan::where('materi_id', $materi->id)->get();

        return view('narasumber.latihan.index', compact('materi', 'latihan'));
    }

    // FORM TAMBAH LATIHAN
    public function create(Materi $materi)
    {
        return view('narasumber.latihan.create', compact('materi'));
    }

    // SIMPAN LATIHAN
    public function store(Request $request, Materi $materi)
    {
        $request->validate([
            'judul' => 'required',
            'deskripsi' => 'nullable',
        ]);

        Latihan::create([
            'materi_id' => $materi->id,
            'judul'     => $request->judul,
            'deskripsi' => $request->deskripsi,
            'status'    => 'draft',
        ]);

        return redirect()
            ->route('narasumber.latihan.index', $materi->id)
            ->with('success', 'Latihan berhasil ditambahkan');
    }
    public function destroy(Materi $materi, Latihan $latihan)
{
    // optional: validasi kepemilikan materi
    if ($latihan->materi_id !== $materi->id) {
        abort(403);
    }

    $latihan->delete();

    return redirect()
        ->route('narasumber.latihan.index', $materi->id)
        ->with('success', 'Latihan berhasil dihapus');
}

}
