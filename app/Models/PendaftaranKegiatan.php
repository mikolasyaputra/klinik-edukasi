<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PendaftaranKegiatan extends Model
{
    protected $table = 'pendaftaran_kegiatan';

    protected $fillable = [
        'kegiatan_id',
        'user_id',
        'status'
    ];
    public function user()
{
    return $this->belongsTo(\App\Models\User::class, 'user_id');
}
public function kegiatan()
{
    return $this->belongsTo(Kegiatan::class, 'kegiatan_id');
}

public function sertifikat()
{
    return $this->hasOne(\App\Models\Sertifikat::class);
}
}
