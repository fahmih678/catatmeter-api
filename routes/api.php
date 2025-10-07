<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CustomerController;
use App\Http\Controllers\Api\MeterRecordController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::prefix('v1')->group(function () {
    Route::post('/login', [AuthController::class, 'login']);

    Route::middleware('auth:sanctum')->group(function () {
        Route::get('/customers', [CustomerController::class, 'index']);
        Route::get('/records', [MeterRecordController::class, 'index']);
        Route::post('/records', [MeterRecordController::class, 'store']);
        Route::post('/logout', [AuthController::class, 'logout']);
    });
});

Route::post('/records/upload', [MeterRecordController::class, 'upload'])
    ->middleware('auth:sanctum');
