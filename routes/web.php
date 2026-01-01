<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RekomendasiController;

/*
|--------------------------------------------------------------------------
| PUBLIC PAGE
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return redirect('/dashboard');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->name('dashboard');

/*
|--------------------------------------------------------------------------
| AUTH
|--------------------------------------------------------------------------
*/
require __DIR__.'/auth.php';

/*
|--------------------------------------------------------------------------
| AUTHENTICATED ONLY
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {

    // USER
    Route::middleware('role:user')->group(function () {
        Route::get('/user', [UserController::class, 'index'])
            ->name('dashboard');
    });

    // ADMIN
    Route::middleware(['auth', 'role:admin'])->prefix('admin')->group(function () {
    Route::get('/', [AdminController::class, 'index'])->name('admin.dashboard');

    // Halaman Terpisah
    Route::get('/penginapan', [AdminController::class, 'penginapan'])->name('admin.penginapan');
    Route::get('/kriteria', [AdminController::class, 'kriteria'])->name('admin.kriteria');
    Route::get('/histori', [AdminController::class, 'histori'])->name('admin.histori');
    });

    // Kriteria Routes
    Route::get('/kriteria', [AdminController::class, 'kriteria'])->name('admin.kriteria');
    Route::post('/kriteria', [AdminController::class, 'storeKriteria'])->name('admin.kriteria.store');
    Route::delete('/kriteria/{id}', [AdminController::class, 'destroyKriteria'])->name('admin.kriteria.destroy');
    Route::put('/kriteria/{id}', [AdminController::class, 'updateKriteria'])->name('admin.kriteria.update');

    Route::get('/histori', [AdminController::class, 'histori'])->name('admin.histori');

    Route::get('/rekomendasi', [RekomendasiController::class, 'index'])
    ->middleware('auth')
    ->name('rekomendasi.index');

    // PROFILE (breeze)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});
