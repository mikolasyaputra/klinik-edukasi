<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class RegisterController extends Controller
{
    public function show()
    {
        return view('auth.register');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'nik'      => 'required|string|max:20|unique:users,nik',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|confirmed|min:6',
        ]);

        User::create([
            'name'     => $request->name,
            'nik'      => $request->nik,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'role'     => 'peserta',     // 🔒 DIKUNCI
            'status'   => 'menunggu',    // 🔐 verifikasi admin
        ]);

        return redirect()->route('login')
            ->with('success',
                'Pendaftaran berhasil. Akun Anda menunggu verifikasi Admin BGTK Riau.'
            );
    }
}
