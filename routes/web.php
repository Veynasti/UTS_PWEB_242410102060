<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;

Route::get('/', [PageController::Class, "login"]);
Route::get('/verifikasi', [PageController::Class, 'verifikasi']) -> name('verifikasi');
Route::get('/dashboard', [PageController::Class, 'dashboard']) -> name('dashboard');
Route::get('/pengelolaan', [PageController::class, 'pengelolaan'])-> name('pengelolaan');
Route::get('/profile', [PageController::class, 'profile'])-> name('profile');
