<?php

namespace App\Exports;

use App\Models\Kegiatan;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;

class AbsensiPesertaExport implements FromArray, WithHeadings
{
    protected $kegiatanId;

    public function __construct($kegiatanId)
    {
        $this->kegiatanId = $kegiatanId;
    }

    public function array(): array
    {
        $kegiatan = Kegiatan::with(['peserta','absensi'])->findOrFail($this->kegiatanId);

        $data = [];
        $no = 1;

        foreach ($kegiatan->peserta as $p) {
            $pagi = $kegiatan->absensi->where('user_id',$p->id)->where('sesi','pagi')->first();
            $siang = $kegiatan->absensi->where('user_id',$p->id)->where('sesi','siang')->first();

            $data[] = [
                $no++,
                $p->name,
                $p->email,
                $pagi ? 'Hadir' : 'Tidak Hadir',
                $siang ? 'Hadir' : 'Tidak Hadir'
            ];
        }

        return $data;
    }

    public function headings(): array
    {
        return ['No', 'Nama', 'Email', 'Pagi', 'Siang'];
    }
}
