<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

Route::get('/', function () {
    return view('welcome');
});

// Rute untuk menampilkan halaman login (METHOD GET)
Route::get('/login', [AuthController::class, 'showLogin'])->name('login.show');

// Rute untuk memproses data dari form login (METHOD POST)
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');

// Rute untuk dashboard (buat nampilin setelah login sukses)
Route::get('/dashboard', [AuthController::class, 'dashboard'])->name('dashboard');
