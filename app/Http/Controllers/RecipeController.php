<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreRecipeRequest;
use App\Http\Requests\UpdateRecipeRequest;
use App\Models\Recipe;
use App\Services\RecipeImageService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class RecipeController extends Controller
{
    /**
     * Display a listing of the recipes.
     */
    public function index(Request $request): View
    {
        $search = $request->string('search')->trim()->toString();
        $category = $request->string('category')->toString();

        $recipes = Recipe::query()
            ->withAvg('ratings', 'score')
            ->withCount('ratings')
            ->withFavoriteFlagFor($request->user())
            ->when($search !== '', fn ($query) => $query->where('title', 'like', "%{$search}%"))
            ->when(
                in_array($category, Recipe::CATEGORIES, true),
                fn ($query) => $query->where('category', $category)
            )
            ->latest()
            ->paginate(9)
            ->withQueryString();

        return view('recipes.index', [
            'recipes' => $recipes,
            'search' => $search,
            'category' => $category,
        ]);
    }

    /**
     * Show the form for creating a new recipe.
     */
    public function create(): View
    {
        Gate::authorize('create', Recipe::class);

        return view('recipes.create');
    }

    /**
     * Store a newly created recipe in storage.
     */
    public function store(StoreRecipeRequest $request, RecipeImageService $images): RedirectResponse
    {
        $validated = $request->validated();

        if ($request->hasFile('image')) {
            $validated['image'] = $images->store($request->file('image'));
        }

        $request->user()->recipes()->create($validated);

        return redirect()
            ->route('recipes.index')
            ->with('success', 'Recipe created successfully.');
    }

    /**
     * Display the specified recipe.
     */
    public function show(Request $request, Recipe $recipe): View
    {
        $recipe->loadAvg('ratings', 'score')->loadCount(['ratings', 'comments']);

        $comments = $recipe->comments()
            ->with('user:id,name')
            ->latest('id')
            ->paginate(10, pageName: 'comments_page')
            ->fragment('comments');

        $editingComment = $comments->firstWhere('id', $request->integer('edit_comment'));

        return view('recipes.show', [
            'recipe' => $recipe,
            'userScore' => $request->user()?->ratings()->whereBelongsTo($recipe)->value('score'),
            'isFavorite' => $request->user()?->favoriteRecipes()->whereKey($recipe->id)->exists() ?? false,
            'comments' => $comments,
            'editingCommentId' => $editingComment && $request->user()?->can('update', $editingComment)
                ? $editingComment->id
                : null,
        ]);
    }

    /**
     * Show the form for editing the specified recipe.
     */
    public function edit(Recipe $recipe): View
    {
        Gate::authorize('update', $recipe);

        return view('recipes.edit', ['recipe' => $recipe]);
    }

    /**
     * Update the specified recipe in storage.
     */
    public function update(UpdateRecipeRequest $request, Recipe $recipe, RecipeImageService $images): RedirectResponse
    {
        $validated = $request->validated();

        if ($request->hasFile('image')) {
            $validated['image'] = $images->replace($recipe->image, $request->file('image'));
        }

        $recipe->update($validated);

        return redirect()
            ->route('recipes.show', $recipe)
            ->with('success', 'Recipe updated successfully.');
    }

    /**
     * Remove the specified recipe from storage.
     */
    public function destroy(Recipe $recipe, RecipeImageService $images): RedirectResponse
    {
        Gate::authorize('delete', $recipe);

        $images->delete($recipe->image);

        $recipe->delete();

        $previousUrl = url()->previous();
        $cameFromAdmin = str_starts_with($previousUrl, route('admin.recipes.index'));

        return ($cameFromAdmin ? redirect()->to($previousUrl) : redirect()->route('recipes.index'))
            ->with('success', 'Recipe deleted successfully.');
    }
}
