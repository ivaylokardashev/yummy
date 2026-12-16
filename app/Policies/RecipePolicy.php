<?php

namespace App\Policies;

use App\Models\Recipe;
use App\Models\User;

class RecipePolicy
{
    /**
     * Determine whether anyone, including guests, may browse the catalog.
     */
    public function viewAny(?User $user): bool
    {
        return true;
    }

    /**
     * Determine whether anyone, including guests, may read the recipe.
     */
    public function view(?User $user, Recipe $recipe): bool
    {
        return true;
    }

    /**
     * Determine whether the user may add recipes (editors and admins).
     */
    public function create(User $user): bool
    {
        return $user->canManageRecipes();
    }

    /**
     * Determine whether the user may edit the recipe (editors and admins).
     */
    public function update(User $user, Recipe $recipe): bool
    {
        return $user->canManageRecipes();
    }

    /**
     * Determine whether the user may delete the recipe (admins only).
     */
    public function delete(User $user, Recipe $recipe): bool
    {
        return $user->isAdmin();
    }
}
