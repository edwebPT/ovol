<?php

use App\Http\Controllers\CartController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/', function () {
        return view('auth.login');
    });
});

Route::get('/shop', function () {
    return view('shop');
})->name('shop');
Route::get('/product/{id}', function ($id) {
    return view('product',  compact('id'));
});
Route::get('/orders', function () {
    return view('orders');
})->name('orders');
Route::get('/order/{id}', function ($id) {
    return view('order',  compact('id'));
});

Route::post('/cart/add/{id}', [CartController::class, 'add']);
Route::get('/cart', [CartController::class, 'index']);
Route::post('/cart/remove/{id}', [CartController::class, 'remove']);
