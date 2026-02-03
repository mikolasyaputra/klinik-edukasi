<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KegiatanSesi extends Model
{
    protected $table = 'kegiatan_sesi';

    protected $fillable = [
        'kegiatan_id',
        'nama_sesi',
        'zoom_link',
        'waktu_mulai',
        'waktu_selesai'
    ];
}
