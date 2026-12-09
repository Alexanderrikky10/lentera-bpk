<?php

use App\Http\Controllers\AnalysisController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ClusteringController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\TrendController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// Beranda publik (sebelum login) dengan ringkasan arsip.
Route::get('/', LandingController::class)->name('landing');

// Mode pemantau publik: baca-saja, tanpa login, tanpa aksi tulis & ekspor.
Route::prefix('pemantau')->name('pemantau.')->group(function () {
    Route::get('/', DashboardController::class)->defaults('monitor', true)->name('index');
    Route::get('/berita', [NewsController::class, 'index'])->defaults('monitor', true)->name('news.index');
    Route::get('/berita/{news}', [NewsController::class, 'show'])->defaults('monitor', true)->name('news.show');
    Route::get('/analisis', AnalysisController::class)->defaults('monitor', true)->name('analysis');
    Route::get('/trend', TrendController::class)->defaults('monitor', true)->name('trend');
    Route::get('/clustering', [ClusteringController::class, 'index'])->defaults('monitor', true)->name('clustering');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store'])->name('login.store');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');

    Route::get('/dashboard', DashboardController::class)->name('dashboard');

    // Monitoring Berita. Ekspor & daftar terhapus didaftarkan SEBELUM resource
    // agar tidak tertangkap /news/{news}.
    Route::get('/news/export', [NewsController::class, 'export'])
        ->middleware('role:superuser,admin')
        ->name('news.export');

    Route::get('/news/trash', [NewsController::class, 'trash'])
        ->middleware('role:superuser,admin')
        ->name('news.trash');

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

    Route::get('/clustering', [ClusteringController::class, 'index'])
        ->middleware('role:superuser,admin')
        ->name('clustering.index');

    Route::post('/clustering', [ClusteringController::class, 'store'])
        ->middleware(['role:superuser,admin', 'throttle:5,1'])
        ->name('clustering.run');

    Route::resource('/users', UserController::class)
        ->except(['show'])
        ->middleware('role:superuser');

    Route::patch('/users/{user}/status', [UserController::class, 'updateStatus'])
        ->middleware('role:superuser')
        ->name('users.status');
});
