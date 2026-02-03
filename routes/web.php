<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\PublicKegiatanController;
use App\Http\Controllers\PengaturanController;

// ADMIN
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\KegiatanController;
use App\Http\Controllers\Admin\NarasumberController;
use App\Http\Controllers\Admin\VerifikasiAkunController;
use App\Http\Controllers\Admin\PendaftaranKegiatanController;
use App\Http\Controllers\Admin\SertifikatController;
use App\Http\Controllers\Admin\LaporanController;
use App\Http\Controllers\Admin\PesertaController;
use App\Http\Controllers\Admin\KegiatanSesiController;
use App\Http\Controllers\Admin\PenilaianController;
use App\Http\Controllers\PdfController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\Admin\BiodataPesertaAdminController;

// NARASUMBER
use App\Http\Controllers\Narasumber\DashboardNarasumberController;
use App\Http\Controllers\Narasumber\KegiatanNarasumberController;
use App\Http\Controllers\Narasumber\MateriController;
use App\Http\Controllers\Narasumber\EvaluasiNarasumberController;
use App\Http\Controllers\Narasumber\SertifikatNarasumberController;
use App\Http\Controllers\Narasumber\LaporanNarasumberController;
use App\Http\Controllers\Narasumber\BelajarMandiriController;
use App\Http\Controllers\Narasumber\TugasController;
use App\Http\Controllers\Narasumber\EvaluasiController;
use App\Http\Controllers\Narasumber\PengumpulanController;
use App\Http\Controllers\Narasumber\NilaiTugasController;
use App\Http\Controllers\Narasumber\LatihanController;
use App\Http\Controllers\Narasumber\SoalLatihanController;
use App\Http\Controllers\Narasumber\PretestController;
use App\Http\Controllers\Narasumber\JawabanController;



// PESERTA
use App\Http\Controllers\Peserta\DashboardPesertaController;
use App\Http\Controllers\Peserta\KegiatanPesertaController;
use App\Http\Controllers\Peserta\KegiatanSesiPesertaController;
use App\Http\Controllers\Peserta\PembelajaranController;
use App\Http\Controllers\Peserta\BiodataPesertaController;
use App\Http\Controllers\Peserta\TugasPesertaController;
use App\Http\Controllers\Peserta\LatihanPesertaController;

/*
|--------------------------------------------------------------------------
| AUTH
|--------------------------------------------------------------------------
*/
Route::get('/', [PublicKegiatanController::class, 'index'])
    ->name('public.kegiatan');
    Route::get('/pengaturan', [PengaturanController::class, 'index'])
    ->name('pengaturan');

Route::post('/pengaturan/password', [PengaturanController::class, 'updatePassword'])
    ->name('pengaturan.password');

Route::get('/login', fn () => view('auth.login'))->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// REGISTER PESERTA
Route::get('/daftar', [RegisterController::class, 'show'])->name('register');
Route::post('/daftar', [RegisterController::class, 'store']);
Route::get('/login', function () {
    return view('auth.login');
})->name('login');

Route::post('/login', [AuthController::class, 'login']);

Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);

