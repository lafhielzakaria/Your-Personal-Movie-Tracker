<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\BookController;
use App\Http\Controllers\BookController as ControllersBookController;

Route::get('/', function () {
    return view('welcome');
});

Route::apiResource('categories', CategoryController::class);
Route::apiResource('books', ControllersBookController::class);


Route::get('categories/{category}/books',
    [CategoryController::class, 'books']);


