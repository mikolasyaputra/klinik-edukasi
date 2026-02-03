<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LaporanKegiatan;

class LaporanController extends Controller
{
    public function index()
    {
        $laporans = LaporanKegiatan::with(['kegiatan','narasumber'])
            ->when(request('kegiatan_id'), function ($q) {
                $q->where('kegiatan_id', request('kegiatan_id'));
            })
            ->when(request('tanggal'), function ($q) {
                $q->whereDate('created_at', request('tanggal'));
            })
            ->orderBy('created_at','desc')
            ->paginate(10);
    
        $kegiatans = \App\Models\Kegiatan::orderBy('judul')->get();
    
        return view(
            'admin.laporan.index',
            compact('laporans','kegiatans')
        );
    }    

    public function approve($id)
    {
        LaporanKegiatan::where('id',$id)
            ->update(['status'=>'diterima']);

        return back()->with('success','Laporan disetujui');
    }

    public function revisi($id)
    {
        LaporanKegiatan::where('id',$id)
            ->update(['status'=>'revisi']);

        return back()->with('success','Laporan perlu revisi');
    }
}
