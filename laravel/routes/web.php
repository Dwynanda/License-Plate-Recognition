<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DeteksiController;

Route::get('/', [DeteksiController::class, 'index']);
Route::get('/parkir-in', [DeteksiController::class, 'parkirin']);
Route::get('/parkir-out', [DeteksiController::class, 'parkirout']);