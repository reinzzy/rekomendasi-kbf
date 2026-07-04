<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Penginapan;
use App\Models\Preferensi;
use App\Models\Kriteria;
use Illuminate\Support\Facades\Auth;

class RekomendasiController extends Controller
{
    public function index()
    {
        return view('rekomendasi.index');
    }

    public function proses(Request $request)
    {
        $request->validate([
            'rentang_harga'  => 'required|numeric|min:0',
            'fasilitas'      => 'nullable|string',
            'rating_min'     => 'nullable|numeric|min:0|max:10',
            'kategori_kamar' => 'required|string',
        ]);

        $kriteriaUser = $request->all();
        $daftarPenginapan = Penginapan::all();

        $bobotDb = Kriteria::pluck('bobot', 'nama_kriteria')->toArray();
        $bobot = [
            'harga'          => ($bobotDb['Harga'] ?? 35) / 100,
            'fasilitas'      => ($bobotDb['Fasilitas'] ?? 25) / 100,
            'rating'         => ($bobotDb['Rating'] ?? 25) / 100,
            'kategori_kamar' => ($bobotDb['Tipe Kamar'] ?? 15) / 100, // Tetap mengambil bobot dari Tipe Kamar di DB
        ];

        $hasilRekomendasi = [];

        foreach ($daftarPenginapan as $penginapan) {

            // S1 (Harga) - Hard Constraint
            if ($penginapan->harga > $request->rentang_harga) {
                continue;
            }
            $s1 = 1;

            // S2 (Fasilitas) - Soft Constraint
            $s2 = 0;
            if ($request->filled('fasilitas')) {
                $s2 = str_contains(strtolower($penginapan->fasilitas), strtolower($request->fasilitas)) ? 1 : 0;
            } else {
                $s2 = 1;
            }

            // S3 (Rating) - Soft Constraint
            $s3 = 0;
            $ratingMinUser = $request->input('rating_min', 0);
            if ($penginapan->rating >= $ratingMinUser) {
                $s3 = 1;
            }

            // S4 (Kategori Kamar) - Mencocokkan input user dengan kolom kategori_kamar di DB
            $s4 = 0;
            if (!empty($penginapan->kategori_kamar) && str_contains($penginapan->kategori_kamar, $request->kategori_kamar)) {
                $s4 = 1;
            }

            $totalSkor = ($bobot['harga'] * $s1) +
                         ($bobot['fasilitas'] * $s2) +
                         ($bobot['rating'] * $s3) +
                         ($bobot['kategori_kamar'] * $s4);

            if ($totalSkor > 0) {
                $hasilRekomendasi[] = [
                    'id'              => $penginapan->id,
                    'nama_penginapan' => $penginapan->nama_penginapan,
                    'tipe_kamar'      => $penginapan->tipe_kamar,
                    'kategori_kamar'  => $penginapan->kategori_kamar,
                    'harga'           => $penginapan->harga,
                    'fasilitas'       => $penginapan->fasilitas,
                    'rating'          => $penginapan->rating,
                    'foto'            => $penginapan->foto,
                    'skor_akhir'      => $totalSkor
                ];
            }
        }

        usort($hasilRekomendasi, function ($a, $b) {
            return $b['skor_akhir'] <=> $a['skor_akhir'];
        });


        return view('rekomendasi.index', compact('hasilRekomendasi', 'kriteriaUser'));
    }
}
