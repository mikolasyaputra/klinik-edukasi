<?php

namespace App\Http\Controllers\Narasumber;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

// ⬇️ TAMBAHKAN MODEL (sesuaikan jika nama beda)
use App\Models\Kegiatan;
use App\Models\Materi;
use App\Models\Evaluasi;

class DashboardNarasumberController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // ===============================
        // HITUNG DATA DASHBOARD
        // ===============================

        // Jumlah kegiatan yang diampu narasumber
        $jumlahKegiatan = Kegiatan::where('narasumber_id', $user->id)->count();

        // Jumlah materi dari kegiatan yang diampu
        $jumlahMateri = Materi::whereHas('kegiatan', function ($q) use ($user) {
            $q->where('narasumber_id', $user->id);
        })->count();

        // Jumlah evaluasi peserta dari kegiatan yang diampu
        $jumlahEvaluasi = Evaluasi::whereHas('kegiatan', function ($q) use ($user) {
            $q->where('narasumber_id', $user->id);
        })->count();

        return view('narasumber.dashboard', compact(
            'user',
            'jumlahKegiatan',
            'jumlahMateri',
            'jumlahEvaluasi'
        ));
    }

    // ===============================
    // GANTI PASSWORD
    // ===============================
    public function editPassword()
    {
        return view('narasumber.password');
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'password_lama' => 'required',
            'password_baru' => 'required|min:6|confirmed',
        ]);

        if (!Hash::check($request->password_lama, auth()->user()->password)) {
            return back()->with('error', 'Password lama tidak sesuai');
        }

        auth()->user()->update([
            'password' => Hash::make($request->password_baru),
        ]);

        return back()->with('success', 'Password berhasil diperbarui');
    }
}
