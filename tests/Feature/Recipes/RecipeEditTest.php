<?php

namespace Tests\Feature\Recipes;

use App\Models\Recipe;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class RecipeEditTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_edit_renders_the_form_prepopulated_with_the_recipe(): void
    {
        $this->actingAs(User::factory()->editor()->create());

        Storage::fake('public');
        Storage::disk('public')->put('recipes/current.jpg', 'image contents');

        $recipe = Recipe::factory()->medium()->dinner()->create([
            'title' => 'Creamy Tuscan Pasta',
            'prep_time' => 45,
            'instructions' => 'Simmer the sauce.',
            'image' => 'recipes/current.jpg',
        ]);

        $this->get(route('recipes.edit', $recipe))
            ->assertOk()
            ->assertViewIs('recipes.edit')
            ->assertSee('Edit Recipe')
            ->assertSee('Update the recipe details')
            ->assertSee('Creamy Tuscan Pasta')
            ->assertSee('45')
            ->assertSee('Simmer the sauce.')
            ->assertSee('Update Recipe')
            ->assertSee('Change Image')
            ->assertSee(route('recipes.show', $recipe), false)
            ->assertSee(route('recipes.update', $recipe), false);
    }

    public function test_edit_returns_not_found_for_a_missing_recipe(): void
    {
        $this->actingAs(User::factory()->editor()->create());

        $this->get(route('recipes.edit', 99999))->assertNotFound();
    }
}
