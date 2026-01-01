<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Penginapan;
use App\Models\Kriteria;
use App\Models\Rekomendasi;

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
            'nama_kriteria' => 'required|string|max:100',
            'tipe' => 'required|in:benefit,cost',
            'bobot' => 'required|numeric|min:1|max:100',
        ]);

        $kriteria = Kriteria::findOrFail($id);
        $kriteria->update($request->all());

        return redirect()->route('admin.kriteria')->with('success', 'Data kriteria berhasil diperbarui!');
    }

    public function histori() {
        $histories = Rekomendasi::with('user', 'penginapan')->get();
        return view('admin.histori', compact('histories'));
    }
}
