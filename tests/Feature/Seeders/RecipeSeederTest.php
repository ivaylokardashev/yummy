<?php

namespace Tests\Feature\Seeders;

use App\Models\Recipe;
use App\Models\User;
use Database\Seeders\RecipeSeeder;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class RecipeSeederTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_seeds_the_three_sample_recipes_with_their_photos(): void
    {
        Storage::fake('public');

        $this->seed(RecipeSeeder::class);

        $this->assertSame(
            ['Classic Berry Pancakes', 'Creamy Tuscan Pasta', 'Grilled Steak'],
            Recipe::orderBy('title')->pluck('title')->all(),
        );

        foreach (Recipe::all() as $recipe) {
            $this->assertNotNull($recipe->image);
            Storage::disk('public')->assertExists($recipe->image);
            $this->assertStringContainsString('Ingredients', $recipe->instructions);
            $this->assertStringContainsString('Method', $recipe->instructions);
        }
    }

    public function test_sample_recipes_are_credited_to_the_demo_editor_when_present(): void
    {
        Storage::fake('public');
        $editor = User::factory()->editor()->create(['email' => 'editor@yummy.test']);

        $this->seed(RecipeSeeder::class);

        $this->assertSame(3, $editor->recipes()->count());
    }

    public function test_sample_recipes_have_no_author_without_the_demo_editor(): void
    {
        Storage::fake('public');

        $this->seed(RecipeSeeder::class);

        $this->assertSame(3, Recipe::whereNull('user_id')->count());
    }

    public function test_running_the_seeder_twice_does_not_duplicate_recipes(): void
    {
        Storage::fake('public');

        $this->seed(RecipeSeeder::class);
        $this->seed(RecipeSeeder::class);

        $this->assertDatabaseCount('recipes', 3);
    }
}
