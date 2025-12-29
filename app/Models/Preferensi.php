<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Preferensi extends Model
{
    use HasFactory;

    protected $table = 'preferensi';

    protected $fillable = [
        'user_id',
        'rentang_harga',
        'fasilitas',
        'tipe_kamar',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}

