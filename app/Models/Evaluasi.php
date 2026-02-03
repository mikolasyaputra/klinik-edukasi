<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Evaluasi extends Model
{
    use HasFactory;

    protected $table = 'evaluasi'; // sesuaikan jika nama tabel beda

    protected $fillable = [
        'kegiatan_id',
        'peserta_id',
        'nilai',
        'catatan',
    ];

    // 🔥 RELASI YANG KURANG
    public function kegiatan()
    {
        return $this->belongsTo(Kegiatan::class, 'kegiatan_id');
    }
}
