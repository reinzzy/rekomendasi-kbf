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
        $hasilRekomendasi = session('hasilRekomendasi');
        $kriteriaUser = session('kriteriaUser');

        return view('rekomendasi.index', compact('hasilRekomendasi', 'kriteriaUser'));
    }

    public function katalogPublik()
    {
        $semuaPenginapan = Penginapan::orderBy('nama_penginapan', 'asc')->get();

        return view('rekomendasi.katalog', compact('semuaPenginapan'));
    }

    public function proses(Request $request)
    {
        // 1. CEK JIKA SEMUA FORM KOSONG
        $hargaKosong     = empty($request->rentang_harga);
        $kategoriKosong  = empty($request->kategori_kamar);
        $fasilitasKosong = empty($request->fasilitas);
        $ratingKosong    = empty($request->rating_min) || $request->rating_min == '0';

        if ($hargaKosong && $kategoriKosong && $fasilitasKosong && $ratingKosong) {
            return redirect()->route('rekomendasi.index')
                            ->with('error_kriteria', 'Silakan isi minimal 1 kriteria pencarian (Budget, Kategori, Rating, atau Fasilitas)!');
        }

        // 2. VALIDASI INPUTAN
        $request->validate([
            'rentang_harga'  => 'nullable|numeric|min:0',
            'fasilitas'      => 'nullable|string',
            'rating_min'     => 'nullable|numeric|min:0|max:10',
            'kategori_kamar' => 'nullable|string',
        ]);

        $kriteriaUser = $request->all();
        $daftarPenginapan = Penginapan::all();

        // Mengambil Nilai Maksimal dari Database
        $maxHarga = Penginapan::max('harga') ?? 1;
        $maxRating = 10;

        // Mengambil Bobot dari Database
        $bobotDb = Kriteria::pluck('bobot', 'nama_kriteria')->toArray();
        $bobot = [
            'harga'          => ($bobotDb['Harga'] ?? 35) / 100,
            'fasilitas'      => ($bobotDb['Fasilitas'] ?? 25) / 100,
            'rating'         => ($bobotDb['Rating'] ?? 25) / 100,
            'kategori_kamar' => ($bobotDb['Tipe Kamar'] ?? 15) / 100,
        ];

        $hasilRekomendasi = [];

        foreach ($daftarPenginapan as $penginapan) {

            // S1: Sim HARGA
            $s1 = 1;
            if ($request->filled('rentang_harga')) {
                $selisihHarga = abs($penginapan->harga - $request->rentang_harga);
                $s1 = 1 - ($selisihHarga / $maxHarga);

                if ($s1 < 0) {
                    $s1 = 0;
                }
            }

            // S2: Sim FASILITAS
            $s2 = 1;
            if ($request->filled('fasilitas')) {
                $s2 = str_contains(strtolower($penginapan->fasilitas), strtolower($request->fasilitas)) ? 1 : 0;
            }

            // S3: Sim RATING
            $s3 = 1;
            $ratingMinUser = $request->input('rating_min', 0);
            if ($ratingMinUser > 0) {
                $selisihRating = abs($penginapan->rating - $ratingMinUser);
                $s3 = 1 - ($selisihRating / $maxRating);

                if ($s3 < 0) {
                    $s3 = 0;
                }
            }

            // S4: Sim KATEGORI KAMAR
            $s4 = 1;
            if ($request->filled('kategori_kamar')) {
                if (!empty($penginapan->kategori_kamar) && str_contains($penginapan->kategori_kamar, $request->kategori_kamar)) {
                    $s4 = 1;
                } else {
                    $s4 = 0;
                }
            }

            // PERHITUNGAN SKOR AKHIR (Bobot x Nilai S)
            $skorHarga     = $bobot['harga'] * $s1;
            $skorFasilitas = $bobot['fasilitas'] * $s2;
            $skorRating    = $bobot['rating'] * $s3;
            $skorKategori  = $bobot['kategori_kamar'] * $s4;

            $totalSkor = $skorHarga + $skorFasilitas + $skorRating + $skorKategori;

            // Jika total skor di atas 0, masukkan ke hasil rekomendasi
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
                    'skor_akhir'      => $totalSkor,
                    'detail_skor'     => [
                        'harga'     => $skorHarga * 100,
                        'fasilitas' => $skorFasilitas * 100,
                        'rating'    => $skorRating * 100,
                        'kategori'  => $skorKategori * 100,
                    ]
                ];
            }
        }

        usort($hasilRekomendasi, function ($a, $b) {
            return $b['skor_akhir'] <=> $a['skor_akhir'];
        });

        return redirect()->route('rekomendasi.index')
            ->with('hasilRekomendasi', $hasilRekomendasi)
            ->with('kriteriaUser', $kriteriaUser);
    }
}
