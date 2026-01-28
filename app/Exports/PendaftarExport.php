<?php

namespace App\Exports;

use App\Models\Pendaftar;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class PendaftarExport implements FromCollection, WithHeadings
{
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return Pendaftar::select(
            'nama_lengkap',
            'nisn',
            'asal_sekolah',
            'no_hp',
            'jurusan_pilihan',
            'status'
        )->get();
    }

    public function headings(): array
    {
        return [
            'Nama Lengkap',
            'NISN',
            'Asal Sekolah',
            'No HP',
            'Jurusan',
            'Status'
        ];
    }
}
