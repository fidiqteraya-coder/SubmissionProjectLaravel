<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Response;
use App\Http\Controllers\PeminjamanController;

Route::get('/Apipenjualan', [PenjualanController::class, 'listData']);
Route::get('/join/inner', [PeminjamanController::class, 'innerJson']);
Route::get('/join/left', [PeminjamanController::class, 'leftJson']);
Route::get('/join/right', [PeminjamanController::class, 'rightJson']);
Route::get('/join/aktif', [PeminjamanController::class, 'aktifJson']);
Route::get('/join/jumlah', [PeminjamanController::class, 'jumlahJson']);