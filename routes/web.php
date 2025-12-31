<?php

use App\Http\Controllers\Auth\GoogleController;
use App\Http\Controllers\CalendarController;
use App\Http\Controllers\SocialLoginController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/login', function () {
    if (auth()->check()) {
        return redirect()->route('dashboard');
    }
    return view('auth.login');
})->name('login');

// Google OAuth routes
Route::get('auth/google', [GoogleController::class, 'redirectToGoogle'])->name('google.login');
// Route::get('auth/google/callback', [GoogleController::class, 'handleGoogleCallback'])->name('google.callback');

// Google OAuth routes
Route::get('auth/{provider}/redirect', [SocialLoginController::class, 'redirect'])->name('social.redirect');
Route::get('auth/{provider}/callback', [SocialLoginController::class, 'callback'])->name('social.callback');



// Protected routes (requires authentication)
Route::middleware('auth')->group(function () {
    
    // Dashboard
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');
    
    // Calendar routes
    Route::get('/calendar', [CalendarController::class, 'index'])->name('calendar.index');
    Route::post('/calendar/create', [CalendarController::class, 'store'])->name('calendar.store');
    Route::get('/calendar/{eventId}/edit', [CalendarController::class, 'edit'])->name('calendar.edit');
    Route::put('/calendar/{eventId}', [CalendarController::class, 'update'])->name('calendar.update');
    Route::delete('/calendar/{eventId}', [CalendarController::class, 'destroy'])->name('calendar.destroy');
    
    // Logout
    Route::post('/logout', [GoogleController::class, 'logout'])->name('logout');
});