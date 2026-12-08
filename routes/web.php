<?php

use App\Http\Controllers\AnalysisController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\TrendController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/dashboard');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store'])->name('login.store');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');

    Route::get('/dashboard', DashboardController::class)->name('dashboard');

    // Monitoring Berita. Ekspor didaftarkan SEBELUM resource agar tidak tertangkap /news/{news}.
    Route::get('/news/export', [NewsController::class, 'export'])
        ->middleware('role:superuser,admin')
        ->name('news.export');

    Route::post('/news/{news}/restore', [NewsController::class, 'restore'])
        ->withTrashed()
        ->middleware('role:superuser,admin')
        ->name('news.restore');

    Route::delete('/news/{news}/force', [NewsController::class, 'forceDestroy'])
        ->withTrashed()
        ->middleware('role:superuser')
        ->name('news.force-destroy');

    Route::resource('/news', NewsController::class)
        ->middleware('role:superuser,admin');

    Route::resource('/categories', CategoryController::class)
        ->except(['show'])
        ->middleware('role:superuser,admin');

    Route::get('/analysis', AnalysisController::class)->name('analysis.index');
    Route::get('/trends', TrendController::class)->name('trends.index');
    Route::view('/clustering', 'clustering.index')->name('clustering.index');

    Route::view('/users', 'users.index')
        ->middleware('role:superuser')
        ->name('users.index');
});
