<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;

use App\Http\Controllers\Api\ServiceController;
use App\Http\Controllers\Api\SettingController;
use App\Http\Controllers\Api\ReviewController;
use App\Http\Controllers\Api\OurProController;
use App\Http\Controllers\FaqController;
use App\Http\Controllers\BlogController;


Route::post('/login', [AuthController::class, 'login']);


Route::middleware('auth:api')->group(function () {
    Route::get('/me', [AuthController::class, 'me']);
    Route::post('/logout', [AuthController::class, 'logout']);

    Route::apiResource('services', ServiceController::class);
    Route::get('/settings', [SettingController::class, 'index']);
    Route::post('/settings/save', [SettingController::class, 'save']);

    Route::apiResource('reviews', ReviewController::class);
    Route::apiResource('features', OurProController::class);
    Route::apiResource('faqs', FaqController::class);
    Route::apiResource('blogs', BlogController::class);
});


Route::prefix('user')->group(function () {

    Route::apiResource('services', ServiceController::class)->only(['index', 'show']);

    Route::get('/settings', [SettingController::class, 'index']);

    Route::apiResource('reviews', ReviewController::class)->only(['index', 'show']);

    Route::apiResource('features', OurProController::class)->only(['index', 'show']);

    Route::apiResource('faqs', FaqController::class)->only(['index', 'show']);

    Route::apiResource('blogs', BlogController::class)
    ->only(['index', 'show']);

});
