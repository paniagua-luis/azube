<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileSetupController;

// Rutas de autenticación
Route::get('/login', function () {
    if (auth()->check()) {
        return redirect()->route('home');
    }
    return view('auth.login');
})->name('login');

Route::get('/register', function () {
    return view('auth.register');
})->name('register');

Route::post('/logout', function() {
    auth()->logout();
    request()->session()->invalidate();
    request()->session()->regenerateToken();
    return redirect()->route('login');
})->name('logout');

// Ruta principal
Route::get('/', function () {
    return view('welcome');
})->name('welcome');

// Ruta home/dashboard
Route::get('/home', function () {
    return view('home');
})->middleware('auth')->name('home');

Route::get('/complete-profile', [ProfileSetupController::class, 'show'])->middleware('auth')->name('profile.complete.show');
Route::post('/complete-profile', [ProfileSetupController::class, 'store'])->middleware('auth')->name('profile.complete');

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');
});
