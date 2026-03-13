<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\MovieController;
use App\Http\Controllers\Api\MovieListController;
use Illuminate\Support\Facades\Route;

// Authentication routes
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Protected routes
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/user', [AuthController::class, 'user']);
    
    // Movie routes
    Route::apiResource('movies', MovieController::class);
    
    // List routes
    Route::apiResource('lists', MovieListController::class);
    Route::post('/lists/{list}/movies', [MovieListController::class, 'addMovies']);
});
