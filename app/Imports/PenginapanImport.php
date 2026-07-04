<?php

namespace App\Imports;

use App\Models\Penginapan;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithStartRow;

class PenginapanImport implements ToModel, WithStartRow
{
    public function startRow(): int
    {
        return 2;
    }

    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */

    public function model(array $row)
    {
        if (!isset($row[0])) {
            return null;
        }

        $hargaBersih = preg_replace('/[^0-9]/', '', $row[3]);
        $ratingBersih = str_replace(',', '.', $row[2]);

        return Penginapan::updateOrCreate(
            [
                'nama_penginapan' => $row[0],
                'tipe_kamar'      => $row[1],
            ],
            [
                'rating'          => (float) $ratingBersih,
                'harga'           => (int) $hargaBersih,
                'fasilitas'       => $row[4],
                'lokasi'          => $row[5],
                'foto'            =>'default-hotel.jpg',
            ]
        );
    }
}
