<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class PengaturanController extends Controller
{
    public function index()
    {
        return view('admin.pengaturan.index');
    }

    public function editProfil()
    {
        return view('admin.pengaturan.edit-profil');
    }

    public function updateProfil(Request $request)
    {
        $request->validate([
            'name'  => 'required|string|max:255',
            'email' => 'required|email'
        ]);

        $user = Auth::user();
        $user->update($request->only('name','email'));

        return redirect()
            ->route('admin.pengaturan')
            ->with('success', 'Profil berhasil diperbarui');
    }

    public function editPassword()
    {
        return view('admin.pengaturan.ganti-password');
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'password_lama' => 'required',
            'password'      => 'required|min:6|confirmed'
        ]);

        if (!Hash::check($request->password_lama, Auth::user()->password)) {
            return back()->withErrors([
                'password_lama' => 'Password lama tidak sesuai'
            ]);
        }

        Auth::user()->update([
            'password' => Hash::make($request->password)
        ]);

        return redirect()
            ->route('admin.pengaturan')
            ->with('success', 'Password berhasil diperbarui');
    }
}
