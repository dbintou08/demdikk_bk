<?php
use App\Http\Controllers\Api\ParcelController;

// Route publique de suivi (sans token)
Route::get('/track/{tracking_number}', [ParcelController::class, 'track']);

Route::middleware('auth:sanctum')->group(function () {

    // Auth
    Route::post('/logout',          [AuthController::class, 'logout']);
    Route::post('/select-agency',   [AuthController::class, 'selectAgency']);
    Route::get('/me',               [AuthController::class, 'me']);
    Route::post('/change-password', [AuthController::class, 'changePassword']);

    // Routes caissier (agence obligatoire)
    Route::middleware('caissier')->group(function () {
        Route::get('/parcels',          [ParcelController::class, 'index']);
        Route::post('/parcels',         [ParcelController::class, 'store']);
        Route::get('/parcels/stats',    [ParcelController::class, 'stats']);
        Route::get('/parcels/{tracking_number}', [ParcelController::class, 'show']);
        Route::post('/parcels/ship',    [ParcelController::class, 'ship']);
        Route::post('/parcels/receive', [ParcelController::class, 'receive']);
    });

    // Routes admin
    Route::middleware('admin')->group(function () {
        // -- étape 7 --
    });
});