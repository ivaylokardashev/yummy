<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdateRecipeRatingRequest;
use App\Models\Recipe;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class RecipeRatingController extends Controller
{
    /**
     * Send a signed-in user to the rating panel of the recipe.
     *
     * Guests are sent to log in first and return here afterwards.
     */
    public function create(Recipe $recipe): RedirectResponse
    {
        return redirect()->to(route('recipes.show', $recipe).'#rate');
    }

    /**
     * Save the signed-in user's rating, replacing any earlier one.
     */
    public function update(UpdateRecipeRatingRequest $request, Recipe $recipe): RedirectResponse
    {
        $score = $request->integer('score');

        $request->user()->ratings()->updateOrCreate(
            ['recipe_id' => $recipe->id],
            ['score' => $score],
        );

        return redirect()
            ->route('recipes.show', $recipe)
            ->with('success', "Thanks! You rated this recipe {$score} ".Str::plural('star', $score).'.');
    }

    /**
     * Remove the signed-in user's rating.
     */
    public function destroy(Request $request, Recipe $recipe): RedirectResponse
    {
        $request->user()->ratings()->whereBelongsTo($recipe)->delete();

        return redirect()
            ->route('recipes.show', $recipe)
            ->with('success', 'Your rating was removed.');
    }
}
