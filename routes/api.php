<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\PostController;

Route::prefix('auth')->group(function () {
    Route::post('register', [AuthController::class,'register']);
    Route::post('login',    [AuthController::class,'login']);
});

Route::middleware('auth:api')->group(function () {
    Route::get('auth/me',       [AuthController::class,'me']);
    Route::post('auth/logout',  [AuthController::class,'logout']);
    Route::post('auth/refresh', [AuthController::class,'refresh']);

    Route::apiResource('users', UserController::class)->only(['index','show','update','destroy']);
    Route::apiResource('posts', PostController::class);
});
