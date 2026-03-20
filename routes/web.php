<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\LayananController;
use App\Http\Controllers\TeknisiController;
use App\Http\Controllers\TrackingController;

// ── Public ──────────────────────────────────────────────────────────────────
Route::get('/', fn() => redirect()->route('tracking.index'));

Route::get('/tracking',        [TrackingController::class, 'index'])->name('tracking.index');
Route::post('/tracking/cek',   [TrackingController::class, 'cek'])->name('tracking.cek');

// ── Auth ─────────────────────────────────────────────────────────────────────
Route::middleware('guest')->group(function () {
    Route::get('/login',  [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// ── Layanan ──────────────────────────────────────────────────────────────────
Route::middleware(['auth', 'role:layanan'])->prefix('layanan')->name('layanan.')->group(function () {
    Route::get('/',              [LayananController::class, 'dashboard'])->name('dashboard');
    Route::get('/tambah',        [LayananController::class, 'create'])->name('create');
    Route::post('/tambah',       [LayananController::class, 'store'])->name('store');
    Route::get('/{servis}',      [LayananController::class, 'show'])->name('show');
    Route::delete('/{servis}',   [LayananController::class, 'destroy'])->name('destroy');
});

// ── Teknisi ───────────────────────────────────────────────────────────────────
Route::middleware(['auth', 'role:teknisi'])->prefix('teknisi')->name('teknisi.')->group(function () {
    Route::get('/',                          [TeknisiController::class, 'dashboard'])->name('dashboard');
    Route::get('/{servis}',                  [TeknisiController::class, 'show'])->name('show');
    Route::post('/{servis}/update-status',   [TeknisiController::class, 'updateStatus'])->name('updateStatus');
});
