<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');

Route::middleware('auth')->group(function () {
    // Doğrulama istemez: e-postasını yanlış yazan kullanıcı buradan düzeltebilmeli.
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');

    Route::middleware('verified')->group(function () {
        Route::get('/dashboard', DashboardController::class)->name('dashboard');
    });
});
