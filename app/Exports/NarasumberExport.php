<?php

namespace App\Exports;

use App\Models\User;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class NarasumberExport implements FromCollection, WithHeadings
{
    public function collection()
    {
        return User::where('role', 'narasumber')
            ->select('name', 'email', 'status')
            ->get();
    }

    public function headings(): array
    {
        return [
            'Nama',
            'Email',
            'Status'
        ];
    }
}
