<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Latihan extends Model
{
    protected $table = 'latihan';

    protected $fillable = [
        'materi_id','judul','deskripsi','status'
    ];
    public function materi()
{
    return $this->belongsTo(Materi::class);
}
public function soal()
{
    return $this->hasMany(LatihanSoal::class);
}

}
