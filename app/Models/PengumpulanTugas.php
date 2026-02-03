<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PengumpulanTugas extends Model
{
    protected $table = 'pengumpulan_tugas';

    protected $fillable = [
        'tugas_id',
        'user_id',
        'file_jawaban',
        'waktu_kumpul',
        'status'
    ];
    public function user()
{
    return $this->belongsTo(User::class);
}
public function tugas()
    {
        return $this->belongsTo(Tugas::class);
    }
}
