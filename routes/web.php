<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\HomeController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Redirect root to login
Route::get('/', function () {
    return redirect()->route('login');
});

// Authentication Routes (Login, Register, Logout, etc.)
Auth::routes();

// Home Route (Protected)
Route::get('/home', [HomeController::class, 'index'])
    ->name('home')
    ->middleware('auth');


// 🔥 ADD THIS BELOW
Route::get('/profile', function () {
    return view('profile');
})->name('profile')->middleware('auth');