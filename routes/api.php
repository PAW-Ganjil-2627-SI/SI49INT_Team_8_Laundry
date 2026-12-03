<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CustomerController;
use App\Http\Controllers\Api\MachineController;
use App\Http\Controllers\Api\MaterialController;
use App\Http\Controllers\Api\ServiceController;
use Illuminate\Support\Facades\Route;

// All URLs here start with /api (for example GET /api/machines)

// Public: get a token
Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:10,1');

// Gate 1: valid Bearer token and an active account
Route::middleware(['api.auth', 'active'])->group(function () {

    Route::get('/me', [AuthController::class, 'me']);
    Route::post('/logout', [AuthController::class, 'logout']);

    // Gate 2a: admin and staff
    Route::middleware('role:admin,staff')->group(function () {
        Route::get('/machines', [MachineController::class, 'index']);
        Route::get('/machines/{machine}', [MachineController::class, 'show']);
        Route::put('/machines/{machine}', [MachineController::class, 'update']);

        Route::get('/services', [ServiceController::class, 'index']);
        Route::get('/services/{service}', [ServiceController::class, 'show']);

        Route::get('/materials', [MaterialController::class, 'index']);
        Route::get('/materials/{material}', [MaterialController::class, 'show']);
        Route::put('/materials/{material}', [MaterialController::class, 'update']);

        Route::get('/customers', [CustomerController::class, 'index']);
        Route::get('/customers/{customer}', [CustomerController::class, 'show']);
        Route::post('/customers', [CustomerController::class, 'store']);
        Route::put('/customers/{customer}', [CustomerController::class, 'update']);
    });

    // Gate 2b: admin only
    Route::middleware('role:admin')->group(function () {
        Route::post('/machines', [MachineController::class, 'store']);
        Route::delete('/machines/{machine}', [MachineController::class, 'destroy']);

        Route::post('/services', [ServiceController::class, 'store']);
        Route::put('/services/{service}', [ServiceController::class, 'update']);
        Route::delete('/services/{service}', [ServiceController::class, 'destroy']);

        Route::post('/materials', [MaterialController::class, 'store']);
        Route::delete('/materials/{material}', [MaterialController::class, 'destroy']);

        Route::delete('/customers/{customer}', [CustomerController::class, 'destroy']);
    });
});
