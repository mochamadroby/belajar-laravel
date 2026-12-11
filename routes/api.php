<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ProductApiController;
use App\Http\Controllers\Api\CategoryApiController;

Route::get('/test', function () {
    return response()->json([
        'success' => true,
        'message' => 'REST API Laravel 12 PWI2 berhasil berjalan!',
    ], 200);
});

// Otomatis membuat 5 route (index, store, show, update, destroy)
Route::apiResource('products', ProductApiController::class);
Route::apiResource('categories', CategoryApiController::class);