<?php

namespace App\Http\Controllers\Peserta;

use App\Http\Controllers\Controller;
use App\Models\Kegiatan;
use App\Models\PendaftaranKegiatan;
use App\Models\Materi;
use App\Models\Tugas;
use App\Models\PengumpulanTugas;
use App\Models\JawabanTugas;
use App\Models\Sertifikat;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class PembelajaranController extends Controller
{
    /**
     * Cek apakah peserta sudah diterima
     */
    private function cekAkses($kegiatanId)
    {
        PendaftaranKegiatan::where('user_id', Auth::id())
            ->where('kegiatan_id', $kegiatanId)
            ->where('status', 'diterima')
            ->firstOrFail();
    }

    /**
     * Halaman utama pembelajaran
     */
    public function index($kegiatanId)
    {
        $this->cekAkses($kegiatanId);

        $kegiatan = Kegiatan::with('sesi')->findOrFail($kegiatanId);

        return view('peserta.pembelajaran.index', compact('kegiatan'));
    }

    /**
     * Belajar Mandiri (Materi)
     */
    public function belajarMandiri($kegiatanId)
    {
        $this->cekAkses($kegiatanId);
    
        $kegiatan = Kegiatan::with([
            'materi.latihan' => function ($q) {
                $q->where('status', 'publish');
            }
        ])->findOrFail($kegiatanId);
    
        return view(
            'peserta.pembelajaran.belajar-mandiri',
            compact('kegiatan')
        );
    }
    

    /**
     * Pendampingan
     */
    public function pendampingan($kegiatanId)
    {
        $this->cekAkses($kegiatanId);
    
        $kegiatan = Kegiatan::with('sesi')->findOrFail($kegiatanId);
        $sesi = $kegiatan->sesi; // ⬅️ AMBIL SESI
    
        return view(
            'peserta.pembelajaran.pendampingan',
            compact('kegiatan','sesi')
        );
    }
    

    /**
     * Tugas
     */
    public function tugas($kegiatanId)
{
    $this->cekAkses($kegiatanId);

    $kegiatan = Kegiatan::findOrFail($kegiatanId);

    $tugas = Tugas::with(['pengumpulan' => function ($q) {
        $q->where('user_id', auth()->id());
    }])
    ->where('kegiatan_id', $kegiatanId)
    ->get();

    return view(
        'peserta.pembelajaran.tugas',
        compact('kegiatan','tugas')
    );
}


    /**
     * Evaluasi
     */
    public function evaluasi($kegiatanId)
    {
        $this->cekAkses($kegiatanId);

        $kegiatan = Kegiatan::findOrFail($kegiatanId);

        return view('peserta.pembelajaran.evaluasi', compact('kegiatan'));
    }

    /**
     * Penilaian
     */
    public function penilaian($kegiatanId)
    {
        $userId = Auth::id();
    
        $kegiatan = Kegiatan::findOrFail($kegiatanId);
    
        // ambil semua jawaban tugas peserta pada kegiatan ini
        $jawaban = JawabanTugas::with('tugas')
            ->where('user_id', $userId)
            ->whereHas('tugas', function ($q) use ($kegiatanId) {
                $q->where('kegiatan_id', $kegiatanId);
            })
            ->get();
    
        return view('peserta.pembelajaran.penilaian', compact('kegiatan', 'jawaban'));
    }

    /**
     * Sertifikat
     */
    public function sertifikat($kegiatanId)
{
    $kegiatan = Kegiatan::findOrFail($kegiatanId);

    // cocokan berdasarkan NAMA peserta
    $sertifikat = Sertifikat::where('kegiatan_id', $kegiatanId)
        ->where('nama', Auth::user()->name)
        ->where('role', 'peserta')
        ->first();

    return view(
        'peserta.pembelajaran.sertifikat',
        compact('kegiatan', 'sertifikat')
    );
}
    
    public function uploadTugas(Request $request, $tugasId)
    {
        $request->validate([
            'file_jawaban' => 'required|file|mimes:pdf,doc,docx,zip|max:5120'
        ]);
    
        $tugas = Tugas::findOrFail($tugasId);
    
        $path = $request->file('file_jawaban')
            ->store('tugas/jawaban', 'public');
    
        $status = Carbon::now()->gt($tugas->deadline)
            ? 'terlambat'
            : 'terkirim';
    
        PengumpulanTugas::updateOrCreate(
            [
                'tugas_id' => $tugasId,
                'user_id'  => Auth::id(),
            ],
            [
                'file_jawaban' => $path,
                'waktu_kumpul' => now(),
                'status'       => $status,
            ]
        );
    
        return back()->with('success', 'Tugas berhasil diupload');
    }
}
