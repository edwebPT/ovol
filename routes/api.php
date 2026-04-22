<?php

use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\CustomersController;
use App\Http\Controllers\ProductsController;
use App\Http\Controllers\OrderController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api;

Route::prefix('v1')->group(function () {

    Route::post('/auth/register', [AuthController::class, 'register']);
    Route::post('/auth/login', [AuthController::class, 'login']);
    Route::middleware('auth:sanctum')->group(function () {
        Route::post('/auth/logout', [AuthController::class, 'logout']);
        Route::get('/me', fn(Request $request) => $request->user());
    });

    Route::middleware(['auth:sanctum', 'role:admin'])->group(function () {

        Route::post('/products', [ProductsController::class, 'store']);
        Route::patch('/products/{id}', [ProductsController::class, 'update']);

        Route::get('/customers', [CustomersController::class, 'list']);

        Route::patch('/orders/{id}/status ', [OrderController::class, 'updateStatus']);
    });

    Route::middleware(['auth:sanctum', 'role:admin,client'])->group(function () {

        Route::get('/products', [ProductsController::class, 'list']);
        Route::get('/products/{id}', [ProductsController::class, 'show']);

        Route::get('/orders', [OrderController::class, 'list']);
        Route::post('/orders', [OrderController::class, 'store']);
        Route::get('/orders/{id} ', [OrderController::class, 'show']);
    });
});
