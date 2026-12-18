<?php

use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\EventController as AdminEventController;
use App\Http\Controllers\Admin\OrganizerApplicationController as AdminOrganizerApplicationController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Manage\AttendeeController;
use App\Http\Controllers\Manage\EventController as ManageEventController;
use App\Http\Controllers\OrganizerApplicationController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RegistrationController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');
Route::resource('events', EventController::class)->only(['index', 'show']);

Route::middleware('auth')->group(function () {
    // Doğrulama istemez: e-postasını yanlış yazan kullanıcı buradan düzeltebilmeli.
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');

    Route::middleware('verified')->group(function () {
        Route::get('/dashboard', DashboardController::class)->name('dashboard');

        Route::controller(RegistrationController::class)
            ->prefix('events/{event}/registration')
            ->name('events.registration.')
            ->middleware('throttle:registrations')
            ->group(function () {
                Route::post('/', 'store')->name('store');
                Route::delete('/', 'destroy')->name('destroy');
            });

        Route::get('/organizer-application', [OrganizerApplicationController::class, 'create'])->name('organizer-application.create');
        Route::post('/organizer-application', [OrganizerApplicationController::class, 'store'])->name('organizer-application.store');

        // Aşağıdaki gruplarda erişimi rota değil policy'ler belirler (Gate::authorize ve Form Request::authorize).
        Route::prefix('manage')->name('manage.')->group(function () {
            Route::resource('events', ManageEventController::class)->except('show');
            Route::patch('events/{event}/cancel', [ManageEventController::class, 'cancel'])->name('events.cancel');
            Route::get('events/{event}/attendees', [AttendeeController::class, 'index'])->name('events.attendees.index');
            Route::get('events/{event}/attendees/export', [AttendeeController::class, 'export'])->name('events.attendees.export');
        });

        Route::prefix('admin')->name('admin.')->group(function () {
            Route::get('events', [AdminEventController::class, 'index'])->name('events.index');

            Route::resource('categories', CategoryController::class)->except('show');

            Route::resource('users', UserController::class)->only(['index', 'edit', 'update', 'destroy']);
            Route::patch('users/{user}/restore', [UserController::class, 'restore'])->withTrashed()->name('users.restore');

            Route::resource('organizer-applications', AdminOrganizerApplicationController::class)
                ->only(['index', 'show', 'update'])
                ->parameters(['organizer-applications' => 'application']);
        });
    });
});
