<?php

use App\Http\Controllers\Api\OrderController;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\ShopSettingController;
use App\Http\Controllers\Api\ThemeController;
use App\Http\Controllers\Api\VitrineController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/vitrine', VitrineController::class);
Route::get('/theme', ThemeController::class);
Route::get('/shop-setting', ShopSettingController::class);
Route::post('/orders', [OrderController::class, 'store'])->middleware('throttle:30,1');
Route::get('/products', [ProductController::class, 'index']);
Route::get('/products/{slug}', [ProductController::class, 'show']);
