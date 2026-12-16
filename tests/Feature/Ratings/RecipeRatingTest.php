<?php

namespace Tests\Feature\Ratings;

use App\Models\Rating;
use App\Models\Recipe;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class RecipeRatingTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_guest_cannot_rate_a_recipe(): void
    {
        $recipe = Recipe::factory()->create();

        $this->put(route('recipes.rating.update', $recipe), ['score' => 4])
            ->assertRedirect(route('login'));

        $this->assertDatabaseCount('ratings', 0);
    }

    public function test_reader_rates_a_recipe(): void
    {
        $reader = User::factory()->reader()->create();
        $recipe = Recipe::factory()->create();

        $this->actingAs($reader)
            ->put(route('recipes.rating.update', $recipe), ['score' => 4])
            ->assertRedirect(route('recipes.show', $recipe))
            ->assertSessionHas('success', 'Thanks! You rated this recipe 4 stars.');

        $this->assertDatabaseHas('ratings', [
            'user_id' => $reader->id,
            'recipe_id' => $recipe->id,
            'score' => 4,
        ]);
    }

    public function test_one_star_message_is_singular(): void
    {
        $this->actingAs(User::factory()->create())
            ->put(route('recipes.rating.update', Recipe::factory()->create()), ['score' => 1])
            ->assertSessionHas('success', 'Thanks! You rated this recipe 1 star.');
    }

    public function test_rating_again_replaces_the_previous_rating(): void
    {
        $reader = User::factory()->reader()->create();
        $recipe = Recipe::factory()->create();
        Rating::factory()->for($reader)->for($recipe)->create(['score' => 2]);

        $this->actingAs($reader)
            ->put(route('recipes.rating.update', $recipe), ['score' => 5])
            ->assertRedirect(route('recipes.show', $recipe));

        $this->assertDatabaseCount('ratings', 1);
        $this->assertDatabaseHas('ratings', ['user_id' => $reader->id, 'recipe_id' => $recipe->id, 'score' => 5]);
    }

    /**
     * @return array<string, array{0: array<string, mixed>}>
     */
    public static function invalidScores(): array
    {
        return [
            'missing' => [[]],
            'zero' => [['score' => 0]],
            'six' => [['score' => 6]],
            'not a number' => [['score' => 'great']],
            'fraction' => [['score' => 3.5]],
        ];
    }

    /**
     * @param  array<string, mixed>  $payload
     */
    #[DataProvider('invalidScores')]
    public function test_score_must_be_a_whole_number_from_one_to_five(array $payload): void
    {
        $recipe = Recipe::factory()->create();

        $this->actingAs(User::factory()->create())
            ->from(route('recipes.show', $recipe))
            ->put(route('recipes.rating.update', $recipe), $payload)
            ->assertRedirect(route('recipes.show', $recipe))
            ->assertSessionHasErrors(['score' => 'Choose a rating from 1 to 5 stars.']);

        $this->assertDatabaseCount('ratings', 0);
    }

    public function test_user_removes_only_their_own_rating(): void
    {
        $reader = User::factory()->reader()->create();
        $recipe = Recipe::factory()->create();
        $ownRating = Rating::factory()->for($reader)->for($recipe)->create();
        $otherRating = Rating::factory()->for($recipe)->create();

        $this->actingAs($reader)
            ->delete(route('recipes.rating.destroy', $recipe))
            ->assertRedirect(route('recipes.show', $recipe))
            ->assertSessionHas('success', 'Your rating was removed.');

        $this->assertModelMissing($ownRating);
        $this->assertModelExists($otherRating);
    }

    public function test_guest_cannot_remove_a_rating(): void
    {
        $rating = Rating::factory()->create();

        $this->delete(route('recipes.rating.destroy', $rating->recipe))
            ->assertRedirect(route('login'));

        $this->assertModelExists($rating);
    }

    public function test_log_in_to_rate_link_sends_guests_to_log_in(): void
    {
        $recipe = Recipe::factory()->create();

        $this->get(route('recipes.rate', $recipe))->assertRedirect(route('login'));
    }

    public function test_log_in_to_rate_link_returns_signed_in_users_to_the_rating_panel(): void
    {
        $recipe = Recipe::factory()->create();

        $this->actingAs(User::factory()->create())
            ->get(route('recipes.rate', $recipe))
            ->assertRedirect(route('recipes.show', $recipe).'#rate');
    }

    public function test_deleting_a_recipe_deletes_its_ratings(): void
    {
        $rating = Rating::factory()->create();

        $rating->recipe->delete();

        $this->assertModelMissing($rating);
    }

    public function test_deleting_a_user_deletes_their_ratings(): void
    {
        $rating = Rating::factory()->create();

        $rating->user->delete();

        $this->assertModelMissing($rating);
    }
}
