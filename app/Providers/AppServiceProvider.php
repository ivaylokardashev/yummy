<?php

namespace App\Providers;

use App\Models\Recipe;
use App\Models\User;
use Illuminate\Contracts\View\View as ViewContract;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Gate::define('access-admin', fn (User $user): bool => $user->canManageRecipes());
        Gate::define('manage-users', fn (User $user): bool => $user->isAdmin());

        View::composer('components.admin.header', function (ViewContract $view): void {
            $view->with([
                'recipeCount' => Recipe::count(),
                'userCount' => Gate::allows('manage-users') ? User::count() : null,
            ]);
        });
    }
}
