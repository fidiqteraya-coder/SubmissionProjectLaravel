
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PeminjamanController;

// Halaman utama
Route::get('/', function () {
    return view('welcome');
});

// Route JOIN menggunakan PeminjamanController
Route::controller(PeminjamanController::class)->group(function () {

    // 1. INNER JOIN
    Route::get('/inner', 'inner')->name('join.inner');

    // 2. LEFT JOIN
    Route::get('/left', 'left')->name('join.left');

    // 3. RELASI ELOQUENT
    Route::get('/relasi', 'relasi')->name('join.relasi');

    // 4. HAS
    Route::get('/aktif', 'aktif')->name('join.aktif');

    // 5. WITHCOUNT
    Route::get('/jumlah', 'jumlah')->name('join.jumlah');

});
