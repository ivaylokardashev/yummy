<?php

namespace Tests\Feature\Favorites;

use App\Models\Recipe;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class FavoriteActionsTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_guest_cannot_save_a_favorite(): void
    {
        $recipe = Recipe::factory()->create();

        $this->post(route('recipes.favorite.store', $recipe))->assertRedirect(route('login'));

        $this->assertDatabaseCount('favorites', 0);
    }

    public function test_reader_saves_a_recipe_and_returns_to_the_same_card(): void
    {
        $reader = User::factory()->reader()->create();
        $recipe = Recipe::factory()->create();

        $this->actingAs($reader)
            ->from(route('recipes.index', ['page' => 2]))
            ->post(route('recipes.favorite.store', $recipe))
            ->assertRedirect(route('recipes.index', ['page' => 2]).'#recipe-'.$recipe->id)
            ->assertSessionHas('success', 'Saved to your favorites.');

        $this->assertTrue($reader->favoriteRecipes()->whereKey($recipe->id)->exists());
    }

    public function test_saving_twice_keeps_a_single_favorite(): void
    {
        $reader = User::factory()->create();
        $recipe = Recipe::factory()->create();
        $reader->favoriteRecipes()->attach($recipe);

        $this->actingAs($reader)->post(route('recipes.favorite.store', $recipe));

        $this->assertDatabaseCount('favorites', 1);
    }

    public function test_user_removes_only_their_own_favorite(): void
    {
        $reader = User::factory()->create();
        $other = User::factory()->create();
        $recipe = Recipe::factory()->create();
        $reader->favoriteRecipes()->attach($recipe);
        $other->favoriteRecipes()->attach($recipe);

        $this->actingAs($reader)
            ->from(route('favorites.index'))
            ->delete(route('recipes.favorite.destroy', $recipe))
            ->assertRedirect(route('favorites.index').'#recipe-'.$recipe->id)
            ->assertSessionHas('success', 'Removed from your favorites.');

        $this->assertFalse($reader->favoriteRecipes()->whereKey($recipe->id)->exists());
        $this->assertTrue($other->favoriteRecipes()->whereKey($recipe->id)->exists());
    }

    public function test_guest_cannot_remove_a_favorite(): void
    {
        $this->delete(route('recipes.favorite.destroy', Recipe::factory()->create()))
            ->assertRedirect(route('login'));
    }

    public function test_an_outside_referrer_falls_back_to_the_recipe_page(): void
    {
        $recipe = Recipe::factory()->create();

        $this->actingAs(User::factory()->create())
            ->from('https://elsewhere.example/page')
            ->post(route('recipes.favorite.store', $recipe))
            ->assertRedirect(route('recipes.show', $recipe));
    }

    public function test_save_link_sends_guests_to_log_in(): void
    {
        $this->get(route('recipes.save', Recipe::factory()->create()))->assertRedirect(route('login'));
    }

    public function test_save_link_returns_signed_in_users_to_the_recipe(): void
    {
        $recipe = Recipe::factory()->create();

        $this->actingAs(User::factory()->create())
            ->get(route('recipes.save', $recipe))
            ->assertRedirect(route('recipes.show', $recipe));
    }

    public function test_favorites_are_removed_with_their_recipe_or_their_user(): void
    {
        $reader = User::factory()->create();
        $recipe = Recipe::factory()->create();
        $reader->favoriteRecipes()->attach($recipe);
        $reader->favoriteRecipes()->attach(Recipe::factory()->create());

        $recipe->delete();
        $this->assertDatabaseCount('favorites', 1);

        $reader->delete();
        $this->assertDatabaseCount('favorites', 0);
    }

    public function test_guest_cannot_open_the_favorites_page(): void
    {
        $this->get(route('favorites.index'))->assertRedirect(route('login'));
    }

    public function test_favorites_page_lists_only_your_favorites_most_recent_first(): void
    {
        $reader = User::factory()->create();
        $older = Recipe::factory()->create(['title' => 'Older Favorite']);
        $newer = Recipe::factory()->create(['title' => 'Newer Favorite']);
        $notMine = Recipe::factory()->create(['title' => 'Someone Elses Favorite']);
        $reader->favoriteRecipes()->attach($older, ['created_at' => now()->subDay(), 'updated_at' => now()->subDay()]);
        $reader->favoriteRecipes()->attach($newer);
        User::factory()->create()->favoriteRecipes()->attach($notMine);

        $this->actingAs($reader)
            ->get(route('favorites.index'))
            ->assertOk()
            ->assertSee('My Favorites')
            ->assertSee('2 saved recipes')
            ->assertSeeInOrder(['Newer Favorite', 'Older Favorite'])
            ->assertDontSee('Someone Elses Favorite');
    }

    public function test_favorites_page_without_favorites_shows_the_empty_state(): void
    {
        $this->actingAs(User::factory()->create())
            ->get(route('favorites.index'))
            ->assertOk()
            ->assertSee('No favorites yet')
            ->assertSee('href="'.route('recipes.index').'"', false);
    }

    public function test_favorites_page_shows_nine_recipes_per_page(): void
    {
        $reader = User::factory()->create();
        $reader->favoriteRecipes()->attach(Recipe::factory()->count(10)->create());

        $this->actingAs($reader)
            ->get(route('favorites.index'))
            ->assertOk()
            ->assertSee('page=2', false);
    }
}
