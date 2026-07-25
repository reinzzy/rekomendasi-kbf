<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Penginapan;
use App\Models\Kriteria;
use App\Models\Rekomendasi;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\PenginapanImport;
use App\Exports\PenginapanExport;

class AdminController extends Controller
{
    public function index()
    {
        $totalPenginapan = \App\Models\Penginapan::count();

        $totalUser = \App\Models\User::role('user')->count();

        return view('admin.dashboard', compact('totalPenginapan', 'totalUser'));
    }

    public function penginapan() {
        $penginapans = Penginapan::all();
        return view('admin.penginapan', compact('penginapans'));
    }

    public function kriteria() {
        $kriterias = Kriteria::all();
        return view('admin.kriteria', compact('kriterias'));
    }

    public function storeKriteria(Request $request)
    {
        $request->validate([
            'nama_kriteria' => 'required|string|max:100',
            'tipe' => 'required|in:benefit,cost',
            'bobot' => 'required|numeric|min:1|max:100',
        ]);

        Kriteria::create($request->all());

        return redirect()->back()->with('success', 'Kriteria berhasil ditambahkan!');
    }

    public function destroyKriteria($id)
    {
        $kriteria = Kriteria::findOrFail($id);
        $kriteria->delete();

        return redirect()->back()->with('success', 'Kriteria berhasil dihapus!');
    }

    public function updateKriteria(Request $request, $id)
    {
        $request->validate([
            'bobot' => 'required|numeric|min:0|max:100',
        ]);

        $kriteria = Kriteria::findOrFail($id);
        $kriteria->update([
            'bobot' => $request->bobot
        ]);

        $totalBobot = Kriteria::sum('bobot');
        if ($totalBobot != 100) {
            return back()->with('warning', 'Data berhasil diubah, namun Total Bobot saat ini adalah ' . $totalBobot . '%. Pastikan totalnya tepat 100% agar perhitungan KBF akurat!');
        }

        return back()->with('success', 'Bobot Kriteria berhasil diperbarui!');
    }

    public function importPenginapan(Request $request)
    {
        $request->validate([
            'file_excel' => 'required|mimes:xlsx,xls,csv|max:5120', // Maksimal 5MB
        ]);

        try {
            Excel::import(new PenginapanImport, $request->file('file_excel'));
            return redirect()->back()->with('success', 'Data penginapan berhasil diimpor dari Excel!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal mengimpor data. Pastikan format kolom sesuai. Pesan Error: ' . $e->getMessage());
        }
    }

    public function updateKategori(Request $request)
    {
        // 1. Kosongkan semua kategori terlebih dahulu (jika admin menghilangkan ceklis)
        Penginapan::query()->update(['kategori_kamar' => null]);

        // 2. Simpan ceklis yang baru dipilih
        if ($request->has('kategori')) {
            foreach ($request->kategori as $tipe => $kategoriArray) {
                // Jika admin menceklis lebih dari 1 (misal Ekonomis & Menengah), gabungkan dengan koma
                $kategoriString = implode(', ', $kategoriArray);

                // Update semua penginapan yang memiliki tipe kamar tersebut
                Penginapan::where('tipe_kamar', $tipe)->update(['kategori_kamar' => $kategoriString]);
            }
        }

        return redirect()->back()->with('success', 'Kategori kamar berhasil diperbarui secara manual!');
    }

    // Fungsi Update Data Penginapan
    public function updatePenginapan(Request $request, $id)
    {
        $request->validate([
            'nama_penginapan' => 'required|string',
            'tipe_kamar'      => 'required|string',
            'lokasi'          => 'required|string',
            'harga'           => 'required|numeric',
            'rating'          => 'required|numeric|min:0|max:10',
            'fasilitas'       => 'nullable|string'
        ]);

        $penginapan = Penginapan::findOrFail($id);
        $penginapan->update($request->all());

        return redirect()->back()->with('success', 'Data penginapan berhasil diperbarui!');
    }

    // Fungsi Hapus Data Penginapan
    public function destroyPenginapan($id)
    {
        $penginapan = Penginapan::findOrFail($id);
        $penginapan->delete();

        return redirect()->back()->with('success', 'Data penginapan berhasil dihapus!');
    }

    public function exportExcel()
    {
        return Excel::download(new PenginapanExport, 'Data_Penginapan_KBF_' . date('Y-m-d') . '.xlsx');
    }
}
