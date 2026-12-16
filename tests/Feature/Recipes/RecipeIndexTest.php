<?php

namespace Tests\Feature\Recipes;

use App\Models\Recipe;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class RecipeIndexTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_root_redirects_to_the_recipe_catalog(): void
    {
        $this->get('/')->assertRedirect(route('recipes.index'));
    }

    public function test_index_lists_recipes_newest_first(): void
    {
        $older = Recipe::factory()->breakfast()->create([
            'title' => 'Older Pancakes',
            'created_at' => now()->subDay(),
        ]);
        $newer = Recipe::factory()->dinner()->create([
            'title' => 'Newer Pasta',
            'created_at' => now(),
        ]);

        $this->get(route('recipes.index'))
            ->assertOk()
            ->assertViewIs('recipes.index')
            ->assertSee('Our Recipe Collection')
            ->assertSee('Discover delicious recipes for every occasion')
            ->assertSeeInOrder([$newer->title, $older->title]);
    }

    public function test_index_shows_the_total_recipe_count(): void
    {
        Recipe::factory()->count(3)->create();

        $this->get(route('recipes.index'))
            ->assertOk()
            ->assertSee('3 recipes');
    }

    public function test_index_filters_recipes_by_category(): void
    {
        Recipe::factory()->breakfast()->create(['title' => 'Berry Pancakes']);
        Recipe::factory()->dinner()->create(['title' => 'Tuscan Pasta']);

        $this->get(route('recipes.index', ['category' => 'Breakfast']))
            ->assertOk()
            ->assertSee('Berry Pancakes')
            ->assertDontSee('Tuscan Pasta');
    }

    public function test_index_searches_recipes_by_title(): void
    {
        Recipe::factory()->create(['title' => 'Creamy Tuscan Pasta']);
        Recipe::factory()->create(['title' => 'Grilled Steak']);

        $this->get(route('recipes.index', ['search' => 'Tuscan']))
            ->assertOk()
            ->assertSee('Creamy Tuscan Pasta')
            ->assertDontSee('Grilled Steak');
    }

    public function test_index_renders_the_empty_state_when_there_are_no_recipes(): void
    {
        $this->actingAs(User::factory()->editor()->create());

        $this->get(route('recipes.index'))
            ->assertOk()
            ->assertSee('No recipes yet')
            ->assertSee('Add Your First Recipe');
    }

    public function test_index_renders_a_recipe_card_with_its_metadata_and_actions(): void
    {
        $this->actingAs(User::factory()->admin()->create());

        $recipe = Recipe::factory()->easy()->breakfast()->create([
            'title' => 'Classic Berry Pancakes',
            'prep_time' => 30,
        ]);

        $this->get(route('recipes.index'))
            ->assertOk()
            ->assertSee($recipe->title)
            ->assertSee('Breakfast')
            ->assertSee('Easy')
            ->assertSee('30 mins')
            ->assertSee(route('recipes.show', $recipe), false)
            ->assertSee(route('recipes.edit', $recipe), false)
            ->assertSee(route('recipes.destroy', $recipe), false);
    }
}
