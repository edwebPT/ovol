<?php

use App\Http\Controllers\Auth\AuthController;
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


Route::get('/products', function (Request $request) { return view("welcome"); });
Route::get('/products/{id}', function (Request $request) { return view("welcome"); });
Route::get('/products', function (Request $request) { return view("welcome"); });
Route::get('/products/{id}', function (Request $request) { return view("welcome"); });

Route::get('/customers', function (Request $request) { return view("welcome"); });

Route::get('/orders', function (Request $request) { return view("welcome"); });
Route::get('/orders', function (Request $request) { return view("welcome"); });
Route::get('/orders/{id} ', function (Request $request) { return view("welcome"); });
Route::get('/orders/{id}/status ', function (Request $request) { return view("welcome"); });
