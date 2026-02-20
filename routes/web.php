<?php
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\OrderController;
use Illuminate\Support\Facades\Route;

// Auth Routes
Route::get('/register',  [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::get('/login',     [AuthController::class, 'showLogin'])->name('login');
Route::post('/login',    [AuthController::class, 'login']);
Route::post('/logout',   [AuthController::class, 'logout'])->name('logout');

// Protected Routes
Route::middleware(['auth'])->group(function () {
    Route::get('/', fn() => redirect()->route('dashboard'));
    Route::get('/dashboard', fn() => view('dashboard'))->name('dashboard');
    Route::resource('customers', CustomerController::class);
    Route::resource('products',  ProductController::class);
    Route::resource('orders',    OrderController::class)
        ->only(['index','create','store','show']);
        
});
// TEMPORARY TEST - add at bottom of web.php
Route::prefix('api')->group(function () {
    Route::apiResource('customers', \App\Http\Controllers\Api\CustomerApiController::class);
    Route::apiResource('products',  \App\Http\Controllers\Api\ProductApiController::class);
    Route::apiResource('orders',    \App\Http\Controllers\Api\OrderApiController::class)
        ->only(['index', 'store', 'show']);
});