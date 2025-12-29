<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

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
    Route::middleware('role:admin')->group(function () {
        Route::get('/admin', [AdminController::class, 'index'])
            ->name('admin.dashboard');
    });

    // PROFILE (breeze)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

