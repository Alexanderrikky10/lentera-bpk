<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/dashboard');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store'])->name('login.store');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');

    Route::view('/dashboard', 'dashboard')->name('dashboard');
    Route::view('/news', 'news.index')->name('news.index');
    Route::view('/analysis', 'analysis.index')->name('analysis.index');
    Route::view('/trends', 'trends.index')->name('trends.index');
    Route::view('/clustering', 'clustering.index')->name('clustering.index');
});
