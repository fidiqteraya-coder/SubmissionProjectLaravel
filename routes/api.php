<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PenjualanController;

Route::get('/Apipenjualan', [PenjualanController::class, 'listData']);