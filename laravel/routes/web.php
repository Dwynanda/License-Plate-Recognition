<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DeteksiController;

Route::get('/', [DeteksiController::class, 'index']);
Route::get('/parkir-in', [DeteksiController::class, 'parkirin']);
Route::get('/parkir-out', [DeteksiController::class, 'parkirout']);
Route::get('/cek-perubahan', [DeteksiController::class, 'cekPerubahan']);
Route::get('/kasir', [DeteksiController::class, 'kasir']);
Route::post('/kasir/bayar', [DeteksiController::class, 'konfirmasi']);
Route::post('/kasir/manual', [DeteksiController::class, 'konfirmasi_manual']);