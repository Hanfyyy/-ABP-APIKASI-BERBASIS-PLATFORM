<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Lat1Controller; // Ini untuk mengenalkan Controller yang kita buat tadi

// Route bawaan halaman utama Laravel
Route::get('/', function () {
    return view('welcome');
});

// Jalur URL untuk Latihan 1 dan Latihan 2
Route::get('/lat1', [Lat1Controller::class, 'index']);
Route::get('/lat1/m2', [Lat1Controller::class, 'method2']);