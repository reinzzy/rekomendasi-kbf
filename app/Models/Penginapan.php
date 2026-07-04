<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Penginapan extends Model
{
    use HasFactory;

    protected $table = 'penginapan';

    protected $fillable = [
        'nama_penginapan',
        'tipe_kamar',
        'kategori_kamar',
        'lokasi',
        'harga',
        'fasilitas',
        'rating',
        'foto',
    ];

    public function rekomendasi()
    {
        return $this->hasMany(Rekomendasi::class);
    }
}
