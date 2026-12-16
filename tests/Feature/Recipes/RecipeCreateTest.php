<?php

namespace Tests\Feature\Recipes;

use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class RecipeCreateTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_create_renders_the_recipe_form(): void
    {
        $this->actingAs(User::factory()->editor()->create());

        $this->get(route('recipes.create'))
            ->assertOk()
            ->assertViewIs('recipes.create')
            ->assertSee('Add New Recipe')
            ->assertSee('Share your favorite dish with the community')
            ->assertSee('Title')
            ->assertSee('Category')
            ->assertSee('Prep Time')
            ->assertSee('Difficulty')
            ->assertSee('Instructions')
            ->assertSee('Save Recipe')
            ->assertSee('Cancel')
            ->assertSee(route('recipes.index'), false);
    }
}
