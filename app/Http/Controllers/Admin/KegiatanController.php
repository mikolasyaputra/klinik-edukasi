<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kegiatan;
use App\Models\User;
use Illuminate\Http\Request;

class KegiatanController extends Controller
{
    public function index()
    {
        $kegiatans = Kegiatan::with(['narasumber','pendaftarans'])
            ->when(request('jenjang'), fn($q) =>
                $q->where('jenjang', request('jenjang'))
            )
            ->when(request('jenis_kegiatan'), fn($q) =>
                $q->where('jenis_kegiatan', request('jenis_kegiatan'))
            )
            ->when(request('status'), fn($q) =>
                $q->where('status', request('status'))
            )
            ->latest()
            ->get();
    
        return view('admin.kegiatan.index', compact('kegiatans'));
    }    

    public function create()
    {
        $narasumbers = User::where('role','narasumber')
                           ->where('status','aktif')
                           ->get();

        return view('admin.kegiatan.create', compact('narasumbers'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul'          => 'required|string|max:255',
            'jenis_kegiatan' => 'required|in:daring,luring',
            'jenjang'       => 'required|in:SLB,SD,SMP,SMA,SMK',
            'deskripsi'      => 'nullable|string',
            'tanggal'        => 'required|date',
            'kuota'          => 'required|integer|min:1',
            'narasumber_id'  => 'nullable|exists:users,id',
            'status'         => 'required|in:draft,aktif,selesai',
        ]);

        Kegiatan::create($request->only([
            'judul','jenis_kegiatan','lokasi', 'jenjang', 'deskripsi','tanggal','kuota','narasumber_id','status'
        ]));

        return redirect('/admin/kegiatan')
               ->with('success','Kegiatan berhasil ditambahkan');
    }

    /* =========================
       DETAIL KEGIATAN
       ========================= */
    public function show($id)
    {
        // ⬇️ TAMBAH with('narasumber')
        $kegiatan = Kegiatan::with('narasumber')->findOrFail($id);

        return view('admin.kegiatan.show', compact('kegiatan'));
    }

    public function edit($id)
    {
        $kegiatan = Kegiatan::findOrFail($id);
        $narasumbers = User::where('role','narasumber')
                           ->where('status','aktif')
                           ->get();

        return view('admin.kegiatan.edit', compact('kegiatan','narasumbers'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'judul'          => 'required|string|max:255',
            'jenjang' => 'required|in:SLB,SD,SMP,SMA,SMK',
            'jenis_kegiatan' => 'required|in:daring,luring',
            'lokasi' => 'nullable|string|max:255',
            'deskripsi'      => 'nullable|string',
            'tanggal'        => 'required|date',
            'kuota'          => 'required|integer|min:1',
            'narasumber_id'  => 'nullable|exists:users,id',
            'status'         => 'required|in:draft,aktif,selesai',
        ]);

        $kegiatan = Kegiatan::findOrFail($id);
        $kegiatan->update($request->only([
            'judul', 'jenjang', 'jenis_kegiatan', 'lokasi', 'deskripsi','tanggal','kuota','narasumber_id','status'
        ]));

        return redirect('/admin/kegiatan')
               ->with('success','Kegiatan berhasil diperbarui');
    }

    public function destroy($id)
    {
        Kegiatan::destroy($id);

        return back()->with('success','Kegiatan berhasil dihapus');
    }
}