Route::post('/logout', [AuthController::class, 'logout']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::post('/pengaturan/password', [PengaturanController::class, 'updatePassword'])
    ->name('pengaturan.password');

/*
|--------------------------------------------------------------------------
| ADMIN AREA
|--------------------------------------------------------------------------
*/
Route::middleware(['auth','role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

// API ambil peserta berdasarkan kegiatan (UNTUK DROPDOWN SERTIFIKAT)
Route::get('/api/kegiatan/{id}/peserta', function ($id) {
    return response()->json(
        \App\Models\BiodataPeserta::where('kegiatan_id', $id)
            ->select('id', 'nama')
            ->get()
    );
    
});

    // DASHBOARD
    Route::get('/dashboard', [DashboardController::class, 'index']);
// TUGAS
Route::get('/kegiatan/{id}/tugas', [TugasController::class, 'index']);
        Route::post('/kegiatan/{id}/tugas', [TugasController::class, 'store']);
// EVALUASI
Route::get('/kegiatan/{id}/evaluasi', [EvaluasiController::class, 'index']);
        Route::post('/kegiatan/{id}/evaluasi', [EvaluasiController::class, 'store']);
// PENILAIAN
Route::get('/kegiatan/{id}/penilaian', [PenilaianController::class, 'index']);
        Route::post('/kegiatan/{id}/penilaian', [PenilaianController::class, 'store']);
        // REKAP DATA DATA NARASUMBER
        Route::get('/narasumber/rekap/pdf', [NarasumberController::class, 'rekapPdf'])
        ->name('narasumber.rekap.pdf');

    Route::get('/narasumber/rekap/excel', [NarasumberController::class, 'rekapExcel'])
        ->name('narasumber.rekap.excel');

    Route::get('/narasumber/rekap/print', [NarasumberController::class, 'rekapPrint'])
        ->name('narasumber.rekap.print');

        // REKAP DATA PESERTA
        Route::get('/peserta/{kegiatan}/cetak',
    [App\Http\Controllers\Admin\PesertaController::class, 'cetak']
)->name('peserta.cetak');

Route::get('/peserta/{kegiatan}/pdf',
    [App\Http\Controllers\Admin\PesertaController::class, 'pdf']
)->name('peserta.pdf');

Route::get('/peserta/{kegiatan}/excel',
    [App\Http\Controllers\Admin\PesertaController::class, 'excel']
)->name('peserta.excel');

// REKAP ABSENSI PESERTA
Route::get('/absensi/{kegiatan}',
    [App\Http\Controllers\Admin\AbsensiController::class, 'index']
)->name('admin.absensi.index');

Route::post('/absensi/store',
    [App\Http\Controllers\Admin\AbsensiController::class, 'store']
)->name('absensi.store');
Route::prefix('admin')->middleware(['auth','role:admin'])->group(function () {

    Route::get('/peserta/{kegiatan}/absensi/pdf',
        [App\Http\Controllers\Admin\PesertaController::class, 'absensiPdf']
    )->name('peserta.absensi.pdf');

    Route::get('/peserta/{kegiatan}/absensi/excel',
        [App\Http\Controllers\Admin\PesertaController::class, 'absensiExcel']
    )->name('peserta.absensi.excel');

    Route::get('/peserta/{kegiatan}/absensi/print',
        [App\Http\Controllers\Admin\PesertaController::class, 'absensiPrint']
    )->name('peserta.absensi.print');

    Route::get(
        '/admin/kegiatan/{id}/biodata',
        [BiodataPesertaAdminController::class, 'index']
    )->name('biodata.index');
    Route::get(
        '/kegiatan/{kegiatan}/biodata/{user}/pdf',
        [App\Http\Controllers\Admin\BiodataPesertaAdminController::class, 'pdf']
    )->name('biodata.pdf');
    
    Route::get(
        '/kegiatan/{kegiatan}/biodata/{user}/print',
        [BiodataPesertaAdminController::class, 'print']
    )->name('biodata.print');
    Route::get('/kegiatan/{kegiatan}/biodata',
    [BiodataPesertaAdminController::class, 'index']
)->name('admin.biodata.index');

Route::put(
    '/admin/sertifikat/{id}',
    [App\Http\Controllers\Admin\SertifikatController::class, 'update']
)->name('sertifikat.update');

});
    /*
    |------------------
    | KEGIATAN
    |------------------
    */
    Route::get('/kegiatan', [KegiatanController::class, 'index']);
    Route::get('/kegiatan/create', [KegiatanController::class, 'create']);
    Route::post('/kegiatan', [KegiatanController::class, 'store']);
    Route::get('/kegiatan/{id}/edit', [KegiatanController::class, 'edit']);
    Route::put('/kegiatan/{id}', [KegiatanController::class, 'update']);
    Route::post('/kegiatan/{id}/update', [KegiatanController::class, 'update']);
    Route::post('/kegiatan/{id}/delete', [KegiatanController::class, 'destroy']);
    Route::get('/kegiatan/{id}', [KegiatanController::class, 'show']);
    // | PESERTA (REKAP PER KEGIATAN)
    // */
    Route::get('/peserta', [PesertaController::class, 'index'])
        ->name('peserta.index');

    Route::get('/peserta/{id}', [PesertaController::class, 'show'])
        ->name('peserta.show');

    Route::get('/kegiatan/{id}/peserta', [PendaftaranKegiatanController::class, 'index']);
    Route::post('/pendaftaran/{id}/terima', [PendaftaranKegiatanController::class, 'terima']);
    Route::post('/pendaftaran/{id}/tolak', [PendaftaranKegiatanController::class, 'tolak']);
// KEGIATAN PER SESI
Route::get('/kegiatan/{id}/sesi', [KegiatanSesiController::class, 'index']);
Route::post('/kegiatan/{id}/sesi', [KegiatanSesiController::class, 'store']);
Route::delete('/kegiatan/sesi/{id}', [KegiatanSesiController::class, 'destroy']);
Route::delete('/kegiatan/{id}', [KegiatanController::class, 'destroy']);
// ===============================
// BIODATA PESERTA (ADMIN)
// ===============================
Route::get(
    '/kegiatan/{kegiatan}/biodata',
    [BiodataPesertaAdminController::class, 'index']
)->name('biodata.index');

Route::get(
    '/kegiatan/{kegiatan}/biodata/{user}',
    [BiodataPesertaAdminController::class, 'show']
)->name('biodata.show');

Route::get(
    '/kegiatan/{kegiatan}/biodata/{user}/pdf',
    [BiodataPesertaAdminController::class, 'pdf']
)->name('biodata.pdf');

Route::get(
    '/kegiatan/{kegiatan}/biodata/{user}/print',
    [BiodataPesertaAdminController::class, 'print']
)->name('biodata.print');

/*
|------------------
| FITUR KEGIATAN (ADMIN)
|------------------
*/
// Route::get('/kegiatan/{id}/tugas', function ($id) {
//     return view('admin.kegiatan.tugas', compact('id'));
// });

// Route::get('/kegiatan/{id}/evaluasi', function ($id) {
//     return view('admin.kegiatan.evaluasi', compact('id'));
// });

// Route::get('/kegiatan/{id}/penilaian', function ($id) {
//     return view('admin.kegiatan.penilaian', compact('id'));
// });

// Route::get('/kegiatan/{id}/sertifikat', function ($id) {
//     return view('admin.kegiatan.sertifikat', compact('id'));
// });

    /*
    |------------------
    | NARASUMBER (CRUD LENGKAP)
    |------------------
    */
    Route::get('/narasumber', [NarasumberController::class, 'index']);
    Route::get('/narasumber/create', [NarasumberController::class, 'create']);
    Route::post('/narasumber', [NarasumberController::class, 'store']);
    Route::get('/narasumber/{id}', [NarasumberController::class, 'show']);
    Route::get('/narasumber/{id}/edit', [NarasumberController::class, 'edit']);
    Route::put('/narasumber/{id}', [NarasumberController::class, 'update']);
    Route::delete('/narasumber/{id}', [NarasumberController::class, 'destroy']);

    /*
    |------------------
    | VERIFIKASI AKUN
    |------------------
    */
    Route::get('/verifikasi-akun', [VerifikasiAkunController::class, 'index']);
    Route::post('/verifikasi-akun/{id}/terima', [VerifikasiAkunController::class, 'terima']);
    Route::post('/verifikasi-akun/{id}/tolak', [VerifikasiAkunController::class, 'tolak']);

    /*
    |------------------
    | PESERTA
    |------------------
    */
    /*
    |------------------
    | SERTIFIKAT
    |------------------
    */
    /*
|------------------
| SERTIFIKAT (ADMIN) - FINAL
|------------------
*/
Route::get('/sertifikat', [SertifikatController::class, 'index'])
->name('sertifikat.index');

Route::post('/sertifikat', [SertifikatController::class, 'store'])
->name('sertifikat.store');

Route::delete('/sertifikat/{id}', [SertifikatController::class, 'destroy'])
->name('sertifikat.destroy');

    /*
    |------------------
    | LAPORAN
    |------------------
    */
    Route::get('/laporan', [LaporanController::class, 'index']);
    Route::post('/laporan/{id}/approve', [LaporanController::class, 'approve']);
    Route::post('/laporan/{id}/revisi', [LaporanController::class, 'revisi']);
    Route::get('/cetak-pdf', [PdfController::class, 'cetak']);
    
});
/*
|------------------
| TUGAS KEGIATAN (ADMIN) - PRIORITAS
|------------------
*/
Route::get('/kegiatan/{id}/tugas', [TugasController::class, 'index']);
Route::post('/kegiatan/{id}/tugas', [TugasController::class, 'store']);

// EVALUASI KEGIATAN (ADMIN)- PRIORITAS
Route::get('/kegiatan/{id}/evaluasi', [EvaluasiController::class, 'index']);
Route::post('/kegiatan/{id}/evaluasi', [EvaluasiController::class, 'store']);

// PENILAIAN KEGIATAN (ADMIN -PRIORITAS
Route::get('/kegiatan/{id}/penilaian', [PenilaianController::class, 'index']);
Route::post('/kegiatan/{id}/penilaian', [PenilaianController::class, 'store']);


// FITUR PEMBELAJARAN// 
Route::middleware(['auth','role:admin'])->group(function () {

    Route::get(
        '/admin/kegiatan/{kegiatanId}/materi',
        [MateriController::class, 'index']
    )->name('materi.index');

    Route::post(
        '/admin/kegiatan/{kegiatanId}/materi',
        [MateriController::class, 'store']
    )->name('materi.store');

    Route::prefix('admin')->middleware('auth')->group(function () {
        Route::get('/pengaturan', [App\Http\Controllers\Admin\PengaturanController::class, 'index'])
            ->name('admin.pengaturan');
    
        Route::get('/pengaturan/profil', [App\Http\Controllers\Admin\PengaturanController::class, 'editProfil'])
            ->name('admin.pengaturan.profil');
    
        Route::post('/pengaturan/profil', [App\Http\Controllers\Admin\PengaturanController::class, 'updateProfil'])
            ->name('admin.pengaturan.profil.update');
    
        Route::get('/pengaturan/password', [App\Http\Controllers\Admin\PengaturanController::class, 'editPassword'])
            ->name('admin.pengaturan.password');
    
        Route::post('/pengaturan/password', [App\Http\Controllers\Admin\PengaturanController::class, 'updatePassword'])
            ->name('admin.pengaturan.password.update');
    });    
    Route::delete('/admin/pendaftaran/{id}', 
    [PendaftaranKegiatanController::class, 'destroy']
)->name('pendaftaran.destroy');

});





/*
|--------------------------------------------------------------------------
| PESERTA AREA
|--------------------------------------------------------------------------
*/
Route::middleware(['auth','role:peserta'])->prefix('peserta')->group(function () {

    Route::get('/dashboard', 
        [DashboardPesertaController::class, 'index']
    )->name('peserta.dashboard');

    Route::get('/kegiatan', 
        [KegiatanPesertaController::class, 'index']
    )->name('peserta.kegiatan');

    Route::post('/kegiatan/{id}/daftar', 
        [KegiatanPesertaController::class, 'daftar']
    )->name('peserta.kegiatan.daftar');
    // daftar tugas peserta (tugas.blade.php)
Route::get(
    '/kegiatan/{kegiatan}/tugas',
    [TugasPesertaController::class, 'index']
)->name('peserta.tugas');
// mulai latihan per materi

// form upload jawaban
Route::get(
    '/tugas/{tugas}/upload',
    [TugasPesertaController::class, 'create']
)->name('peserta.tugas.upload');

// simpan upload jawaban
Route::post(
    '/tugas/{tugas}/upload',
    [TugasPesertaController::class, 'store']
)->name('peserta.tugas.store');

    // ================== PEMBELAJARAN ==================

    Route::get('/pembelajaran/{kegiatanId}', 
        [PembelajaranController::class, 'index']
    )->name('peserta.pembelajaran');

    Route::get('/pembelajaran/{kegiatanId}/belajar-mandiri', 
        [PembelajaranController::class, 'belajarMandiri']
    )->name('peserta.belajar.mandiri');

    Route::get('/pembelajaran/{kegiatanId}/pendampingan', 
        [PembelajaranController::class, 'pendampingan']
    )->name('peserta.pendampingan');

    Route::get('/pembelajaran/{kegiatanId}/tugas', 
        [PembelajaranController::class, 'tugas']
    )->name('peserta.tugas');

    Route::get('/pembelajaran/{kegiatanId}/evaluasi', 
        [PembelajaranController::class, 'evaluasi']
    )->name('peserta.evaluasi');

    Route::get('/pembelajaran/{kegiatanId}/penilaian', 
        [PembelajaranController::class, 'penilaian']
    )->name('peserta.penilaian');

    Route::get('/pembelajaran/{kegiatanId}/sertifikat', 
        [PembelajaranController::class, 'sertifikat']
    )->name('peserta.sertifikat');
//    PESERTA KEGIATAN
Route::get(
    '/peserta/kegiatan/{id}/biodata',
    [BiodataPesertaController::class, 'form']
)->name('peserta.biodata');

Route::post(
    '/peserta/kegiatan/{id}/biodata',
    [BiodataPesertaController::class, 'store']
)->name('peserta.biodata.store');
Route::get('/pembelajaran/{kegiatan}', 
[PesertaPembelajaranController::class, 'index']
)->name('pembelajaran');

Route::get('/pembelajaran/{kegiatan}/belajar-mandiri',
[PesertaPembelajaranController::class, 'belajarMandiri']
)->name('belajar.Mandiri');

Route::get('/latihan/{materi}',
[App\Http\Controllers\Peserta\LatihanController::class, 'show']
)->name('peserta.latihan');
Route::get(
    '/latihan/{materi}',
    [LatihanPesertaController::class, 'mulai']
)->name('latihan.mulai');
Route::get(
    '/evaluasi/{kegiatan}/pretest',
    [PretestController::class, 'mulai']
)->name('pretest.mulai');
Route::get(
    '/evaluasi/{kegiatan}/posttest',
    [PosttestController::class, 'mulai']
)->name('posttest.mulai');

Route::post(
    '/evaluasi/{kegiatan}/pretest',
    [PretestController::class, 'submit']
)->name('pretest.submit');
Route::get(
    '/sertifikat',
    [App\Http\Controllers\Peserta\SertifikatPesertaController::class, 'index']
)->name('peserta.sertifikat');

});








// NARASUMBER DASHBOARD
Route::middleware(['auth','role:narasumber'])
    ->prefix('narasumber')
    ->group(function () {

        Route::get('/dashboard', 
            [\App\Http\Controllers\Narasumber\DashboardNarasumberController::class, 'index']
        )->name('narasumber.dashboard');

    });
Route::middleware(['auth','role:narasumber'])
    ->prefix('narasumber')
    ->name('narasumber.')
    ->group(function () {

        Route::get('/password', [DashboardNarasumberController::class, 'editPassword']);
        Route::post('/password', [DashboardNarasumberController::class, 'updatePassword']);

        // Dashboard Narasumber
        Route::get('/dashboard', [DashboardNarasumberController::class, 'index'])
        ->name('narasumber.dashboard');
        Route::get('/materi/{materi}/latihan',
        
        [App\Http\Controllers\Narasumber\LatihanController::class, 'index']
    )->name('narasumber.latihan.index');

    Route::get('/materi/{materi}/latihan',
        [App\Http\Controllers\Narasumber\LatihanController::class, 'index']
    )->name('latihan.index');

    Route::get('/materi/{materi}/latihan/create',
        [App\Http\Controllers\Narasumber\LatihanController::class, 'create']
    )->name('latihan.create');
    Route::get('/materi/{materi}/latihan',
    [App\Http\Controllers\Narasumber\LatihanController::class, 'index']
)->name('latihan.index');



  // ===============================
    // LAPORAN NARASUMBER (FINAL)
    // ===============================
    Route::get('/laporan', 
        [LaporanNarasumberController::class, 'index']
    )->name('laporan.index');

    Route::post('/laporan', 
        [LaporanNarasumberController::class, 'store']
    )->name('laporan.store');

    Route::get('/laporan/{laporan}/edit', 
        [LaporanNarasumberController::class, 'edit']
    )->name('laporan.edit');

    Route::put('/laporan/{laporan}', 
        [LaporanNarasumberController::class, 'update']
    )->name('laporan.update');

    Route::delete('/laporan/{laporan}', 
        [LaporanNarasumberController::class, 'destroy']
    )->name('laporan.destroy');



// FORM TAMBAH LATIHAN
Route::get('/materi/{materi}/latihan/create',
    [App\Http\Controllers\Narasumber\LatihanController::class, 'create']
)->name('latihan.create');
Route::delete(
    '/materi/{materi}/latihan/{latihan}',
    [LatihanController::class, 'destroy']
)->name('latihan.destroy');

// SIMPAN LATIHAN  ✅ INI YANG KURANG
Route::post('/materi/{materi}/latihan',
    [App\Http\Controllers\Narasumber\LatihanController::class, 'store']
)->name('latihan.store');
Route::get('/latihan/{latihan}/soal',
    [App\Http\Controllers\Narasumber\SoalLatihanController::class, 'index']
)->name('soal.index');

Route::post('/latihan/{latihan}/soal',
    [App\Http\Controllers\Narasumber\SoalLatihanController::class, 'store']
)->name('soal.store');
Route::get(
    '/kegiatan/{kegiatan}/pendampingan',
    [App\Http\Controllers\Narasumber\PendampinganController::class, 'index']
)->name('narasumber.pendampingan');

    Route::get('/kegiatan', [KegiatanNarasumberController::class, 'index'])
        ->name('narasumber.kegiatan');
        Route::get('/kegiatan', [KegiatanNarasumberController::class, 'index']);
    
    Route::get('/kegiatan/{id}', [KegiatanNarasumberController::class, 'show']);
    Route::get('/materi', [MateriNarasumberController::class, 'index']);
    Route::get('/evaluasi', [EvaluasiNarasumberController::class, 'index']);
    Route::get('/sertifikat', [SertifikatNarasumberController::class, 'index']);
    // LAPORAN KEGIATAN
    Route::get('/laporan', [LaporanNarasumberController::class, 'index']);
    Route::post('/laporan', [LaporanNarasumberController::class, 'store']);
    Route::get(
        '/kegiatan/{id}/belajar-mandiri',
        [BelajarMandiriController::class, 'index']);
        Route::get('/kegiatan/{id}/materi', [MateriController::class, 'index']);
        Route::post( '/kegiatan/{kegiatanId}/materi', [MateriController::class, 'store']);
        // ✏️ EDIT
    Route::get('/materi/{materi}/edit', [MateriController::class, 'edit']);
    Route::put('/materi/{materi}', [MateriController::class, 'update']);

    // 🗑️ HAPUS
    Route::delete('/materi/{materi}', [MateriController::class, 'destroy']);
    
    // TUGAS
    // LIST & TAMBAH TUGAS
    Route::get('/kegiatan/{kegiatanId}/tugas', [TugasController::class, 'index']);
    Route::post('/kegiatan/{kegiatanId}/tugas', [TugasController::class, 'store']);

    // EDIT & UPDATE
    Route::get('/tugas/{tugas}/edit', [TugasController::class, 'edit']);
    Route::put('/tugas/{tugas}', [TugasController::class, 'update']);

    // HAPUS
    Route::delete('/tugas/{tugas}', [TugasController::class, 'destroy']);

    //  EVALUASI
    Route::get(
        '/kegiatan/{kegiatanId}/evaluasi',
        [EvaluasiController::class, 'index']
    );
    Route::get(
        '/kegiatan/{kegiatanId}/pengumpulan',
        [PengumpulanController::class, 'index']
    );
    Route::post(
        '/peserta/tugas/{tugasId}/upload',
        [PembelajaranController::class, 'uploadTugas']
    )->middleware('auth');

    Route::get('/narasumber/kegiatan/{id}/pretest', function () {
        return view('placeholder');
    });
    
    Route::get('/narasumber/kegiatan/{id}/posttest', function () {
        return view('placeholder');
    });
    
    Route::get('/narasumber/kegiatan/{id}/rekap', function () {
        return view('placeholder');
    });
    Route::get('/kegiatan/{id}/tugas', [TugasController::class, 'index']);
    Route::post('/tugas/{id}/nilai', [TugasController::class, 'nilai']);
    // ===============================
// NILAI TUGAS - NARASUMBER (FINAL)
// ===============================

// tampil halaman nilai
Route::get(
    '/tugas/{tugas}/nilai',
    [\App\Http\Controllers\Narasumber\NilaiTugasController::class, 'index']
)->name('narasumber.tugas.nilai');

// simpan nilai
Route::post(
    '/tugas/{tugas}/nilai',
    [\App\Http\Controllers\Narasumber\NilaiTugasController::class, 'simpan']
)->name('narasumber.tugas.nilai.store');
// ===============================
// NILAI JAWABAN - NARASUMBER (FINAL)
// ===============================
Route::get(
    '/jawaban/{jawaban}/nilai',
    [JawabanController::class, 'nilai']
)->name('jawaban.nilai');

Route::post(
    '/jawaban/{jawaban}/nilai',
    [JawabanController::class, 'simpanNilai']
)->name('jawaban.nilai.store');


    // ================= EVALUASI =================
    Route::get(
        '/narasumber/kegiatan/{kegiatan}/pretest',
        [PretestController::class, 'index']
    )->name('narasumber.pretest');
    });
// HALAMAN MENU
Route::get(
    '/kegiatan/{kegiatan}/evaluasi',
    [App\Http\Controllers\Narasumber\EvaluasiController::class, 'index']
);

// PRETEST
Route::get(
    '/kegiatan/{kegiatan}/pretest',
    [App\Http\Controllers\Narasumber\PretestController::class, 'index']
);

Route::post(
    '/kegiatan/{kegiatan}/pretest/toggle',
    [App\Http\Controllers\Narasumber\PretestController::class, 'toggle']
);

// POSTTEST
Route::get(
    '/kegiatan/{kegiatan}/posttest',
    [App\Http\Controllers\Narasumber\PosttestController::class, 'index']
);

Route::post(
    '/kegiatan/{kegiatan}/posttest/toggle',
    [App\Http\Controllers\Narasumber\PosttestController::class, 'toggle']
);

     // halaman penilaian
      // ===============================
    // NILAI TUGAS (WAJIB DI ATAS)
    // ===============================
    Route::get(
        '/tugas/{tugas}/nilai',
        [NilaiTugasController::class, 'index']
    );

    Route::post(
        '/tugas/{tugas}/nilai',
        [NilaiTugasController::class, 'simpan']
    );

    // ===============================
    // KEGIATAN - TUGAS
    // ===============================
    Route::get(
        '/kegiatan/{kegiatan}/tugas',
        [TugasController::class, 'index']
    );

    Route::post(
        '/kegiatan/{kegiatan}/tugas',
        [TugasController::class, 'store']
    );
    Route::get('/narasumber/jawaban/{id}/nilai', 
    [JawabanController::class, 'nilai']
)->name('narasumber.jawaban.nilai');

Route::post(
    '/admin/narasumber/{id}/toggle-status',
    [\App\Http\Controllers\Admin\NarasumberController::class, 'toggleStatus']
);
Route::get('/admin/laporan', 
    [\App\Http\Controllers\Admin\LaporanController::class,'index']
)->name('admin.laporan.index');

Route::get(
    '/kegiatan/{kegiatan}/pretest',
    [PretestController::class, 'index']
)->name('narasumber.pretest');

Route::post(
    '/kegiatan/{kegiatan}/pretest',
    [PretestController::class, 'store']
)->name('narasumber.pretest.store');

Route::delete(
    '/pretest-soal/{soal}',
    [PretestController::class, 'destroy']
)->name('narasumber.pretest.destroy');


        Route::get('/kegiatan/{kegiatan}/pretest', function ($kegiatan) {
            return app(\App\Http\Controllers\Narasumber\PretestController::class)->index($kegiatan);
        });

        Route::post('/kegiatan/{kegiatan}/pretest/toggle', function ($kegiatan) {
            return app(\App\Http\Controllers\Narasumber\PretestController::class)->toggle($kegiatan);
            Route::get('/narasumber/kegiatan/{id}/pretest', function ($id) {
                return "Pretest kegiatan ID: " . $id;
            });
            Route::get('/kegiatan/{kegiatan}/pretest', 
        [PretestController::class, 'index']
    );

    Route::post('/kegiatan/{kegiatan}/pretest/toggle', 
        [PretestController::class, 'toggle']
    );

    Route::get('/kegiatan/{kegiatan}/posttest', 
        [PosttestController::class, 'index']
    );

    Route::post('/kegiatan/{kegiatan}/posttest/toggle', 
        [PosttestController::class, 'toggle']
        
    );
    
        });
