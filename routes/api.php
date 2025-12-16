<?php

use App\Http\Controllers\CustomerController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\OrderItemController;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::controller(CustomerController::class)->group(function () {
    Route::get('/customers', 'index');
    Route::post('/customers', 'store');
    Route::put('/customers/{id}', 'update');
    Route::delete('/customers/{id}', 'destroy');
});
Route::controller(OrderController::class)->group(function () {
    Route::get('/customers/{customerId}/orders', 'index');
    Route::post('/orders', 'store');
    Route::put('/orders/{order}', 'update');
    Route::delete('/orders/{order}', 'destroy');
});

Route::controller(OrderItemController::class)->group(function () {
    Route::post('/order-items', 'store');
    Route::put('/order-items/{orderItem}', 'update');
    Route::delete('/order-items/{orderItem}', 'destroy');
});
