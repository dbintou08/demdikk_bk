<?php

use App\Http\Controllers\Web\AdminAuthController;
use App\Http\Controllers\Web\AdminCaissierController;
use App\Http\Controllers\Web\AdminColisController;
use App\Http\Controllers\Web\AdminDashboardController;
use App\Http\Controllers\Web\TrackingController;
use Illuminate\Support\Facades\Route;

// Page suivi public (sans authentification)
Route::get('/', fn() => redirect()->route('tracking.index'));
Route::get('/suivi', [TrackingController::class, 'index'])->name('tracking.index');

// Auth admin
Route::get('/admin/login',  [AdminAuthController::class, 'showLogin'])->name('admin.login');
Route::post('/admin/login', [AdminAuthController::class, 'login'])->name('admin.login.post');

// Routes admin protégées
Route::middleware(['auth', 'verified'])->prefix('admin')->name('admin.')->group(function () {

    Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');

    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

    // Caissiers
    Route::get('/caissiers',              [AdminCaissierController::class, 'index'])->name('caissiers.index');
    Route::get('/caissiers/nouveau',      [AdminCaissierController::class, 'create'])->name('caissiers.create');
    Route::post('/caissiers',             [AdminCaissierController::class, 'store'])->name('caissiers.store');
    Route::patch('/caissiers/{caissier}/toggle',  [AdminCaissierController::class, 'toggle'])->name('caissiers.toggle');
    Route::delete('/caissiers/{caissier}', [AdminCaissierController::class, 'destroy'])->name('caissiers.destroy');
    // Colis
    Route::get('/colis',                          [AdminColisController::class, 'index']) ->name('colis.index');
    Route::get('/colis/{parcel}',                 [AdminColisController::class, 'show'])  ->name('colis.show');
    Route::patch('/colis/{parcel}/ship',          [AdminColisController::class, 'ship'])  ->name('colis.ship');
    Route::patch('/colis/{parcel}/receive',       [AdminColisController::class, 'receive'])->name('colis.receive');
});