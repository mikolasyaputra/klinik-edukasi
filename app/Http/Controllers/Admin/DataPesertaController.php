<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;

class DataPesertaController extends Controller
{
    public function index()
    {
        $pesertas = User::where('role','peserta')
            ->where('status','aktif')
            ->get();

        return view('admin.peserta.index', compact('pesertas'));
    }
}
