<?php

use App\Http\Controllers\Api\CustomerApiController;
use App\Http\Controllers\Api\ProductApiController;
use App\Http\Controllers\Api\OrderApiController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;


Route::get('/ping', fn () => response()->json(['status' => 'API Working!']));

Route::apiResource('customers', CustomerApiController::class);
Route::apiResource('products', ProductApiController::class);

Route::apiResource('orders', OrderApiController::class)
    ->only(['index', 'store', 'show']);
    Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
