<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Kegiatan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\NarasumberExport;

class NarasumberController extends Controller
{
    /* =========================
       INDEX
    ========================== */
    public function index()
{
    $narasumbers = User::withCount('kegiatans')
        ->where('role', 'narasumber')
        ->when(request('status'), function ($q) {
            $q->where('status', request('status'));
        })
        ->get();

    return view('admin.narasumber.index', compact('narasumbers'));
}


    /* =========================
       CREATE
    ========================== */
    public function create()
    {
        return view('admin.narasumber.create');
    }

    /* =========================
       STORE
    ========================== */
    public function store(Request $request)
    {
        $request->validate([
            'name'  => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
        ]);

        $password = Str::random(8);

        User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($password),
            'role'     => 'narasumber',
            'status'   => 'aktif',
        ]);

        return redirect('/admin/narasumber')->with(
            'success',
            'Narasumber berhasil ditambahkan. Password awal: ' . $password
        );
    }

    /* =========================
       SHOW
    ========================== */
    public function show($id)
    {
        $narasumber = User::findOrFail($id);
        $kegiatans  = Kegiatan::where('narasumber_id', $id)->get();

        return view('admin.narasumber.show', compact('narasumber', 'kegiatans'));
    }

    /* =========================
       EDIT
    ========================== */
    public function edit($id)
    {
        $narasumber = User::findOrFail($id);
        return view('admin.narasumber.edit', compact('narasumber'));
    }

    /* =========================
       UPDATE
    ========================== */
    public function update(Request $request, $id)
    {
        $request->validate([
            'name'   => 'required|string|max:255',
            'email'  => 'required|email',
            'status' => 'required'
        ]);

        $narasumber = User::findOrFail($id);
        $narasumber->update([
            'name'   => $request->name,
            'email'  => $request->email,
            'status' => $request->status,
        ]);

        return redirect('/admin/narasumber')
            ->with('success', 'Data narasumber berhasil diperbarui');
    }

    /* =========================
       DELETE
    ========================== */
    public function destroy($id)
    {
        $narasumber = User::findOrFail($id);
        $narasumber->delete();

        return redirect('/admin/narasumber')
            ->with('success', 'Narasumber berhasil dihapus');
    }

    /* =========================
       TOGGLE STATUS (⬅️ INI BARU)
    ========================== */
    public function toggleStatus($id)
    {
        $narasumber = User::findOrFail($id);
        $narasumber->update([
            'status' => $narasumber->status === 'aktif'
                ? 'nonaktif'
                : 'aktif'
        ]);

        return back()->with('success', 'Status narasumber diperbarui');
    }

    /* =========================
       REKAP PDF
    ========================== */
    public function rekapPdf()
    {
        $narasumbers = User::where('role', 'narasumber')->get();

        $pdf = Pdf::loadView('admin.narasumber.rekap-pdf', [
            'narasumbers' => $narasumbers,
            'tanggal' => now()->format('d F Y')
        ])->setPaper('A4', 'portrait');

        return $pdf->download('rekap-narasumber.pdf');
    }

    /* =========================
       REKAP PRINT
    ========================== */
    public function rekapPrint()
    {
        $narasumbers = User::where('role', 'narasumber')->get();

        return view('admin.narasumber.rekap-print', [
            'narasumbers' => $narasumbers
        ]);
    }

    /* =========================
       REKAP EXCEL
    ========================== */
    public function rekapExcel()
    {
        return Excel::download(
            new NarasumberExport,
            'rekap-narasumber.xlsx'
        );
    }
}
