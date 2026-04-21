<?php

use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\CustomersController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api;

Route::get('/', function (Request $request) { return view("welcome"); });

Route::post('/auth/register', [AuthController::class, 'register'] );
Route::post('/auth/login', [AuthController::class, 'login'] );
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/auth/logout', [AuthController::class, 'logout']);
    Route::get('/me', fn (Request $request) => $request->user());
});

Route::middleware(['auth:sanctum', 'role:admin'])->group(function () {

    Route::post('/products', function (Request $request) { return view("welcome"); });
    Route::patch('/products/{id}', function (Request $request) { return view("welcome"); });

    Route::get('/customers', [ CustomersController::class, 'list'] );

    Route::get('/orders/patch/status ', function (Request $request) { return view("welcome"); });
});

Route::middleware(['auth:sanctum', 'role:admin,client'])->group(function () {
    Route::get('/test', function () {
        echo "test in client";
    });
    Route::get('/products', function (Request $request) { return view("welcome"); });
    Route::get('/products/{id}', function (Request $request) { return view("welcome"); });

    Route::get('/orders', function (Request $request) { return view("welcome"); });
    Route::post('/orders', function (Request $request) { return view("welcome"); });
    Route::get('/orders/{id} ', function (Request $request) { return view("welcome"); });
});

