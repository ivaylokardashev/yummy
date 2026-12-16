<?php

namespace Tests\Feature\Favorites;

use App\Models\Recipe;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class FavoriteDisplayTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_catalog_cards_show_the_saved_state_of_each_heart(): void
    {
        $reader = User::factory()->create();
        $saved = Recipe::factory()->create(['title' => 'Classic Berry Pancakes']);
        $notSaved = Recipe::factory()->create(['title' => 'Grilled Steak']);
        $reader->favoriteRecipes()->attach($saved);

        $this->actingAs($reader)
            ->get(route('recipes.index'))
            ->assertOk()
            ->assertSee('id="recipe-'.$saved->id.'"', false)
            ->assertSee('aria-pressed="true" aria-label="Remove Classic Berry Pancakes from favorites"', false)
            ->assertSee('aria-pressed="false" aria-label="Save Grilled Steak to favorites"', false)
            ->assertSee('action="'.route('recipes.favorite.destroy', $saved).'"', false)
            ->assertSee('action="'.route('recipes.favorite.store', $notSaved).'"', false);
    }

    public function test_guests_get_a_heart_that_asks_them_to_log_in(): void
    {
        $recipe = Recipe::factory()->create(['title' => 'Grilled Steak']);

        $this->get(route('recipes.index'))
            ->assertOk()
            ->assertSee('href="'.route('recipes.save', $recipe).'"', false)
            ->assertSee('aria-label="Save Grilled Steak to favorites"', false)
            ->assertDontSee('action="'.route('recipes.favorite.store', $recipe).'"', false);
    }

    public function test_details_page_offers_to_save_an_unsaved_recipe(): void
    {
        $recipe = Recipe::factory()->create();

        $this->actingAs(User::factory()->create())
            ->get(route('recipes.show', $recipe))
            ->assertOk()
            ->assertSee('Save to favorites')
            ->assertSee('action="'.route('recipes.favorite.store', $recipe).'"', false);
    }

    public function test_details_page_shows_a_saved_recipe_as_saved(): void
    {
        $reader = User::factory()->create();
        $recipe = Recipe::factory()->create();
        $reader->favoriteRecipes()->attach($recipe);

        $this->actingAs($reader)
            ->get(route('recipes.show', $recipe))
            ->assertOk()
            ->assertSee('Saved')
            ->assertDontSee('Save to favorites')
            ->assertSee('action="'.route('recipes.favorite.destroy', $recipe).'"', false);
    }

    public function test_signed_in_users_get_a_favorites_link_in_the_header(): void
    {
        $this->actingAs(User::factory()->create())
            ->get(route('recipes.index'))
            ->assertOk()
            ->assertSee('href="'.route('favorites.index').'"', false);
    }

    public function test_guests_get_no_favorites_link_in_the_header(): void
    {
        $this->get(route('recipes.index'))
            ->assertOk()
            ->assertDontSee('href="'.route('favorites.index').'"', false);
    }
}
