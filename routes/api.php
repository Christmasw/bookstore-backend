<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ContactController;

// login web route
Route::post('/register',[AuthController::class, 'register']);
Route::post('/login',[AuthController::class, 'login']);

// Guest access
// Categories
Route::get('/categories',[CategoryController::class, 'index']);
Route::get('/categories/{id}',[CategoryController::class, 'show']);
//Book
Route::get('/books',[BookController::class, 'index']);
Route::get('/books/{id}',[BookController::class, 'show']);

// user access
Route::middleware('auth:sanctum')->group(function () {
    // user logout
    Route::post('/logout',[AuthController::class, 'logout']);
    
    // checkout
    Route::post('/checkout',[OrderController::class,'checkout']);
    
    // list user orders
    Route::get('/my-orders',[OrderController::class,'myOrders']);

    // send message
    Route::post('/contacts',[ContactController::class,'store']);
});

// admin access
Route::middleware(['auth:sanctum','admin'])->group(function () {
    // Category
    Route::post('/categories',[CategoryController::class, 'store']);
    Route::put('/categories/{id}',[CategoryController::class, 'update']);
    Route::delete('/categories/{id}',[CategoryController::class, 'destroy']);

    // Book
    Route::post('/books',[BookController::class, 'store']);
    Route::put('/books/{id}',[BookController::class, 'update']);
    Route::delete('/books/{id}',[BookController::class, 'destroy']);

    // List Order
    Route::get('/orders',[OrderController::class,'index']);

    // Update Status Order
    Route::put('/orders/{id}',[OrderController::class,'updateStatus']);

    // show all message
    Route::get('/contacts',[ContactController::class,'index']);
});