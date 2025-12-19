<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CekKoordinatController;
use App\Http\Controllers\WilayahController;

// ===============================
// ROUTE HALAMAN AWAL
// ===============================
Route::get('/', function () {
    return redirect()->route('login');
});

// ===============================
// ROUTE BERANDA
// ===============================
Route::get('/beranda', [WilayahController::class, 'beranda'])
    ->middleware('auth')
    ->name('beranda');

// ===============================
// ROUTE FILTER BERANTAI (WilayahController)
// ===============================
Route::prefix('filter')->group(function () {
    Route::get('/kabupaten', [WilayahController::class, 'filterKabupaten'])->name('filter.kabupaten');
    Route::get('/kecamatan', [WilayahController::class, 'filterKecamatan'])->name('filter.kecamatan');
    Route::get('/desa', [WilayahController::class, 'filterDesa'])->name('filter.desa');
});

// ===============================
// ROUTE CEK KOORDINAT
// ===============================
Route::middleware(['auth'])->group(function () {

    Route::get('/cek-koordinat', [CekKoordinatController::class, 'index'])->name('cek-koordinat');

    // JSON untuk MAP
    Route::get('/koordinat-json', [WilayahController::class, 'json'])->name('koordinat-json');

    // Detail wilayah
    Route::get('/wilayah/{id}', [WilayahController::class, 'detail'])->name('wilayah.detail');
});

// ===============================
// ROUTE LOGIN / REGISTER (WAJIB)
// ===============================
require __DIR__.'/auth.php';
