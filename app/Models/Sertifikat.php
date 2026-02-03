<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sertifikat extends Model
{
    protected $fillable = [
        'kegiatan_id',
        'nama',
        'role',
        'file_url'
    ];

    public function pendaftaran()
    {
        return $this->belongsTo(\App\Models\PendaftaranKegiatan::class);
    }
    public function sertifikats()
{
    return $this->hasMany(\App\Models\Sertifikat::class);
}
public function kegiatan()
{
    return $this->belongsTo(\App\Models\Kegiatan::class, 'kegiatan_id');
}


}
