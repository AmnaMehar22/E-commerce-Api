<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\ProductImageController;
use App\Http\Controllers\Api\CartController;
use App\Http\Controllers\Api\OrderController;
use App\Http\Controllers\Api\WishlistController;
use App\Http\Controllers\Api\ReviewController;
use App\Http\Controllers\Api\CouponController;
use App\Http\Controllers\Api\DashboardController;

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {

    Route::post('/logout', [AuthController::class, 'logout']);

    Route::get('/user', [AuthController::class, 'user']);

    //Cart
    Route::post('/cart/add', [CartController::class, 'add']);

    Route::get('/cart', [CartController::class, 'index']);

    Route::put('/cart/items/{cartItem}', [CartController::class, 'update']);

    Route::delete('/cart/items/{cartItem}', [CartController::class, 'destroy']);

    //Orders
    Route::post('/checkout', [OrderController::class, 'checkout']);

    Route::get('/orders', [OrderController::class, 'index']);

    Route::get('/orders/{order}', [OrderController::class, 'show']);

    //Wishlist
    Route::post('/wishlist', [WishlistController::class, 'store']);

    Route::get('/wishlist', [WishlistController::class, 'index']);

    Route::delete('/wishlist/{product}', [WishlistController::class, 'destroy']);

    //Reviews
    Route::post('/reviews', [ReviewController::class, 'store']);

    Route::put('/reviews/{review}', [ReviewController::class, 'update']);

    Route::delete('/reviews/{review}', [ReviewController::class, 'destroy']);

});

Route::middleware(['auth:sanctum', 'admin'])->get('/admin-test', function () {
    return response()->json([
        'message' => 'Welcome Admin'
    ]);
});

Route::middleware(['auth:sanctum', 'admin'])->group(function () {

    //Categories
    Route::post('/categories', [CategoryController::class, 'store']);

    Route::put('/categories/{category}', [CategoryController::class, 'update']);

    Route::delete('/categories/{category}', [CategoryController::class, 'destroy']);

    //Products
    Route::post('/products', [ProductController::class, 'store']);

    Route::put('/products/{product}', [ProductController::class, 'update']);

    Route::delete('/products/{product}', [ProductController::class, 'destroy']);

    //Products Images
    Route::post('/products/{product}/images', [ProductImageController::class, 'store']);

    Route::delete('/product-images/{productImage}', [ProductImageController::class, 'destroy']);

    //Admin Order Management
    Route::get( '/admin/orders', [OrderController::class, 'adminIndex']);

    Route::get('/admin/orders/{order}', [OrderController::class, 'adminShow']);

    Route::put('/admin/orders/{order}/status', [OrderController::class, 'updateStatus']);

    //Coupons
    Route::get('/coupons', [CouponController::class, 'index']);

    Route::post('/coupons', [CouponController::class, 'store']);

    Route::put('/coupons/{coupon}', [CouponController::class, 'update']);

    Route::delete('/coupons/{coupon}', [CouponController::class, 'destroy']);

    //Dashboard
    Route::get('/admin/dashboard', [DashboardController::class, 'index']);

});

//Categories
Route::get('/categories', [CategoryController::class, 'index']);

Route::get('/categories/{category}', [CategoryController::class, 'show']);

//Products
Route::get('/products', [ProductController::class, 'index']);

Route::get('/products/{product}', [ProductController::class, 'show']);

//Products Images
Route::get(
    '/products/{product}/images',
    [ProductImageController::class, 'index']
);

//Reviews
Route::get(
    '/products/{product}/reviews',
    [ReviewController::class, 'productReviews']
);

