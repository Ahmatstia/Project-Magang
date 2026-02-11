<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\SuratController;
use App\Http\Controllers\ReportController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Redirect root ke dashboard
Route::get('/', function () {
    return redirect()->route('dashboard');
})->name('home');

// Semua route yang memerlukan authentication
Route::middleware(['auth'])->group(function () {

    // ==================== DASHBOARD ====================
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // ==================== SURAT CRUD ====================
    // Resource controller untuk semua operasi CRUD surat
    Route::resource('surat', SuratController::class);

    // API Endpoint untuk mendapatkan counter surat berikutnya
    Route::post('/surat/counter', [SuratController::class, 'getCounter'])->name('surat.counter');

    // ==================== EXPORT ====================
    // Export data surat ke berbagai format
    Route::prefix('export')->name('export.')->group(function () {
        Route::get('/excel', [SuratController::class, 'export'])->defaults('format', 'excel')->name('excel');
        Route::get('/pdf', [SuratController::class, 'export'])->defaults('format', 'pdf')->name('pdf');
        Route::get('/csv', [SuratController::class, 'export'])->defaults('format', 'csv')->name('csv');
    });

    // ==================== REPORT & STATISTIK ====================
    Route::prefix('report')->name('report.')->group(function () {
        Route::get('/', [ReportController::class, 'index'])->name('index');
        Route::get('/monthly', [ReportController::class, 'monthly'])->name('monthly');
        Route::get('/klasifikasi', [ReportController::class, 'klasifikasi'])->name('klasifikasi');
    });

    // ==================== BACKUP ====================
    Route::get('/backup/download', [SuratController::class, 'backup'])->name('backup.download');
});

// ==================== DEVELOPMENT ONLY ROUTES ====================
// Route khusus untuk development - HAPUS jika di production!
if (app()->environment('local', 'development')) {
    Route::prefix('dev')->name('dev.')->middleware(['auth'])->group(function () {
        // Regenerate semua nomor surat (untuk migrasi data)
        Route::get('/regenerate', [SuratController::class, 'regenerateAllNumbers'])->name('regenerate');

        // Test export (untuk debugging)
        Route::get('/test-export/{format}', function ($format) {
            $controller = app(SuratController::class);
            return $controller->export($format);
        })->name('test-export');
    });
}

// ==================== AUTHENTICATION ROUTES ====================
// Route untuk login, register, forgot password, dll
// File ini di-generate otomatis oleh Laravel Breeze/Jetstream
require __DIR__ . '/auth.php';

// ==================== FALLBACK ROUTE ====================
// Route ini akan dijalankan jika tidak ada route yang cocok
Route::fallback(function () {
    return redirect()->route('dashboard')->with('error', 'Halaman tidak ditemukan!');
});
