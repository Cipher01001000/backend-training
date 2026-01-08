<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DisbursementController;
use App\Http\Controllers\DisbursementPresetController;
use App\Http\Controllers\UserController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::prefix('auth')->group(function () {
    Route::post('register', [AuthController::class, 'register']);
    Route::post('login', [AuthController::class, 'login']);
    Route::get('test', function () {
            return 'test';
        });

    Route::middleware('auth:sanctum')->group(function () {
        Route::post('logout', [AuthController::class, 'logout']);
    });
});

Route::middleware('auth:sanctum')->group(function () {
    Route::apiResource('users', UserController::class);
    Route::apiResource('disbursements', DisbursementController::class);
    Route::apiResource('disbursement-presets', DisbursementPresetController::class);
});
