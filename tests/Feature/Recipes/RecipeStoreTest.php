<?php

namespace Tests\Feature\Recipes;

use App\Models\Recipe;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class RecipeStoreTest extends TestCase
{
    use LazilyRefreshDatabase;

    /**
     * @return array<string, array{0: array<string, mixed>}>
     */
    public static function validRecipes(): array
    {
        return [
            'breakfast' => [[
                'title' => 'Classic Berry Pancakes',
                'category' => 'Breakfast',
                'prep_time' => 30,
                'difficulty' => 'Easy',
                'instructions' => "Whisk the batter.\nCook until golden.",
            ]],
            'dinner' => [[
                'title' => 'Creamy Tuscan Pasta',
                'category' => 'Dinner',
                'prep_time' => 45,
                'difficulty' => 'Medium',
                'instructions' => 'Simmer the sauce and toss with pasta.',
            ]],
        ];
    }

    /**
     * @param  array<string, mixed>  $payload
     */
    #[DataProvider('validRecipes')]
    public function test_valid_recipe_is_created_and_redirects_with_a_success_message(array $payload): void
    {
        $this->actingAs(User::factory()->editor()->create());

        $response = $this->post(route('recipes.store'), $payload);

        $response->assertRedirect(route('recipes.index'))
            ->assertSessionHas('success', 'Recipe created successfully.');

        $this->assertDatabaseHas('recipes', [
            'title' => $payload['title'],
            'category' => $payload['category'],
            'prep_time' => $payload['prep_time'],
            'difficulty' => $payload['difficulty'],
            'instructions' => $payload['instructions'],
        ]);
    }

    public function test_uploaded_image_is_stored_on_the_public_disk_and_saved_with_the_recipe(): void
    {
        $this->actingAs(User::factory()->editor()->create());

        Storage::fake('public');

        $response = $this->post(route('recipes.store'), [
            'title' => 'Classic Berry Pancakes',
            'category' => 'Breakfast',
            'prep_time' => 30,
            'difficulty' => 'Easy',
            'instructions' => 'Whisk and cook.',
            'image' => $this->sampleImage('pancakes.jpg'),
        ]);

        $response->assertRedirect(route('recipes.index'));

        $recipe = Recipe::sole();

        $this->assertNotNull($recipe->image);
        $this->assertStringStartsWith('recipes/', $recipe->image);
        Storage::disk('public')->assertExists($recipe->image);
    }

    public function test_recipe_without_an_image_is_created_with_a_null_image(): void
    {
        $this->actingAs(User::factory()->editor()->create());

        $this->post(route('recipes.store'), [
            'title' => 'Grilled Steak',
            'category' => 'Dinner',
            'prep_time' => 20,
            'difficulty' => 'Hard',
            'instructions' => 'Grill to your liking.',
        ])->assertRedirect(route('recipes.index'));

        $this->assertNull(Recipe::sole()->image);
    }

    public function test_required_fields_are_rejected_when_missing(): void
    {
        $this->actingAs(User::factory()->editor()->create());

        $response = $this->post(route('recipes.store'), []);

        $response->assertSessionHasErrors(['title', 'category', 'prep_time', 'difficulty', 'instructions']);
        $this->assertDatabaseCount('recipes', 0);
    }

    public function test_prep_time_must_be_a_whole_number_greater_than_zero(): void
    {
        $this->actingAs(User::factory()->editor()->create());

        $response = $this->post(route('recipes.store'), [
            'title' => 'Classic Berry Pancakes',
            'category' => 'Breakfast',
            'prep_time' => 0,
            'difficulty' => 'Easy',
            'instructions' => 'Whisk and cook.',
        ]);

        $response->assertSessionHasErrors('prep_time');
        $this->assertDatabaseCount('recipes', 0);
    }

    public function test_difficulty_must_be_easy_medium_or_hard(): void
    {
        $this->actingAs(User::factory()->editor()->create());

        $response = $this->post(route('recipes.store'), [
            'title' => 'Classic Berry Pancakes',
            'category' => 'Breakfast',
            'prep_time' => 30,
            'difficulty' => 'Impossible',
            'instructions' => 'Whisk and cook.',
        ]);

        $response->assertSessionHasErrors('difficulty');
        $this->assertDatabaseCount('recipes', 0);
    }

    public function test_image_must_be_a_supported_image_type(): void
    {
        $this->actingAs(User::factory()->editor()->create());

        Storage::fake('public');

        $response = $this->post(route('recipes.store'), [
            'title' => 'Classic Berry Pancakes',
            'category' => 'Breakfast',
            'prep_time' => 30,
            'difficulty' => 'Easy',
            'instructions' => 'Whisk and cook.',
            'image' => UploadedFile::fake()->create('recipe.pdf', 100, 'application/pdf'),
        ]);

        $response->assertSessionHasErrors('image');
        $this->assertDatabaseCount('recipes', 0);
    }

    public function test_image_may_not_be_larger_than_five_megabytes(): void
    {
        $this->actingAs(User::factory()->editor()->create());

        Storage::fake('public');

        $response = $this->post(route('recipes.store'), [
            'title' => 'Classic Berry Pancakes',
            'category' => 'Breakfast',
            'prep_time' => 30,
            'difficulty' => 'Easy',
            'instructions' => 'Whisk and cook.',
            'image' => $this->sampleImage('pancakes.jpg')->size(5121),
        ]);

        $response->assertSessionHasErrors(['image' => 'The image field must not be greater than 5120 kilobytes.']);
        $this->assertDatabaseCount('recipes', 0);
    }

    public function test_old_input_is_retained_after_validation_failure_with_inline_errors(): void
    {
        $this->actingAs(User::factory()->editor()->create());

        $this->followingRedirects()
            ->from(route('recipes.create'))
            ->post(route('recipes.store'), [
                'title' => 'Classic Berry Pancakes',
                'category' => 'Breakfast',
                'prep_time' => 'not-a-number',
                'difficulty' => 'Easy',
                'instructions' => 'Whisk and cook.',
            ])
            ->assertOk()
            ->assertSee('Classic Berry Pancakes')
            ->assertSee('The prep time field must be an integer.');
    }
}
