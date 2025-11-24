<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ComputerController;
use App\Models\Computer;


Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('categories/active', [CategoryController::class, 'activeWithComputers']);

Route::apiResource('computers', App\Http\Controllers\ComputerController::class);
Route::apiResource('categories', App\Http\Controllers\CategoryController::class);

