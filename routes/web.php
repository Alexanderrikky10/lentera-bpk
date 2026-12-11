<?php

use App\Http\Controllers\AnalysisController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ClusteringController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\GlobalSearchController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\LensaCategoryController;
use App\Http\Controllers\LensaController;
use App\Http\Controllers\LensaDocumentController;
use App\Http\Controllers\LensaFolderController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\PwaController;
use App\Http\Controllers\TrendController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// Beranda publik (sebelum login) dengan ringkasan arsip.
Route::get('/', LandingController::class)->name('landing');

// PWA — manifest & service worker (berkas statis di public/, rute sebagai cadangan
// saat web server tidak melayani berkas langsung) + halaman fallback offline.
Route::get('/manifest.webmanifest', [PwaController::class, 'manifest'])->name('pwa.manifest');
Route::get('/sw.js', [PwaController::class, 'serviceWorker'])->name('pwa.service-worker');
Route::get('/offline', [PwaController::class, 'offline'])->name('offline');

// Mode pemantau publik: baca-saja, tanpa login, tanpa aksi tulis & ekspor.
Route::prefix('pemantau')->name('pemantau.')->group(function () {
    Route::get('/', DashboardController::class)->defaults('monitor', true)->name('index');
    Route::get('/berita', [NewsController::class, 'index'])->defaults('monitor', true)->name('news.index');
    Route::get('/berita/{news}', [NewsController::class, 'show'])->defaults('monitor', true)->name('news.show');
    Route::get('/analisis', AnalysisController::class)->defaults('monitor', true)->name('analysis');
    Route::get('/trend', TrendController::class)->defaults('monitor', true)->name('trend');
    Route::get('/clustering', [ClusteringController::class, 'index'])->defaults('monitor', true)->name('clustering');
    Route::get('/lensa', [LensaController::class, 'index'])->defaults('monitor', true)->name('lensa.index');
    Route::get('/lensa/{year}/{month}', [LensaController::class, 'month'])
        ->whereNumber(['year', 'month'])
        ->defaults('monitor', true)
        ->name('lensa.month');
    Route::get('/lensa/folders/{folder}', [LensaFolderController::class, 'show'])
        ->defaults('monitor', true)
        ->name('lensa.folders.show');
    Route::get('/lensa/documents/{document}/file', [LensaDocumentController::class, 'file'])
        ->name('lensa.documents.file');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store'])->name('login.store');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');

    Route::get('/dashboard', DashboardController::class)->name('dashboard');

    // Pencarian global lintas modul (topbar admin/Superuser).
    Route::get('/search', GlobalSearchController::class)
        ->middleware('role:superuser,admin')
        ->name('search.index');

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

    // LENSA — galeri dokumentasi kegiatan (foto/video per bulan).
    Route::prefix('lensa')
        ->name('lensa.')
        ->middleware('role:superuser,admin')
        ->group(function (): void {
            Route::get('/', [LensaController::class, 'index'])->name('index');

            Route::get('/categories', [LensaCategoryController::class, 'index'])->name('categories.index');
            Route::put('/categories/{category}', [LensaCategoryController::class, 'update'])->name('categories.update');
            Route::delete('/categories/{category}', [LensaCategoryController::class, 'destroy'])->name('categories.destroy');
            Route::post('/categories', [LensaCategoryController::class, 'store'])->name('categories.store');

            Route::get('/{year}/{month}', [LensaController::class, 'month'])
                ->whereNumber(['year', 'month'])
                ->name('month');

            Route::get('/{year}/{month}/folders/create', [LensaFolderController::class, 'create'])
                ->whereNumber(['year', 'month'])
                ->name('folders.create');
            Route::post('/{year}/{month}/folders', [LensaFolderController::class, 'store'])
                ->whereNumber(['year', 'month'])
                ->name('folders.store');

            Route::get('/folders/{folder}', [LensaFolderController::class, 'show'])->name('folders.show');
            Route::get('/folders/{folder}/edit', [LensaFolderController::class, 'edit'])->name('folders.edit');
            Route::put('/folders/{folder}', [LensaFolderController::class, 'update'])->name('folders.update');
            Route::delete('/folders/{folder}', [LensaFolderController::class, 'destroy'])->name('folders.destroy');

            Route::post('/folders/{folder}/documents', [LensaDocumentController::class, 'store'])
                ->name('documents.store');
            Route::get('/documents/{document}/edit', [LensaDocumentController::class, 'edit'])
                ->name('documents.edit');
            Route::put('/documents/{document}', [LensaDocumentController::class, 'update'])
                ->name('documents.update');
            Route::delete('/documents/{document}', [LensaDocumentController::class, 'destroy'])
                ->name('documents.destroy');
            Route::get('/documents/{document}/file', [LensaDocumentController::class, 'file'])
                ->name('documents.file');

            Route::post('/categories', [LensaCategoryController::class, 'store'])->name('categories.store');
        });

    Route::resource('/users', UserController::class)
        ->except(['show'])
        ->middleware('role:superuser');

    Route::patch('/users/{user}/status', [UserController::class, 'updateStatus'])
        ->middleware('role:superuser')
        ->name('users.status');
});
