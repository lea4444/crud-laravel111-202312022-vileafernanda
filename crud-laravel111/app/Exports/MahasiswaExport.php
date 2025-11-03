<?php

namespace App\Exports;

use App\Models\Mahasiswa;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class MahasiswaExport implements FromCollection, WithHeadings
{
    /**
     * @return \Illuminate\Support\Collection
     */
    public function collection()
    {
        return Mahasiswa::select('nama', 'nim', 'email')->get();
    }

    /**
     * @return array
     */
    public function headings(): array
    {
        return [
            'Nama',
            'NIM',
            'Email',
        ];
    }
}