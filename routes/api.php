<?php

use App\Http\Controllers\AssetController;
use Illuminate\Support\Facades\Route;

// Rute ini tetap bisa diakses publik (untuk melihat data saja)
Route::get('/assets', [AssetController::class, 'index']);

// Rute ini diproteksi (Hanya user yang punya token yang bisa akses)
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/assets', [AssetController::class, 'store']);
    Route::put('/assets/{id}', [AssetController::class, 'update']);
    Route::delete('/assets/{id}', [AssetController::class, 'destroy']);
});