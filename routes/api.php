<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\StaffController;
use App\Http\Controllers\Api\NewsController;
use App\Http\Controllers\Api\ArticleController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// Staff Resource
Route::apiResource('staff', StaffController::class);

// News Resource
Route::apiResource('news', NewsController::class);

// Article Resource
Route::apiResource('articles', ArticleController::class);

