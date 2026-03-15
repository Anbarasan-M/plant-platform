<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\API\Public\CategoryController;
use App\Http\Controllers\API\Public\ProductController;

Route::get('/test', function () {
    return response()->json([
        'message' => 'API working'
    ]);
});

//CategoryController
Route::get('/categories', [CategoryController::class, 'index']);

//ProductController
Route::get('/products', [ProductController::class,'index']);
Route::get('/products/{id}', [ProductController::class,'show']);