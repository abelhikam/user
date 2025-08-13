<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\KontakController;

// Halaman utama
Route::get('/', [UserController::class, 'index'])->name('user.home');

// Search
Route::get('/search', [UserController::class, 'search'])->name('user.search');

// Program
Route::prefix('program')->group(function () {
    Route::get('/penunjangan', [UserController::class, 'penunjangan'])->name('user.penunjangan');
    Route::get('/penataan', [UserController::class, 'penataan'])->name('user.penataan');
    Route::get('/kerjasama', [UserController::class, 'kerjasama'])->name('user.kerjasama');
    Route::get('/administrasi', [UserController::class, 'administrasi'])->name('user.administrasi');
    Route::get('/pemberdayaan', [UserController::class, 'pemberdayaan'])->name('user.pemberdayaan');
});


// Kontak
Route::get('/kontak', [UserController::class, 'kontak'])->name('kontak.index');
