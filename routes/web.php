<?php

use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\OrganizerApplicationController as AdminOrganizerApplicationController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\OrganizerApplicationController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');

Route::middleware('auth')->group(function () {
    // Doğrulama istemez: e-postasını yanlış yazan kullanıcı buradan düzeltebilmeli.
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');

    Route::middleware('verified')->group(function () {
        Route::get('/dashboard', DashboardController::class)->name('dashboard');

        Route::get('/organizer-application', [OrganizerApplicationController::class, 'create'])->name('organizer-application.create');
        Route::post('/organizer-application', [OrganizerApplicationController::class, 'store'])->name('organizer-application.store');

        // Erişimi rota değil policy'ler belirler (Gate::authorize ve Form Request::authorize).
        Route::prefix('admin')->name('admin.')->group(function () {
            Route::resource('categories', CategoryController::class)->except('show');

            Route::resource('users', UserController::class)->only(['index', 'edit', 'update', 'destroy']);
            Route::patch('users/{user}/restore', [UserController::class, 'restore'])->withTrashed()->name('users.restore');

            Route::resource('organizer-applications', AdminOrganizerApplicationController::class)
                ->only(['index', 'show', 'update'])
                ->parameters(['organizer-applications' => 'application']);
        });
    });
});
