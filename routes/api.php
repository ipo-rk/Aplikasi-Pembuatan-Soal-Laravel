<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\BankSoalController;
use App\Http\Controllers\Api\GeneratorController;
use App\Http\Controllers\Api\HistoryController;
use App\Http\Controllers\Api\NotificationController;
use App\Http\Controllers\Api\ProfileController;
use App\Http\Controllers\Api\SettingsController;
use Illuminate\Support\Facades\Route;

/*
|──────────────────────────────────────────────────────────────────────────────
| SoalAI API Routes — Laravel 12
| Base URL: /api/
| Auth: Laravel Sanctum (Bearer Token)
|──────────────────────────────────────────────────────────────────────────────
*/

// ── PUBLIC: Autentikasi ──────────────────────────────────────────────────────
Route::prefix('auth')->name('auth.')->group(function () {
    Route::post('login', [AuthController::class, 'login'])->name('login');
    Route::post('register', [AuthController::class, 'register'])->name('register');
    Route::post('forgot-password', [AuthController::class, 'forgotPassword'])->name('forgot-password');
});

// ── PROTECTED: Semua route butuh token Sanctum ───────────────────────────────
Route::middleware('auth:sanctum')->group(function () {

    // Autentikasi (logout, profil sesi)
    Route::prefix('auth')->name('auth.')->group(function () {
        Route::get('me', [AuthController::class, 'me'])->name('me');
        Route::post('logout', [AuthController::class, 'logout'])->name('logout');
        Route::post('logout-all', [AuthController::class, 'logoutAll'])->name('logout-all');
        Route::post('change-password', [AuthController::class, 'changePassword'])->name('change-password');
    });

    // Generator Soal
    Route::prefix('generator')->name('generator.')->group(function () {
        Route::post('generate', [GeneratorController::class, 'generate'])->name('generate');
        Route::post('regenerate', [GeneratorController::class, 'regenerate'])->name('regenerate');
    });

    // Bank Soal
    Route::prefix('bank-soal')->name('bank-soal.')->group(function () {
        Route::get('/', [BankSoalController::class, 'index'])->name('index');
        Route::post('/', [BankSoalController::class, 'store'])->name('store');
        Route::get('/export', [BankSoalController::class, 'export'])->name('export');
        Route::post('/bulk', [BankSoalController::class, 'bulkStore'])->name('bulk-store');
        Route::delete('/all', [BankSoalController::class, 'destroyAll'])->name('destroy-all');
        Route::get('/{bankSoal}', [BankSoalController::class, 'show'])->name('show');
        Route::put('/{bankSoal}', [BankSoalController::class, 'update'])->name('update');
        Route::delete('/{bankSoal}', [BankSoalController::class, 'destroy'])->name('destroy');
    });

    // Riwayat Generate
    Route::prefix('history')->name('history.')->group(function () {
        Route::get('/', [HistoryController::class, 'index'])->name('index');
        Route::delete('/all', [HistoryController::class, 'destroyAll'])->name('destroy-all');
        Route::get('/{history}', [HistoryController::class, 'show'])->name('show');
        Route::delete('/{history}', [HistoryController::class, 'destroy'])->name('destroy');
    });

    // Profil
    Route::prefix('profile')->name('profile.')->group(function () {
        Route::get('/', [ProfileController::class, 'show'])->name('show');
        Route::put('/', [ProfileController::class, 'update'])->name('update');
        Route::get('/stats', [ProfileController::class, 'stats'])->name('stats');
    });

    // Pengaturan
    Route::prefix('settings')->name('settings.')->group(function () {
        Route::get('/', [SettingsController::class, 'show'])->name('show');
        Route::put('/', [SettingsController::class, 'update'])->name('update');
        Route::post('/reset', [SettingsController::class, 'reset'])->name('reset');
    });

    // Notifikasi
    Route::prefix('notifications')->name('notifications.')->group(function () {
        Route::get('/', [NotificationController::class, 'index'])->name('index');
        Route::post('/mark-all-read', [NotificationController::class, 'markAllRead'])->name('mark-all-read');
        Route::delete('/clear', [NotificationController::class, 'clear'])->name('clear');
        Route::patch('/{notification}/read', [NotificationController::class, 'markRead'])->name('mark-read');
    });
});