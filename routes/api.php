<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

//Route::get('/user', function (Request $request) {
//    return $request->user();
//})->middleware('auth:sanctum');

Route::get('/auth/login', function (Request $request) { return view("welcome"); });
Route::get('/auth/logout', function (Request $request) { return view("welcome"); });
Route::get('/me', function (Request $request) { return view("welcome"); });

Route::get('/products', function (Request $request) { return view("welcome"); });
Route::get('/products/{id}', function (Request $request) { return view("welcome"); });
Route::get('/products', function (Request $request) { return view("welcome"); });
Route::get('/products/{id}', function (Request $request) { return view("welcome"); });

Route::get('/customers', function (Request $request) { return view("welcome"); });

Route::get('/orders', function (Request $request) { return view("welcome"); });
Route::get('/orders', function (Request $request) { return view("welcome"); });
Route::get('/orders/{id} ', function (Request $request) { return view("welcome"); });
Route::get('/orders/{id}/status ', function (Request $request) { return view("welcome"); });
