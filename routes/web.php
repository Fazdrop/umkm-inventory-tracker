<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\StockMovementController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return Auth::check()
        ? redirect()->route('items.index')
        : redirect()->route('login');
});

Route::middleware('guest')->group(function () {
    Route::get('/auth/google', [AuthController::class, 'redirectToGoogle'])->name('auth.google');
    Route::get('/auth/google/callback', [AuthController::class, 'handleGoogleCallback'])->name('auth.google.callback');
    Route::get('/register', [AuthController::class, 'showregister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register');

    Route::get('/login', [AuthController::class, 'showlogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login');
});

Route::middleware('auth')->group(function () {
    Route::post('items/{item}/movements', [StockMovementController::class, 'store'])
        ->name('items.movements.store');
    Route::get('movements', [StockMovementController::class, 'index'])->name('movements.index');
    Route::resource('items', ItemController::class);

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});
