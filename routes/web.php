<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\Auth\LoginController;

Route::view('/', 'welcome');

// Login routes (public)
Route::get('/login', [LoginController::class, 'show'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login.proses');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// Protected routes (hanya untuk authenticated users)
Route::middleware('auth')->group(function () {
    Route::resource('buku', BukuController::class)->except('show');
});
