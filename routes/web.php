<?php

use App\Http\Controllers\BukuController;
use Illuminate\Support\Facades\Route;

// halaman publik
Route::get('/', [BukuController::class, 'beranda'])->name('landing');
Route::get('/koleksi', [BukuController::class, 'koleksi'])->name('koleksi');
Route::get('/layanan', [BukuController::class, 'layanan'])->name('layanan');
Route::get('/profil', [BukuController::class, 'profil'])->name('profil');

// auth
Route::get('/login', [BukuController::class, 'showLogin'])->name('login');
Route::post('/login', [BukuController::class, 'login'])->name('login.post');
Route::post('/logout', [BukuController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/buku/export-pdf', [BukuController::class, 'exportPdf'])->name('buku.pdf');
    Route::resource('buku', BukuController::class);
});
