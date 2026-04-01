<?php

use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return auth()->check() ? redirect()->route('dashboard') : redirect()->route('login');
});

Route::view('/login', 'auth.login')->middleware('guest')->name('login');

Route::middleware(['auth', 'role:admin,hr,manager'])->get('/dashboard', DashboardController::class)
    ->name('dashboard');
