<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;

Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {

    Route::get('/me', [AuthController::class, 'me']);

    Route::post('/logout', [AuthController::class, 'logout']);

    Route::get('/user/dashboard', function () {
        return ['message' => 'User Dashboard'];
    })->middleware('role:user');

    Route::get('/admin/dashboard', function () {
        return ['message' => 'Admin Dashboard'];
    })->middleware('role:admin');

});