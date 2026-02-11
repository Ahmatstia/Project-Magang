<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\SuratController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\UserController; // <-- WAJIB ADA!
use Illuminate\Support\Facades\Route;

// Redirect root ke dashboard
Route::get('/', function () {
    return redirect()->route('dashboard');
})->name('home');

// Semua route yang memerlukan authentication
Route::middleware(['auth'])->group(function () {

    // ==================== DASHBOARD ====================
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // ==================== SURAT CRUD ====================
    Route::resource('surat', SuratController::class);
    Route::post('/surat/counter', [SuratController::class, 'getCounter'])->name('surat.counter');

    // ==================== EXPORT ====================
    Route::prefix('export')->name('export.')->group(function () {
        Route::get('/pdf', [SuratController::class, 'export'])->defaults('format', 'pdf')->name('pdf');
        Route::get('/csv', [SuratController::class, 'export'])->defaults('format', 'csv')->name('csv');
    });

    // ==================== REPORT & STATISTIK ====================
    Route::prefix('report')->name('report.')->group(function () {
        Route::get('/', [ReportController::class, 'index'])->name('index');
        Route::get('/monthly', [ReportController::class, 'monthly'])->name('monthly');
        Route::get('/klasifikasi', [ReportController::class, 'klasifikasi'])->name('klasifikasi');
    });

    // ==================== MANAJEMEN USER (HANYA ADMIN) ====================
    Route::middleware(['admin'])->prefix('users')->name('users.')->group(function () {
        Route::get('/', [UserController::class, 'index'])->name('index');
        Route::post('/', [UserController::class, 'store'])->name('store');
        Route::get('/{user}', [UserController::class, 'show'])->name('show');
        Route::put('/{user}', [UserController::class, 'update'])->name('update');
        Route::delete('/{user}', [UserController::class, 'destroy'])->name('destroy');
    });

    // ==================== BACKUP ====================
    Route::get('/backup/download', [SuratController::class, 'backup'])->name('backup.download');
});

// ==================== DEVELOPMENT ONLY ROUTES ====================
if (app()->environment('local', 'development')) {
    Route::prefix('dev')->name('dev.')->middleware(['auth'])->group(function () {
        Route::get('/regenerate', [SuratController::class, 'regenerateAllNumbers'])->name('regenerate');
        Route::get('/test-export/{format}', function ($format) {
            $controller = app(SuratController::class);
            return $controller->export($format);
        })->name('test-export');
    });
}

// ==================== AUTHENTICATION ROUTES ====================
require __DIR__ . '/auth.php';

// ==================== FALLBACK ROUTE ====================
Route::fallback(function () {
    return redirect()->route('dashboard')->with('error', 'Halaman tidak ditemukan!');
});