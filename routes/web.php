<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\pagecontroller;

Route::get('/', fn() => redirect()->route('login'));
Route::get('/login', [PageController::class, 'showLogin'])->name('login');
Route::post('/login', [PageController::class, 'proses'])->name('login.proses');
Route::get('/dashboard', [PageController::class, 'showDashboard'])->name('dashboard');
Route::get('/pengelolaan', [PageController::class, 'showPengelolaan'])->name('pengelolaan');
Route::get('/profile', [PageController::class, 'showProfile'])->name('profile');
