<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Recipe;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RecipeController extends Controller
{
    /**
     * Display the recipe management table for editors and admins.
     */
    public function index(Request $request): View
    {
        $search = $request->string('search')->trim()->toString();

        $recipes = Recipe::query()
            ->with('author:id,name')
            ->when($search !== '', fn ($query) => $query->where('title', 'like', "%{$search}%"))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.recipes.index', [
            'recipes' => $recipes,
            'search' => $search,
        ]);
    }
}
