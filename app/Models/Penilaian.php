<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Penilaian extends Model
{
    protected $table = 'penilaian';

    protected $fillable = [
        'kegiatan_id',
        'user_id',
        'nilai',
        'catatan'
    ];
}
