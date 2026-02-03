<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LatihanSoal extends Model
{
    use HasFactory;

    protected $table = 'latihan_soal'; // ⬅️ WAJIB

    protected $fillable = [
        'latihan_id',
        'pertanyaan',
        'opsi_a',
        'opsi_b',
        'opsi_c',
        'opsi_d',
        'jawaban_benar',
    ];
    public function materi()
{
    return $this->belongsTo(Materi::class);
}
public function latihan()
{
    return $this->belongsTo(Latihan::class);
}

}
