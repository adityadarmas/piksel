<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\LayananController;
use App\Http\Controllers\TeknisiController;
use App\Http\Controllers\TrackingController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\NotaController;

Route::get('/', function () {
    if (auth()->check()) {
        return match (auth()->user()->role) {
            'teknisi' => redirect()->route('teknisi.dashboard'),
            'layanan' => redirect()->route('layanan.dashboard'),
            default   => redirect()->route('tracking.index'),
        };
    }
    return redirect()->route('login');
});

Route::get('/tracking',      [TrackingController::class, 'index'])->name('tracking.index');
Route::post('/tracking/cek', [TrackingController::class, 'cek'])->name('tracking.cek');

Route::middleware('guest')->group(function () {
    Route::get('/login',  [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
});
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// Nota & label – diakses layanan & teknisi
Route::middleware('auth')->get('/nota/{servis}',  [NotaController::class, 'show'])->name('nota.show');
Route::middleware('auth')->get('/label/{servis}', [NotaController::class, 'showLabel'])->name('label.show');

Route::middleware(['auth', 'role:layanan'])->prefix('layanan')->name('layanan.')->group(function () {
    Route::get('/',                  [LayananController::class, 'dashboard'])->name('dashboard');
    Route::get('/tambah',            [LayananController::class, 'create'])->name('create');
    Route::post('/tambah',           [LayananController::class, 'store'])->name('store');
    Route::get('/{servis}',          [LayananController::class, 'show'])->name('show');
    Route::post('/{servis}/batal',   [LayananController::class, 'batalOrder'])->name('batal');
    Route::delete('/{servis}',       [LayananController::class, 'destroy'])->name('destroy');
});

Route::middleware(['auth', 'role:teknisi'])->prefix('teknisi')->name('teknisi.')->group(function () {
    Route::get('/',                        [TeknisiController::class, 'dashboard'])->name('dashboard');
    Route::get('/{servis}',                [TeknisiController::class, 'show'])->name('show');
    Route::post('/{servis}/update-status', [TeknisiController::class, 'updateStatus'])->name('updateStatus');
    Route::post('/{servis}/update-info',   [TeknisiController::class, 'updateInfo'])->name('updateInfo');
});

Route::middleware(['auth', 'role:teknisi'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/users',               [UserController::class, 'index'])->name('users.index');
    Route::get('/users/tambah',        [UserController::class, 'create'])->name('users.create');
    Route::post('/users/tambah',       [UserController::class, 'store'])->name('users.store');
    Route::get('/users/{user}/edit',   [UserController::class, 'edit'])->name('users.edit');
    Route::put('/users/{user}',        [UserController::class, 'update'])->name('users.update');
    Route::delete('/users/{user}',     [UserController::class, 'destroy'])->name('users.destroy');
});
