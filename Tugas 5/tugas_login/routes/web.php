<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

// Jika user buka localhost:8000 langsung diarahkan ke login
Route::get('/', function () {
    return redirect('/login');
});

// Route sesuai tugas
Route::get('/login', [AuthController::class, 'login'])->name('login');
Route::post('/auth', [AuthController::class, 'auth']);

Route::get('/registration', [AuthController::class, 'registration']);
Route::post('/register', [AuthController::class, 'register']);

Route::get('/home', [AuthController::class, 'home']);
Route::get('/logout', [AuthController::class, 'logout']);