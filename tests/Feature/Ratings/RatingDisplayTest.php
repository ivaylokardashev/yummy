<?php

namespace Tests\Feature\Ratings;

use App\Models\Rating;
use App\Models\Recipe;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class RatingDisplayTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_catalog_cards_show_the_average_rating_and_count(): void
    {
        $recipe = Recipe::factory()->create();
        Rating::factory()->for($recipe)->create(['score' => 4]);
        Rating::factory()->for($recipe)->create(['score' => 5]);

        $this->get(route('recipes.index'))
            ->assertOk()
            ->assertSee('aria-label="Rated 4.5 out of 5 from 2 ratings"', false)
            ->assertSeeInOrder(['4.5', '(2)']);
    }

    public function test_catalog_cards_without_ratings_say_so(): void
    {
        Recipe::factory()->create();

        $this->get(route('recipes.index'))
            ->assertOk()
            ->assertSee('No ratings yet');
    }

    public function test_details_page_shows_the_average_rating_and_count(): void
    {
        $recipe = Recipe::factory()->create();
        Rating::factory()->for($recipe)->create(['score' => 3]);

        $this->get(route('recipes.show', $recipe))
            ->assertOk()
            ->assertSee('aria-label="Rated 3.0 out of 5 from 1 rating"', false)
            ->assertSee('1 rating');
    }

    public function test_guest_is_invited_to_log_in_to_rate(): void
    {
        $recipe = Recipe::factory()->create();

        $this->get(route('recipes.show', $recipe))
            ->assertOk()
            ->assertSee('Rate this recipe')
            ->assertSee('href="'.route('recipes.rate', $recipe).'"', false)
            ->assertDontSee('action="'.route('recipes.rating.update', $recipe).'"', false);
    }

    public function test_signed_in_user_who_has_not_rated_sees_the_rating_form(): void
    {
        $recipe = Recipe::factory()->create();

        $this->actingAs(User::factory()->reader()->create())
            ->get(route('recipes.show', $recipe))
            ->assertOk()
            ->assertSee('action="'.route('recipes.rating.update', $recipe).'"', false)
            ->assertSee('Save rating')
            ->assertDontSee('Remove my rating')
            ->assertDontSee('checked', false);
    }

    public function test_user_who_has_rated_sees_their_rating_and_can_update_or_remove_it(): void
    {
        $reader = User::factory()->reader()->create();
        $recipe = Recipe::factory()->create();
        Rating::factory()->for($reader)->for($recipe)->create(['score' => 4]);
        Rating::factory()->for($recipe)->create(['score' => 2]);

        $this->actingAs($reader)
            ->get(route('recipes.show', $recipe))
            ->assertOk()
            ->assertSee('Your rating: 4 stars')
            ->assertSee('value="4" checked', false)
            ->assertSee('Update rating')
            ->assertSee('action="'.route('recipes.rating.destroy', $recipe).'"', false)
            ->assertSee('Remove my rating');
    }
}
