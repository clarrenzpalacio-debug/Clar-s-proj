<?php

use App\Http\Controllers\CalendarController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\EventController;
use App\Http\Controllers\DashboardController; // 👈 ADD THIS

// Root → Dashboard
Route::get('/', function () {
    return redirect()->route('dashboard');
});

// ✅ Dashboard (NOW USING DashboardController)
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->name('dashboard')
    ->middleware('auth');

// Home → Dashboard
Route::get('/home', function () {
    return redirect()->route('dashboard');
})->name('home')->middleware('auth');

// Auth
Auth::routes();

// Events (Full events page)
Route::resource('events', EventController::class)->middleware('auth');

Route::post('/events/{event}/join', [EventController::class, 'join'])
    ->name('events.join')
    ->middleware('auth');

Route::post('/events/{event}/leave', [EventController::class, 'leave'])
    ->name('events.leave')
    ->middleware('auth');

    use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SettingsController;

Route::get('/profile', [ProfileController::class, 'index'])
    ->name('profile')
    ->middleware('auth');

Route::get('/past-events', [EventController::class, 'past'])
    ->name('events.past')
    ->middleware('auth');

Route::get('/settings', [SettingsController::class, 'index'])
    ->name('settings')
    ->middleware('auth');

    Route::patch('/settings/update', [SettingsController::class, 'update'])->name('settings.update')->middleware('auth');
Route::patch('/settings/password', [SettingsController::class, 'updatePassword'])->name('settings.password')->middleware('auth');

Route::get('/calendar', [CalendarController::class, 'index'])
    ->name('calendar')
    ->middleware('auth');

    Route::get('/events/notifications', [EventController::class, 'notifications'])->name('events.notifications');