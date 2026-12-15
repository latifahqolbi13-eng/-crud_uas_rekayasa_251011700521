<?php

use App\Http\Controllers\BukuController;
use App\Models\User;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Route;

// Pembaca otomatis gambar di storage/app/public agar tampil di Wasmer
Route::get('/storage/{path}', function ($path) {
    $filePath = storage_path('app/public/' . $path);
    if (!file_exists($filePath)) {
        abort(404);
    }
    return response()->file($filePath);
})->where('path', '.*');

Route::get('/buat-admin', function () {
    Artisan::call('migrate', ['--force' => true]);
    $user = User::where('username', 'admin')->first() ?? new User();
    $user->name = 'Administrator Perpustakaan';
    $user->username = 'admin';
    $user->password = Hash::make('admin123');
    $user->save();

    return 'Akun admin berhasil dibuat! Silakan login di /login menggunakan admin / admin123';
});

Route::get('/import-data-uas', function () {
    $path = database_path('db_uas_251011700521.sql');
    if (!file_exists($path)) {
        return 'File SQL tidak ditemukan di folder database!';
    }
    
    DB::unprepared(file_get_contents($path));
    return 'Berhasil! Semua 7 data buku sudah masuk ke Wasmer.';
});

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
