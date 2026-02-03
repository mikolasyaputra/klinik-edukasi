<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;

class VerifikasiAkunController extends Controller
{
    public function index()
    {
        $users = User::where('status','menunggu')->get();
        return view('admin.verifikasi-akun.index', compact('users'));
    }

    public function terima($id)
    {
        User::where('id',$id)
            ->update(['status' => 'aktif']);

        return back()->with('success','Akun berhasil disetujui');
    }

    public function tolak($id)
    {
        User::where('id',$id)
            ->update(['status' => 'ditolak']);

        return back()->with('success','Akun berhasil ditolak');
    }
}
