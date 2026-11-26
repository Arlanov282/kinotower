<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\CategoryFilmController;
use App\Http\Controllers\Admin\CountryController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\FilmController;
use Illuminate\Support\Facades\Route;

// Проверочный маршрут (http://127.0.0.1:8000/admin/hello)
Route::get('/hello', function () {
    return 'Hello Admin';
});

// Вход — только для гостей
Route::middleware('guest:admin')->group(function () {
    Route::get('/login', [AuthController::class, 'index'])->name('admin.login');
    Route::post('/login', [AuthController::class, 'login'])->name('admin.login.submit');
});

// Админка — только для авторизованных админов
Route::middleware('auth:admin')->name('admin.')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Страны и жанры (show не используется)
    Route::resource('countries', CountryController::class)->except(['show']);
    Route::resource('categories', CategoryController::class)->except(['show']);

    // Фильмы и жанры фильма
    Route::resource('films', FilmController::class);
    Route::resource('films.categories', CategoryFilmController::class)->only(['index', 'create', 'store', 'destroy']);
});
