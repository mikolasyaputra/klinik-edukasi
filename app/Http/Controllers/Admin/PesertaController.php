<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kegiatan;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\PesertaKegiatanExport;
use Illuminate\Support\Str;
use App\Export\AbsensiPesertaExport;

class PesertaController extends Controller
{
    // =========================
    // LIST KEGIATAN + JUMLAH PESERTA
    // =========================
    public function index()
{
    $kegiatan = \App\Models\Kegiatan::when(request('q'), function ($q) {
            $q->where('judul', 'like', '%'.request('q').'%');
        })
        ->paginate(10);

    return view('admin.peserta.index', compact('kegiatan'));
}

    // =========================
    // DETAIL PESERTA PER KEGIATAN
    // =========================
    public function show($id)
    {
        $kegiatan = Kegiatan::with('peserta', 'absensi')->findOrFail($id);

        return view('admin.peserta.show', compact('kegiatan'));
    }

    // =========================
    // CETAK (HTML / PRINT)
    // =========================
    public function cetak($kegiatanId)
    {
        $kegiatan = Kegiatan::with('peserta')->findOrFail($kegiatanId);

        return view('admin.peserta.cetak', [
            'kegiatan' => $kegiatan,
            'pesertas' => $kegiatan->peserta
        ]);
    }

    // =========================
    // PDF PER KEGIATAN
    // =========================
    public function pdf($kegiatanId)
    {
        $kegiatan = Kegiatan::with('peserta')->findOrFail($kegiatanId);

        $pdf = Pdf::loadView('admin.peserta.pdf', [
            'kegiatan' => $kegiatan,
            'pesertas' => $kegiatan->peserta
        ])->setPaper('A4', 'portrait');

        return $pdf->download(
            'peserta-' . Str::slug($kegiatan->judul) . '.pdf'
        );
    }

    // =========================
    // EXCEL PER KEGIATAN
    // =========================
    public function excel($kegiatanId)
    {
        return Excel::download(
            new PesertaKegiatanExport($kegiatanId),
            'peserta-kegiatan.xlsx'
        );
        
    }
    public function absensiPdf($kegiatanId)
{
    $kegiatan = Kegiatan::with(['peserta','absensi'])->findOrFail($kegiatanId);

    $pdf = Pdf::loadView('admin.peserta.absensi-pdf', [
        'kegiatan' => $kegiatan
    ])->setPaper('A4', 'portrait');

    return $pdf->download('absensi-'.$kegiatan->judul.'.pdf');
}
public function absensiExcel($kegiatanId)
{
    return Excel::download(
        new AbsensiPesertaExport($kegiatanId),
        'absensi-peserta.xlsx'
    );
}
public function absensiPrint($kegiatanId)
{
    $kegiatan = Kegiatan::with(['peserta','absensi'])->findOrFail($kegiatanId);

    return view('admin.peserta.absensi-print', compact('kegiatan'));
}

}
