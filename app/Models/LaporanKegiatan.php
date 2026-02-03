<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LaporanKegiatan extends Model
{
    protected $table = 'laporan_kegiatan';

    protected $fillable = [
        'kegiatan_id',
        'judul',
        'deskripsi',
        'file_pdf',
        'dibuat_oleh',
    ];
    
    public function kegiatan()
{
    return $this->belongsTo(\App\Models\Kegiatan::class);
}

 // 🔗 RELASI KE NARASUMBER (USER)
 public function narasumber()
 {
     return $this->belongsTo(User::class, 'dibuat_oleh');
 }

}
