<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kegiatan;
use App\Models\BiodataPeserta;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;

class BiodataPesertaAdminController extends Controller
{
    // 🔹 LIST BIODATA PESERTA PER KEGIATAN
    public function index($id)
    {
        $kegiatan = Kegiatan::findOrFail($id);

        $biodata = BiodataPeserta::with('user')
            ->where('kegiatan_id', $id)
            ->get();

        return view('admin.biodata.index', compact('kegiatan','biodata'));
    }

    // 🔹 PDF BIODATA PER PESERTA
    public function pdf($kegiatanId, $userId)
    {
        $kegiatan = Kegiatan::findOrFail($kegiatanId);
        $peserta  = User::findOrFail($userId);

        $biodata = BiodataPeserta::where('kegiatan_id', $kegiatanId)
            ->where('user_id', $userId)
            ->firstOrFail();

        $pdf = Pdf::loadView('admin.biodata.pdf', [
            'kegiatan' => $kegiatan,
            'peserta'  => $peserta,
            'biodata'  => $biodata,
        ])->setPaper('A4', 'portrait');

        return $pdf->download(
            'biodata-' . str_replace(' ', '-', strtolower($peserta->name)) . '.pdf'
        );
        
    }
    public function print($kegiatanId, $userId)
{
    $kegiatan = Kegiatan::findOrFail($kegiatanId);
    $peserta  = User::findOrFail($userId);

    $biodata = BiodataPeserta::where('kegiatan_id', $kegiatanId)
        ->where('user_id', $userId)
        ->firstOrFail();

    return view('admin.biodata.print', compact(
        'kegiatan',
        'peserta',
        'biodata'
    ));
}
}