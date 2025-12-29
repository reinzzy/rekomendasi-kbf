<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Rekomendasi extends Model
{
    use HasFactory;

    protected $table = 'rekomendasi';

    protected $fillable = [
        'user_id',
        'penginapan_id',
        'nilai_rekomendasi',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function penginapan()
    {
        return $this->belongsTo(Penginapan::class);
    }
}

