<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

// Root → redirect ke login atau dashboard
Route::get('/', fn() => redirect()->route('login'))->name('home');

// ── Guest ──────────────────────────────────────────────────────────────────
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'index'])->name('login');
    Route::get('/register', [RegisterController::class, 'index'])->name('register');
});

// ── Dashboard (no server-side auth — proteksi dilakukan app.js via token) ──
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
Route::post('/logout', [DashboardController::class, 'logout'])->name('logout');

// Health check
Route::get('/health', fn() => response()->json(['status' => 'ok']))->name('health');