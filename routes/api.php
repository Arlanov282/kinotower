<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\CountryController;
use App\Http\Controllers\Api\FilmController;
use App\Http\Controllers\Api\GenderController;
use App\Http\Controllers\Api\RatingController;
use App\Http\Controllers\Api\ReviewController;
use App\Http\Controllers\Api\UserController;
use Illuminate\Support\Facades\Route;

/*
| REST API kinotower. Все адреса начинаются с /api/v1
| (префикс /api добавляет сам Laravel в bootstrap/app.php).
*/

Route::prefix('v1')->group(function () {

    // ---------- Открытые эндпоинты ----------
    Route::get('films', [FilmController::class, 'index']);
    Route::get('films/{id}', [FilmController::class, 'show']);
    Route::get('films/{id}/reviews', [FilmController::class, 'reviews']);

    Route::get('categories', [CategoryController::class, 'index']);
    Route::get('countries', [CountryController::class, 'index']);
    Route::get('genders', [GenderController::class, 'index']);

    Route::post('auth/signup', [AuthController::class, 'signup']);
    Route::post('auth/signin', [AuthController::class, 'signin']);

    // ---------- Закрытые эндпоинты (Bearer токен) ----------
    Route::middleware('auth:sanctum')->group(function () {
        Route::post('auth/signout', [AuthController::class, 'signout']);

        Route::get('users/{id}', [UserController::class, 'show']);
        Route::put('users', [UserController::class, 'update']);
        Route::delete('users', [UserController::class, 'destroy']);

        Route::get('users/{userId}/reviews', [ReviewController::class, 'index']);
        Route::post('users/{userId}/reviews', [ReviewController::class, 'store']);
        Route::delete('users/{userId}/reviews/{id}', [ReviewController::class, 'destroy']);

        Route::get('users/{userId}/ratings', [RatingController::class, 'index']);
        Route::post('users/{userId}/ratings', [RatingController::class, 'store']);
        Route::delete('users/{userId}/ratings/{id}', [RatingController::class, 'destroy']);
    });
});
