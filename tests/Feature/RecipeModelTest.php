<?php

namespace Tests\Feature;

use App\Models\Recipe;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class RecipeModelTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_recipe_can_be_created_with_all_mass_assignable_attributes(): void
    {
        $recipe = Recipe::create([
            'title' => 'Classic Berry Pancakes',
            'category' => 'Breakfast',
            'prep_time' => 30,
            'difficulty' => 'Easy',
            'instructions' => "Whisk the batter.\nCook until golden.",
            'image' => 'recipes/pancakes.jpg',
        ]);

        $this->assertModelExists($recipe);
        $this->assertDatabaseHas('recipes', [
            'title' => 'Classic Berry Pancakes',
            'category' => 'Breakfast',
            'prep_time' => 30,
            'difficulty' => 'Easy',
            'image' => 'recipes/pancakes.jpg',
        ]);
        $this->assertSame('recipes', $recipe->getTable());
        $this->assertIsInt($recipe->prep_time);
    }

    public function test_factory_creates_a_persisted_recipe_with_valid_values(): void
    {
        $recipe = Recipe::factory()->create();

        $this->assertModelExists($recipe);
        $this->assertContains($recipe->category, ['Breakfast', 'Lunch', 'Dinner', 'Dessert']);
        $this->assertContains($recipe->difficulty, ['Easy', 'Medium', 'Hard']);
        $this->assertGreaterThan(0, $recipe->prep_time);
        $this->assertNull($recipe->image);
    }

    public function test_factory_easy_state_sets_the_difficulty(): void
    {
        $recipe = Recipe::factory()->easy()->create();

        $this->assertSame('Easy', $recipe->difficulty);
    }

    public function test_recipes_can_be_created_without_an_image(): void
    {
        $recipe = Recipe::factory()->create(['image' => null]);

        $this->assertModelExists($recipe);
        $this->assertNull($recipe->image);
    }
}
