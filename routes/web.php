<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\RekomendasiController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| PUBLIC PAGES (Bisa Diakses Semua Kalangan / Tanpa Login)
|--------------------------------------------------------------------------
*/

// Mengembalikan fungsi awal: Akses langsung (/) otomatis dialihkan ke (/dashboard)
Route::get('/', function () {
    return redirect('/dashboard');
});

// Halaman Utama / Landing Page Publik Proyek Anda (Menampilkan views/dashboard.blade.php)
Route::get('/dashboard', function () {
    return view('dashboard');
})->name('dashboard');

// Fitur Rekomendasi KBF (Bebas Akses untuk Publik)
Route::get('/rekomendasi', [RekomendasiController::class, 'index'])->name('rekomendasi.index');
Route::post('/rekomendasi', [RekomendasiController::class, 'proses'])->name('rekomendasi.proses');
Route::get('/katalog-penginapan', [App\Http\Controllers\RekomendasiController::class, 'katalogPublik'])->name('penginapan.publik');


/*
|--------------------------------------------------------------------------
| AUTHENTICATION (Laravel Breeze)
|--------------------------------------------------------------------------
*/
require __DIR__.'/auth.php';


/*
|--------------------------------------------------------------------------
| AUTHENTICATED ONLY (Harus Login Terlebih Dahulu)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {

    // 1. AREA USER (Setelah Login)
    Route::middleware('role:user')->group(function () {
        // Nama rute diubah menjadi 'user.dashboard' agar tidak bentrok dengan halaman utama publik
        Route::get('/user', [UserController::class, 'index'])->name('user.dashboard');
    });

    // 2. AREA ADMIN (Setelah Login)
    Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/', [AdminController::class, 'index'])->name('dashboard');

        // Halaman Manajemen Penginapan
        Route::get('/penginapan', [AdminController::class, 'penginapan'])->name('penginapan');

        // Halaman Manajemen Kriteria (CRUD)
        Route::get('/kriteria', [AdminController::class, 'kriteria'])->name('kriteria');
        Route::post('/kriteria', [AdminController::class, 'storeKriteria'])->name('kriteria.store');
        Route::put('/kriteria/{id}', [AdminController::class, 'updateKriteria'])->name('kriteria.update');
        Route::delete('/kriteria/{id}', [AdminController::class, 'destroyKriteria'])->name('kriteria.destroy');

        // Halaman Import Data Penginapan dari Excel
        Route::post('/penginapan/import', [AdminController::class, 'importPenginapan'])->name('penginapan.import');
        Route::post('/penginapan/kategori', [AdminController::class, 'updateKategori'])->name('penginapan.kategori');
        Route::put('/penginapan/{id}', [App\Http\Controllers\AdminController::class, 'updatePenginapan'])->name('penginapan.update');
        Route::delete('/penginapan/{id}', [App\Http\Controllers\AdminController::class, 'destroyPenginapan'])->name('penginapan.destroy');

        // Halaman Export Data Penginapan ke Excel
        Route::get('/penginapan/export', [App\Http\Controllers\AdminController::class, 'exportExcel'])->name('penginapan.export');
    });

    // 3. AREA PROFILE EDIT (Breeze)
    Route::prefix('profile')->name('profile.')->group(function () {
        Route::get('/', [ProfileController::class, 'edit'])->name('edit');
        Route::patch('/', [ProfileController::class, 'update'])->name('update');
        Route::delete('/', [ProfileController::class, 'destroy'])->name('destroy');
    });

});
