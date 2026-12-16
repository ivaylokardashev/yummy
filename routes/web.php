<?php

use App\Http\Controllers\RecipeController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/recipes');

/*
 * The protected routes are registered first so that `recipes/create`
 * is not captured by the public `recipes/{recipe}` route.
 */
Route::middleware('auth')->group(function () {
    Route::resource('recipes', RecipeController::class)->except(['index', 'show']);
});

Route::resource('recipes', RecipeController::class)->only(['index', 'show']);
