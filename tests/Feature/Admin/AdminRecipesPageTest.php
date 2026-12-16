<?php

namespace Tests\Feature\Admin;

use App\Models\Recipe;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class AdminRecipesPageTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_guest_is_redirected_to_log_in(): void
    {
        $this->get(route('admin.recipes.index'))->assertRedirect(route('login'));
    }

    public function test_reader_is_forbidden(): void
    {
        $this->actingAs(User::factory()->reader()->create())
            ->get(route('admin.recipes.index'))
            ->assertForbidden();
    }

    public function test_admin_index_redirects_to_the_recipes_tab(): void
    {
        $this->actingAs(User::factory()->editor()->create())
            ->get(route('admin.index'))
            ->assertRedirect(route('admin.recipes.index'));
    }

    public function test_editor_sees_recipes_with_author_and_edit_actions_but_no_delete_or_users_tab(): void
    {
        $author = User::factory()->editor()->create(['name' => 'Yummy Editor']);
        $recipe = Recipe::factory()->for($author, 'author')->create(['title' => 'Classic Berry Pancakes']);
        $orphan = Recipe::factory()->create(['title' => 'Grilled Steak', 'user_id' => null]);

        $this->actingAs(User::factory()->editor()->create())
            ->get(route('admin.recipes.index'))
            ->assertOk()
            ->assertSee('Classic Berry Pancakes')
            ->assertSee('Yummy Editor')
            ->assertSee('Grilled Steak')
            ->assertSee('aria-label="Edit Classic Berry Pancakes"', false)
            ->assertSee(route('recipes.edit', $recipe), false)
            ->assertSee(route('recipes.edit', $orphan), false)
            ->assertSee(route('recipes.create'), false)
            ->assertDontSee('data-dialog-target="delete-recipe-'.$recipe->id.'"', false)
            ->assertDontSee(route('admin.users.index'), false);
    }

    public function test_editor_sees_the_area_titled_editor(): void
    {
        $this->actingAs(User::factory()->editor()->create())
            ->get(route('admin.recipes.index'))
            ->assertOk()
            ->assertSee('<title>Editor · Recipes', false)
            ->assertSee('Add and edit recipes.')
            ->assertDontSee('Manage recipes and who can edit them.');
    }

    public function test_admin_sees_the_area_titled_admin(): void
    {
        $this->actingAs(User::factory()->admin()->create())
            ->get(route('admin.recipes.index'))
            ->assertOk()
            ->assertSee('<title>Admin · Recipes', false)
            ->assertSee('Manage recipes and who can edit them.');
    }

    public function test_admin_sees_delete_actions_and_the_users_tab(): void
    {
        $recipe = Recipe::factory()->create(['title' => 'Creamy Tuscan Pasta']);

        $this->actingAs(User::factory()->admin()->create())
            ->get(route('admin.recipes.index'))
            ->assertOk()
            ->assertSee('data-dialog-target="delete-recipe-'.$recipe->id.'"', false)
            ->assertSee('action="'.route('recipes.destroy', $recipe).'"', false)
            ->assertSee(route('admin.users.index'), false);
    }

    public function test_search_filters_recipes_by_title(): void
    {
        Recipe::factory()->create(['title' => 'Classic Berry Pancakes']);
        Recipe::factory()->create(['title' => 'Grilled Steak']);

        $this->actingAs(User::factory()->editor()->create())
            ->get(route('admin.recipes.index', ['search' => 'pancake']))
            ->assertOk()
            ->assertSee('Classic Berry Pancakes')
            ->assertDontSee('Grilled Steak');
    }

    public function test_search_without_matches_shows_the_empty_state(): void
    {
        Recipe::factory()->create(['title' => 'Grilled Steak']);

        $this->actingAs(User::factory()->editor()->create())
            ->get(route('admin.recipes.index', ['search' => 'lasagna']))
            ->assertOk()
            ->assertSee('No recipes found')
            ->assertSee('Clear search');
    }

    public function test_deleting_from_the_admin_table_returns_to_it(): void
    {
        $recipe = Recipe::factory()->create();

        $this->actingAs(User::factory()->admin()->create())
            ->from(route('admin.recipes.index', ['page' => 2]))
            ->delete(route('recipes.destroy', $recipe))
            ->assertRedirect(route('admin.recipes.index', ['page' => 2]));

        $this->assertModelMissing($recipe);
    }
}
