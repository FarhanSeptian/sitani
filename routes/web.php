<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;

// Begitu web dibuka, langsung arahkan ke halaman login/dashboard
Route::get('/', function () {
    return view('dashboard');
});

Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
