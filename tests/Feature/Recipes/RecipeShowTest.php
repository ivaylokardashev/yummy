<?php

namespace Tests\Feature\Recipes;

use App\Models\Recipe;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class RecipeShowTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_show_displays_the_recipe_details_and_actions(): void
    {
        $this->actingAs(User::factory()->admin()->create());

        $recipe = Recipe::factory()->medium()->lunch()->create([
            'title' => 'Creamy Tuscan Pasta',
            'prep_time' => 25,
            'instructions' => "Boil the pasta.\nStir in the cream sauce.",
        ]);

        $this->get(route('recipes.show', $recipe))
            ->assertOk()
            ->assertViewIs('recipes.show')
            ->assertSee('Creamy Tuscan Pasta')
            ->assertSee('Lunch')
            ->assertSee('Medium')
            ->assertSee('25 mins')
            ->assertSee('Boil the pasta.')
            ->assertSee('Stir in the cream sauce.')
            ->assertSee('Back to Recipes')
            ->assertSee('Edit Recipe')
            ->assertSee('Delete Recipe')
            ->assertSee('Created')
            ->assertSee('Updated');
    }

    public function test_show_preserves_instruction_line_breaks(): void
    {
        $recipe = Recipe::factory()->create([
            'instructions' => "First step.\nSecond step.",
        ]);

        $this->get(route('recipes.show', $recipe))
            ->assertOk()
            ->assertSee('First step.<br', false)
            ->assertSee('Second step.', false);
    }

    public function test_show_returns_not_found_for_a_missing_recipe(): void
    {
        $this->get(route('recipes.show', 99999))->assertNotFound();
    }
}
