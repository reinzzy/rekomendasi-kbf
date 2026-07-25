<?php

namespace App\Exports;

use App\Models\Penginapan;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class PenginapanExport implements FromCollection, WithHeadings, WithMapping
{
    /**
    * Mengambil data penginapan dan diurutkan berdasarkan nama
    */
    public function collection()
    {
        return Penginapan::orderBy('nama_penginapan', 'asc')->get();
    }

    /**
    * Membuat Baris Judul Paling Atas
    */
    public function headings(): array
    {
        return [
            'Nama Penginapan',
            'Harga (S1)',
            'Fasilitas (S2)',
            'Rating (S3)',
            'Kategori Kamar (S4)'
        ];
    }

    /**
    * Memasukkan data dari database ke masing-masing kolom
    */
    public function map($penginapan): array
    {
        return [
            $penginapan->nama_penginapan,
            $penginapan->harga,
            $penginapan->fasilitas,
            $penginapan->rating,
            $penginapan->kategori_kamar,
        ];
    }
}