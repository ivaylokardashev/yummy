<?php

use App\Http\Controllers\Admin\RecipeController as AdminRecipeController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Admin\UserRoleController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\FavoriteController;
use App\Http\Controllers\RecipeController;
use App\Http\Controllers\RecipeRatingController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/recipes');

/*
 * The protected routes are registered first so that `recipes/create`
 * is not captured by the public `recipes/{recipe}` route.
 */
Route::middleware('auth')->group(function () {
    Route::resource('recipes', RecipeController::class)->except(['index', 'show']);

    Route::get('recipes/{recipe}/rate', [RecipeRatingController::class, 'create'])->name('recipes.rate');
    Route::put('recipes/{recipe}/rating', [RecipeRatingController::class, 'update'])->name('recipes.rating.update');
    Route::delete('recipes/{recipe}/rating', [RecipeRatingController::class, 'destroy'])->name('recipes.rating.destroy');

    Route::get('recipes/{recipe}/comment', [CommentController::class, 'create'])->name('recipes.comment');
    Route::resource('recipes.comments', CommentController::class)->shallow()->only(['store', 'update', 'destroy']);

    Route::get('favorites', [FavoriteController::class, 'index'])->name('favorites.index');
    Route::get('recipes/{recipe}/save', [FavoriteController::class, 'create'])->name('recipes.save');
    Route::post('recipes/{recipe}/favorite', [FavoriteController::class, 'store'])->name('recipes.favorite.store');
    Route::delete('recipes/{recipe}/favorite', [FavoriteController::class, 'destroy'])->name('recipes.favorite.destroy');
});

Route::resource('recipes', RecipeController::class)->only(['index', 'show']);

Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'can:access-admin'])
    ->group(function () {
        Route::redirect('/', '/admin/recipes')->name('index');
        Route::get('recipes', [AdminRecipeController::class, 'index'])->name('recipes.index');

        Route::middleware('can:manage-users')->group(function () {
            Route::get('users', [AdminUserController::class, 'index'])->name('users.index');
            Route::patch('users/{user}/role', [UserRoleController::class, 'update'])->name('users.role.update');
        });
    });
