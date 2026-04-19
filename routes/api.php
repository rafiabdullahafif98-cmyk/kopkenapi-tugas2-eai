<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\AuthController;


Route::post('register', [AuthController::class, 'register']);
Route::post('login', [AuthController::class, 'login']);
Route::put('update-profile', [AuthController::class, 'updateProfile']);
Route::put('change-password', [AuthController::class, 'changePassword']);

Route::middleware('auth:api')->group(function () {
    
    Route::apiResource('products', ProductController::class);
    
});