<?php
use App\Http\Controllers\AssetController;
use Illuminate\Support\Facades\Route;

// Rute ini akan bisa diakses langsung tanpa /api
Route::get('/assets', [AssetController::class, 'index']);
Route::post('/assets', [AssetController::class, 'store']);