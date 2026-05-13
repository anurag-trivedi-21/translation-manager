<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\LocaleController;
use App\Http\Controllers\Api\TagController;
use App\Http\Controllers\Api\TranslationController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

// Public routes
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Public export endpoint (no auth required for frontend consumption)
Route::get('/translations/export', [TranslationController::class, 'export']);

Route::middleware('auth:sanctum')->group(function () {
    // Auth routes
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/user', [AuthController::class, 'user']);

    // Translation routes
    Route::apiResource('translations', TranslationController::class);
    Route::get('/translations/search/key', [TranslationController::class, 'searchByKey']);
    Route::get('/translations/search/value', [TranslationController::class, 'searchByValue']);
    Route::post('/translations/filter/tags', [TranslationController::class, 'filterByTags']);

    // Locale routes
    Route::apiResource('locales', LocaleController::class);
    Route::get('/locales/active/list', [LocaleController::class, 'active']);

    // Tag routes
    Route::apiResource('tags', TagController::class);
});
