<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\PasienController;
use App\Http\Controllers\Api\MedicationController;

Route::post('/register/perawat', [AuthController::class, 'registerPerawat']);
Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    
    Route::post('/perawat/pasiens', [PasienController::class, 'store']);
    Route::get('/perawat/pasiens', [PasienController::class, 'index']);

    Route::post('/pasien/medications', [MedicationController::class, 'store']);
    Route::get('/pasien/medications', [MedicationController::class, 'index']);
});
