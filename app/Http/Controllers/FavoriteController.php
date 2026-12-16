<?php

namespace App\Http\Controllers;

use App\Models\Recipe;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FavoriteController extends Controller
{
    /**
     * Display the signed-in user's favorite recipes, most recently saved first.
     */
    public function index(Request $request): View
    {
        $recipes = $request->user()
            ->favoriteRecipes()
            ->withAvg('ratings', 'score')
            ->withCount('ratings')
            ->withFavoriteFlagFor($request->user())
            ->orderByPivot('created_at', 'desc')
            ->orderByPivot('recipe_id', 'desc')
            ->paginate(9);

        return view('favorites.index', ['recipes' => $recipes]);
    }

    /**
     * Send a signed-in user to the recipe they wanted to save.
     *
     * Guests are sent to log in first and return here afterwards.
     */
    public function create(Recipe $recipe): RedirectResponse
    {
        return redirect()->route('recipes.show', $recipe);
    }

    /**
     * Save the recipe to the signed-in user's favorites.
     */
    public function store(Request $request, Recipe $recipe): RedirectResponse
    {
        $request->user()->favoriteRecipes()->syncWithoutDetaching([$recipe->id]);

        return $this->backToRecipe($recipe)->with('success', 'Saved to your favorites.');
    }

    /**
     * Remove the recipe from the signed-in user's favorites.
     */
    public function destroy(Request $request, Recipe $recipe): RedirectResponse
    {
        $request->user()->favoriteRecipes()->detach($recipe->id);

        return $this->backToRecipe($recipe)->with('success', 'Removed from your favorites.');
    }

    /**
     * Return to the page the heart was clicked on, at the recipe's card.
     *
     * Falls back to the recipe page when the previous page is not part of this site.
     */
    private function backToRecipe(Recipe $recipe): RedirectResponse
    {
        $previousUrl = url()->previous();

        if (! str_starts_with($previousUrl, url('/').'/') && $previousUrl !== url('/')) {
            return redirect()->route('recipes.show', $recipe);
        }

        return redirect()->to(strtok($previousUrl, '#').'#recipe-'.$recipe->id);
    }
}
