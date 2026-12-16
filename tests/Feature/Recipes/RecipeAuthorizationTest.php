<?php

namespace Tests\Feature\Recipes;

use App\Models\Recipe;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class RecipeAuthorizationTest extends TestCase
{
    use LazilyRefreshDatabase;

    /**
     * Recipe endpoints that change the catalog, as [HTTP method, route name, needs a recipe].
     *
     * @return array<string, array{0: string, 1: string, 2: bool}>
     */
    public static function protectedEndpoints(): array
    {
        return [
            'create form' => ['get', 'recipes.create', false],
            'store' => ['post', 'recipes.store', false],
            'edit form' => ['get', 'recipes.edit', true],
            'update' => ['put', 'recipes.update', true],
            'destroy' => ['delete', 'recipes.destroy', true],
        ];
    }

    #[DataProvider('protectedEndpoints')]
    public function test_guest_is_redirected_to_login(string $method, string $routeName, bool $needsRecipe): void
    {
        $url = $needsRecipe ? route($routeName, Recipe::factory()->create()) : route($routeName);

        $this->{$method}($url)->assertRedirect(route('login'));
    }

    #[DataProvider('protectedEndpoints')]
    public function test_reader_is_forbidden(string $method, string $routeName, bool $needsRecipe): void
    {
        $url = $needsRecipe ? route($routeName, Recipe::factory()->create()) : route($routeName);

        $this->actingAs(User::factory()->reader()->create())
            ->{$method}($url, $this->validRecipePayload())
            ->assertForbidden();
    }

    public function test_editor_is_forbidden_from_deleting_another_editors_recipe(): void
    {
        $recipe = Recipe::factory()->for(User::factory()->editor(), 'author')->create();

        $this->actingAs(User::factory()->editor()->create())
            ->delete(route('recipes.destroy', $recipe))
            ->assertForbidden();

        $this->assertModelExists($recipe);
    }

    public function test_editor_is_forbidden_from_deleting_a_recipe_without_an_author(): void
    {
        $recipe = Recipe::factory()->create(['user_id' => null]);

        $this->actingAs(User::factory()->editor()->create())
            ->delete(route('recipes.destroy', $recipe))
            ->assertForbidden();

        $this->assertModelExists($recipe);
    }

    public function test_editor_deletes_their_own_recipe(): void
    {
        $editor = User::factory()->editor()->create();
        $recipe = Recipe::factory()->for($editor, 'author')->create();

        $this->actingAs($editor)
            ->delete(route('recipes.destroy', $recipe))
            ->assertRedirect(route('recipes.index'))
            ->assertSessionHas('success', 'Recipe deleted successfully.');

        $this->assertModelMissing($recipe);
    }

    public function test_editor_creates_a_recipe_recorded_as_its_author(): void
    {
        $editor = User::factory()->editor()->create();

        $this->actingAs($editor)
            ->post(route('recipes.store'), $this->validRecipePayload())
            ->assertRedirect(route('recipes.index'));

        $this->assertTrue(Recipe::sole()->author->is($editor));
    }

    public function test_guest_sees_no_edit_or_delete_actions_on_the_catalog_or_recipe_page(): void
    {
        $recipe = Recipe::factory()->create();

        $this->get(route('recipes.index'))
            ->assertOk()
            ->assertDontSee(route('recipes.create'), false)
            ->assertDontSee(route('recipes.edit', $recipe), false)
            ->assertDontSee('data-dialog-target="delete-recipe-'.$recipe->id.'"', false);

        $this->get(route('recipes.show', $recipe))
            ->assertOk()
            ->assertDontSee('Edit Recipe')
            ->assertDontSee('Delete Recipe');
    }

    public function test_editor_sees_edit_but_not_delete_actions_on_another_editors_recipe(): void
    {
        $recipe = Recipe::factory()->for(User::factory()->editor(), 'author')->create();

        $this->actingAs(User::factory()->editor()->create());

        $this->get(route('recipes.index'))
            ->assertOk()
            ->assertSee(route('recipes.create'), false)
            ->assertSee(route('recipes.edit', $recipe), false)
            ->assertDontSee('data-dialog-target="delete-recipe-'.$recipe->id.'"', false);

        $this->get(route('recipes.show', $recipe))
            ->assertOk()
            ->assertSee('Edit Recipe')
            ->assertDontSee('Delete Recipe');
    }

    public function test_editor_sees_delete_actions_on_their_own_recipe(): void
    {
        $editor = User::factory()->editor()->create();
        $recipe = Recipe::factory()->for($editor, 'author')->create();

        $this->actingAs($editor);

        $this->get(route('recipes.index'))
            ->assertOk()
            ->assertSee('data-dialog-target="delete-recipe-'.$recipe->id.'"', false);

        $this->get(route('recipes.show', $recipe))
            ->assertOk()
            ->assertSee('Delete Recipe');

        $this->get(route('admin.recipes.index'))
            ->assertOk()
            ->assertSee('aria-label="Delete '.$recipe->title.'"', false);
    }

    public function test_guest_empty_catalog_does_not_offer_to_add_a_recipe(): void
    {
        $this->get(route('recipes.index'))
            ->assertOk()
            ->assertSee('No recipes yet')
            ->assertDontSee('Add Your First Recipe');
    }

    /**
     * @return array<string, mixed>
     */
    private function validRecipePayload(): array
    {
        return [
            'title' => 'Classic Berry Pancakes',
            'category' => 'Breakfast',
            'prep_time' => 30,
            'difficulty' => 'Easy',
            'instructions' => 'Whisk and cook.',
        ];
    }
}
