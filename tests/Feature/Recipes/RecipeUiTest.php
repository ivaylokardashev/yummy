<?php

namespace Tests\Feature\Recipes;

use App\Models\Recipe;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class RecipeUiTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_shared_layout_shows_the_brand_logo_navigation_and_footer(): void
    {
        $this->actingAs(User::factory()->editor()->create());

        $this->get(route('recipes.index'))
            ->assertOk()
            ->assertSee('images/yummy-logo.png', false)
            ->assertSee('alt="Yummy"', false)
            ->assertSee(route('recipes.create'), false)
            ->assertSee('Good food. Good mood.');
    }

    public function test_success_flash_renders_as_a_dismissible_alert(): void
    {
        $this->actingAs(User::factory()->editor()->create());

        $this->followingRedirects()
            ->post(route('recipes.store'), [
                'title' => 'Classic Berry Pancakes',
                'category' => 'Breakfast',
                'prep_time' => 30,
                'difficulty' => 'Easy',
                'instructions' => 'Whisk and cook.',
            ])
            ->assertOk()
            ->assertSee('Recipe created successfully.')
            ->assertSee('data-dismiss-alert', false);
    }

    public function test_validation_errors_render_a_summary_inline_messages_and_old_input(): void
    {
        $this->actingAs(User::factory()->editor()->create());

        $this->from(route('recipes.create'))->post(route('recipes.store'), [
            'title' => 'Classic Berry Pancakes',
            'category' => 'Breakfast',
            'prep_time' => 'not-a-number',
            'difficulty' => 'Easy',
            'instructions' => 'Whisk and cook.',
        ]);

        $this->get(route('recipes.create'))
            ->assertOk()
            ->assertSee('Please fix the following errors:')
            ->assertSee('The prep time field must be an integer.')
            ->assertSee('aria-invalid="true"', false)
            ->assertSee('aria-describedby="prep_time-error"', false)
            ->assertSee('value="Classic Berry Pancakes"', false);
    }

    public function test_recipe_cards_expose_accessible_delete_dialogs(): void
    {
        $this->actingAs(User::factory()->admin()->create());

        $recipe = Recipe::factory()->create(['title' => 'Creamy Tuscan Pasta']);

        $this->get(route('recipes.index'))
            ->assertOk()
            ->assertSee('data-dialog-target="delete-recipe-'.$recipe->id.'"', false)
            ->assertSee('<dialog id="delete-recipe-'.$recipe->id.'"', false)
            ->assertSee('aria-labelledby="delete-recipe-'.$recipe->id.'-title"', false)
            ->assertSee('Do you really want to delete the recipe')
            ->assertSee('Creamy Tuscan Pasta')
            ->assertSee('name="_method" value="DELETE"', false)
            ->assertSee(route('recipes.destroy', $recipe), false);
    }

    public function test_create_form_supports_image_uploads_and_lists_required_metadata(): void
    {
        $this->actingAs(User::factory()->editor()->create());

        $this->get(route('recipes.create'))
            ->assertOk()
            ->assertSee('enctype="multipart/form-data"', false)
            ->assertSee('type="file"', false)
            ->assertSee('accept="image/jpeg,image/png,image/webp"', false)
            ->assertSee('Drag & drop an image here')
            ->assertSee('up to 5 MB')
            ->assertSee('required', false);
    }

    public function test_edit_form_shows_the_current_image_and_change_action(): void
    {
        $this->actingAs(User::factory()->editor()->create());

        $recipe = Recipe::factory()->withImage('recipes/current.jpg')->create();

        $this->get(route('recipes.edit', $recipe))
            ->assertOk()
            ->assertSee('Current Image')
            ->assertSee('Change Image')
            ->assertSee('storage/recipes/current.jpg', false)
            ->assertSee('name="_method" value="PUT"', false);
    }
}
