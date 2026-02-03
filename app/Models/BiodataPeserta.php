<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BiodataPeserta extends Model
{
    protected $table = 'biodata_pesertas';

    protected $fillable = [
        'user_id',
        'kegiatan_id',
        'nip',
        'pangkat_gol',
        'nik',
        'jenis_kelamin',
        'ttl',
        'agama',
        'pendidikan',
        'jurusan',
        'no_hp',
        'instansi',
        'alamat',
        'kabupaten',
        'status',
        'ttd_base64',
        'ttd_at'
    ];

    public function user()
    {
        return $this->belongsTo(\App\Models\User::class);
    }

    public function kegiatan()
    {
        return $this->belongsTo(\App\Models\Kegiatan::class, 'kegiatan_id');
    }
}
