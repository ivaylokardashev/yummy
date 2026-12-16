<?php

namespace Tests\Feature\Recipes;

use App\Models\Recipe;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class RecipeUpdateTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_recipe_is_updated_and_redirects_to_the_recipe_with_a_success_message(): void
    {
        $this->actingAs(User::factory()->editor()->create());

        $recipe = Recipe::factory()->easy()->breakfast()->create([
            'title' => 'Old Pancakes',
            'prep_time' => 20,
        ]);

        $response = $this->put(route('recipes.update', $recipe), [
            'title' => 'Classic Berry Pancakes',
            'category' => 'Breakfast',
            'prep_time' => 30,
            'difficulty' => 'Medium',
            'instructions' => 'Whisk the batter and cook until golden.',
        ]);

        $response->assertRedirect(route('recipes.show', $recipe))
            ->assertSessionHas('success', 'Recipe updated successfully.');

        $this->assertDatabaseHas('recipes', [
            'id' => $recipe->id,
            'title' => 'Classic Berry Pancakes',
            'prep_time' => 30,
            'difficulty' => 'Medium',
        ]);
    }

    public function test_existing_image_is_preserved_when_no_replacement_is_uploaded(): void
    {
        $this->actingAs(User::factory()->editor()->create());

        Storage::fake('public');
        Storage::disk('public')->put('recipes/current.jpg', 'image contents');

        $recipe = Recipe::factory()->withImage('recipes/current.jpg')->create();

        $this->put(route('recipes.update', $recipe), [
            'title' => 'Updated Title',
            'category' => 'Dinner',
            'prep_time' => 40,
            'difficulty' => 'Hard',
            'instructions' => 'Cook it well.',
        ])->assertRedirect(route('recipes.show', $recipe));

        $this->assertSame('recipes/current.jpg', $recipe->refresh()->image);
        Storage::disk('public')->assertExists('recipes/current.jpg');
    }

    public function test_replacement_image_is_stored_and_the_old_image_is_deleted(): void
    {
        $this->actingAs(User::factory()->editor()->create());

        Storage::fake('public');
        Storage::disk('public')->put('recipes/current.jpg', 'image contents');

        $recipe = Recipe::factory()->withImage('recipes/current.jpg')->create();

        $this->put(route('recipes.update', $recipe), [
            'title' => 'Updated Title',
            'category' => 'Dinner',
            'prep_time' => 40,
            'difficulty' => 'Hard',
            'instructions' => 'Cook it well.',
            'image' => UploadedFile::fake()->image('replacement.webp', 1200, 900),
        ])->assertRedirect(route('recipes.show', $recipe));

        $image = $recipe->refresh()->image;

        $this->assertNotSame('recipes/current.jpg', $image);
        Storage::disk('public')->assertExists($image);
        Storage::disk('public')->assertMissing('recipes/current.jpg');
    }

    public function test_invalid_update_is_rejected_and_keeps_the_existing_recipe(): void
    {
        $this->actingAs(User::factory()->editor()->create());

        $recipe = Recipe::factory()->create(['title' => 'Original Title']);
        $originalUpdatedAt = $recipe->updated_at;

        $this->from(route('recipes.edit', $recipe))->put(route('recipes.update', $recipe), [
            'title' => 'Original Title',
            'category' => 'Dinner',
            'prep_time' => -5,
            'difficulty' => 'Hard',
            'instructions' => 'Cook it well.',
        ])->assertRedirect(route('recipes.edit', $recipe))
            ->assertSessionHasErrors('prep_time');

        $this->assertSame('Original Title', $recipe->refresh()->title);
        $this->assertTrue($originalUpdatedAt->equalTo($recipe->updated_at));
    }

    public function test_update_returns_not_found_for_a_missing_recipe(): void
    {
        $this->actingAs(User::factory()->editor()->create());

        $this->put(route('recipes.update', 99999), [
            'title' => 'Updated Title',
            'category' => 'Dinner',
            'prep_time' => 40,
            'difficulty' => 'Hard',
            'instructions' => 'Cook it well.',
        ])->assertNotFound();
    }
}
