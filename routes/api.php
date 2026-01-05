<?php
//
//use Illuminate\Support\Facades\Route;
//use App\Http\Controllers\Api\AuthController;
//use App\Http\Controllers\Api\CartController;
//use App\Http\Controllers\Api\OrderController;
//use App\Http\Controllers\Api\ProductController;
//use App\Http\Controllers\Api\CheckoutController;
//
//
//Route::middleware('auth:sanctum')->get('/products', [ProductController::class, 'index']);
//
//
//Route::post('/register', [AuthController::class, 'register']);
//Route::post('/login', [AuthController::class, 'login']);
//
//Route::middleware('auth:sanctum')->group(function () {
//    Route::post('/cart', [CartController::class, 'add']);
//    Route::get('/cart', [CartController::class, 'index']);
//});
//Route::middleware('auth:sanctum')->group(function () {
//    Route::post('/order', [OrderController::class, 'placeOrder']);
//    Route::get('/orders', [OrderController::class, 'myOrders']);
//});
//
//Route::middleware('auth:sanctum')->get('/products', [ProductController::class, 'index']);
//
//Route::post('/checkout', [CheckoutController::class, 'checkout'])->middleware('auth:sanctum');
//
//
//Route::middleware('auth:sanctum')->group(function () {
//    Route::post('/orders', [OrderController::class, 'store']);
//    Route::get('/orders', [OrderController::class, 'index']);
//    Route::get('/orders/{order}', [OrderController::class, 'show']);
//});


use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CartController;
use App\Http\Controllers\Api\OrderController;
use App\Http\Controllers\Api\ProductController;

// Public routes
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Products (public or auth, در اینجا auth گذاشته‌ایم)
Route::middleware('auth:sanctum')->get('/products', [ProductController::class, 'index']);

// Protected routes (require auth:sanctum)
Route::middleware('auth:sanctum')->group(function () {

    // Cart routes
    Route::post('/cart', [CartController::class, 'add']);
    Route::get('/cart', [CartController::class, 'index']);

    // Orders routes
    Route::post('/orders', [OrderController::class, 'placeOrder']);        // ثبت سفارش از cart یا JSON
    Route::post('/checkout', [OrderController::class, 'checkout']);        // ثبت نهایی و کاهش stock
    Route::get('/orders', [OrderController::class, 'index']);              // لیست سفارش‌ها
    Route::get('/orders/{order}', [OrderController::class, 'show']);       // نمایش جزئیات سفارش
    Route::patch('/orders/{order}/status', [OrderController::class, 'updateStatus']); // تغییر وضعیت سفارش
});
