<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tugas extends Model
{
    protected $table = 'tugas';

    protected $fillable = [
        'kegiatan_id',
        'judul',
        'deskripsi',
        'deadline',
        'file_soal'
    ];
    public function pengumpulan()
{
    return $this->hasMany(
        \App\Models\PengumpulanTugas::class,
        'tugas_id'
    );
}
}
