<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PretestSoal extends Model
{
    protected $fillable = [
        'kegiatan_id',
        'pertanyaan',
        'opsi_a',
        'opsi_b',
        'opsi_c',
        'opsi_d',
        'jawaban_benar'
    ];
}
