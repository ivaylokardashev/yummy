<?php

namespace Tests\Feature\Recipes;

use App\Models\Recipe;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class RecipeDestroyTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_recipe_and_its_image_are_deleted_with_a_success_message(): void
    {
        $this->actingAs(User::factory()->admin()->create());

        Storage::fake('public');
        Storage::disk('public')->put('recipes/current.jpg', 'image contents');

        $recipe = Recipe::factory()->withImage('recipes/current.jpg')->create();

        $this->delete(route('recipes.destroy', $recipe))
            ->assertRedirect(route('recipes.index'))
            ->assertSessionHas('success', 'Recipe deleted successfully.');

        $this->assertModelMissing($recipe);
        Storage::disk('public')->assertMissing('recipes/current.jpg');
    }

    public function test_recipe_without_an_image_is_deleted(): void
    {
        $this->actingAs(User::factory()->admin()->create());

        $recipe = Recipe::factory()->create(['image' => null]);

        $this->delete(route('recipes.destroy', $recipe))
            ->assertRedirect(route('recipes.index'));

        $this->assertModelMissing($recipe);
    }

    public function test_destroy_returns_not_found_for_a_missing_recipe(): void
    {
        $this->actingAs(User::factory()->admin()->create());

        $this->delete(route('recipes.destroy', 99999))->assertNotFound();
    }
}
