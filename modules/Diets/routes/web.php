<?php

use Illuminate\Support\Facades\Route;
use Modules\Diets\App\Controllers\Admin\{DietController, DietScheduleController, DietTypeController};
use Modules\Diets\App\Controllers\Public\DietController as PublicDietController;

Route::prefix('admin/diets')->as('admin.diets.')->middleware(['web', 'dashboard', 'module:diets'])->group(function () {

    Route::controller(DietController::class)->group(function () {
        Route::get('/', 'index')->name('index');
        Route::post('/', 'store')->name('store');
        Route::get('{diet}', 'show')->name('show');
        Route::patch('{diet}', 'update')->name('update');
        Route::delete('{diet}', 'delete')->name('delete');
    });

    Route::prefix('{diet}/types')->as('types.')->controller(DietTypeController::class)->group(function () {
        Route::post('/', 'store')->name('store');
        Route::patch('{type}', 'update')->name('update');
        Route::delete('{type}', 'delete')->name('delete');
    });

    Route::prefix('{diet}/types/{type}/schedules')->as('types.schedules.')->controller(DietScheduleController::class)->group(function () {
        Route::get('{week}/{day}', 'show')->name('show');
        Route::patch('/products', 'updateProducts')->name('products.update');
    });
});

Route::get('/diets', [PublicDietController::class, 'index'])->name('diets.index');
Route::get('/diets/prices', [PublicDietController::class, 'prices'])->name('diets.prices');
