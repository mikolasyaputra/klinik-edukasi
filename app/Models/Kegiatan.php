<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kegiatan extends Model
{
    protected $table = 'kegiatans'; // ⬅️ WAJIB
    protected $fillable = ['judul', 'jenis_kegiatan','lokasi', 'deskripsi','tanggal','kuota','narasumber_id','jenjang','status'];
    use HasFactory;
    // 🔑 RELASI KE USER (NARASUMBER)
    public function narasumber()
    {
        return $this->belongsTo(User::class, 'narasumber_id');
    }
    public function pendaftarans()
{
    return $this->hasMany(PendaftaranKegiatan::class, 'kegiatan_id');
}
public function sesi()
{
    return $this->hasMany(KegiatanSesi::class);
}
public function peserta()
{
    return $this->belongsToMany(
        User::class,
        'pendaftaran_kegiatan'
    )->withPivot('status')->wherePivot('status', 'diterima');
}
public function absensi()
{
    return $this->hasMany(\App\Models\Absensi::class);
}
public function sertifikats()
{
    return $this->hasMany(\App\Models\Sertifikat::class, 'kegiatan_id');
}
public function pesertas()
{
    return $this->hasMany(BiodataPeserta::class, 'kegiatan_id');
}
public function materi()
{
    return $this->hasMany(Materi::class);
}

}

