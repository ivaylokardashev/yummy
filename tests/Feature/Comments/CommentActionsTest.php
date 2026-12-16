<?php

namespace Tests\Feature\Comments;

use App\Models\Comment;
use App\Models\Recipe;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class CommentActionsTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_guest_cannot_post_a_comment(): void
    {
        $recipe = Recipe::factory()->create();

        $this->post(route('recipes.comments.store', $recipe), ['body' => 'Lovely!'])
            ->assertRedirect(route('login'));

        $this->assertDatabaseCount('comments', 0);
    }

    public function test_reader_posts_a_comment(): void
    {
        $reader = User::factory()->reader()->create();
        $recipe = Recipe::factory()->create();

        $response = $this->actingAs($reader)
            ->post(route('recipes.comments.store', $recipe), ['body' => 'Made this tonight. Delicious!']);

        $comment = Comment::sole();
        $response->assertRedirect(route('recipes.show', $recipe).'#comment-'.$comment->id)
            ->assertSessionHas('success', 'Your comment was posted.');

        $this->assertTrue($comment->user->is($reader));
        $this->assertTrue($comment->recipe->is($recipe));
        $this->assertSame('Made this tonight. Delicious!', $comment->body);
    }

    /**
     * @return array<string, array{0: array<string, mixed>, 1: string}>
     */
    public static function invalidBodies(): array
    {
        return [
            'missing' => [[], 'Please write a comment before posting.'],
            'only spaces' => [['body' => '   '], 'Please write a comment before posting.'],
            'too long' => [['body' => str_repeat('a', 1001)], 'Comments can be up to 1,000 characters.'],
        ];
    }

    /**
     * @param  array<string, mixed>  $payload
     */
    #[DataProvider('invalidBodies')]
    public function test_new_comment_must_have_a_body_of_at_most_a_thousand_characters(array $payload, string $message): void
    {
        $recipe = Recipe::factory()->create();

        $this->actingAs(User::factory()->create())
            ->post(route('recipes.comments.store', $recipe), $payload)
            ->assertRedirect(route('recipes.show', $recipe).'#comments')
            ->assertSessionHasErrors(['body' => $message]);

        $this->assertDatabaseCount('comments', 0);
    }

    public function test_a_thousand_characters_is_allowed(): void
    {
        $this->actingAs(User::factory()->create())
            ->post(route('recipes.comments.store', Recipe::factory()->create()), ['body' => str_repeat('a', 1000)])
            ->assertSessionHasNoErrors();

        $this->assertDatabaseCount('comments', 1);
    }

    public function test_owner_updates_their_comment(): void
    {
        $comment = Comment::factory()->create(['body' => 'Old text']);

        $this->actingAs($comment->user)
            ->patch(route('comments.update', $comment), ['body' => 'New text'])
            ->assertRedirect(route('recipes.show', $comment->recipe).'#comment-'.$comment->id)
            ->assertSessionHas('success', 'Your comment was updated.');

        $this->assertSame('New text', $comment->fresh()->body);
    }

    public function test_invalid_update_returns_to_the_edit_form_with_its_own_errors(): void
    {
        $comment = Comment::factory()->create(['body' => 'Old text']);

        $this->actingAs($comment->user)
            ->patch(route('comments.update', $comment), ['body' => ''])
            ->assertRedirect(route('recipes.show', ['recipe' => $comment->recipe, 'edit_comment' => $comment->id]).'#comment-'.$comment->id)
            ->assertSessionHasErrorsIn('updateComment', ['body' => 'Please write a comment before posting.']);

        $this->assertSame('Old text', $comment->fresh()->body);
    }

    /**
     * @return array<string, array{0: string}>
     */
    public static function nonOwners(): array
    {
        return [
            'another reader' => ['reader'],
            'an editor' => ['editor'],
            'an admin' => ['admin'],
        ];
    }

    #[DataProvider('nonOwners')]
    public function test_nobody_else_may_edit_a_comment(string $role): void
    {
        $comment = Comment::factory()->create(['body' => 'Old text']);

        $this->actingAs(User::factory()->{$role}()->create())
            ->patch(route('comments.update', $comment), ['body' => 'Hijacked'])
            ->assertForbidden();

        $this->assertSame('Old text', $comment->fresh()->body);
    }

    public function test_owner_deletes_their_comment(): void
    {
        $comment = Comment::factory()->create();

        $this->actingAs($comment->user)
            ->delete(route('comments.destroy', $comment))
            ->assertRedirect(route('recipes.show', $comment->recipe).'#comments')
            ->assertSessionHas('success', 'The comment was deleted.');

        $this->assertModelMissing($comment);
    }

    public function test_admin_deletes_anyones_comment(): void
    {
        $comment = Comment::factory()->create();

        $this->actingAs(User::factory()->admin()->create())
            ->delete(route('comments.destroy', $comment))
            ->assertRedirect(route('recipes.show', $comment->recipe).'#comments');

        $this->assertModelMissing($comment);
    }

    /**
     * @return array<string, array{0: string}>
     */
    public static function nonModerators(): array
    {
        return [
            'another reader' => ['reader'],
            'an editor' => ['editor'],
        ];
    }

    #[DataProvider('nonModerators')]
    public function test_other_readers_and_editors_cannot_delete_a_comment(string $role): void
    {
        $comment = Comment::factory()->create();

        $this->actingAs(User::factory()->{$role}()->create())
            ->delete(route('comments.destroy', $comment))
            ->assertForbidden();

        $this->assertModelExists($comment);
    }

    public function test_guest_cannot_edit_or_delete_a_comment(): void
    {
        $comment = Comment::factory()->create();

        $this->patch(route('comments.update', $comment), ['body' => 'x'])->assertRedirect(route('login'));
        $this->delete(route('comments.destroy', $comment))->assertRedirect(route('login'));

        $this->assertModelExists($comment);
    }

    public function test_log_in_to_comment_link_sends_guests_to_log_in(): void
    {
        $this->get(route('recipes.comment', Recipe::factory()->create()))
            ->assertRedirect(route('login'));
    }

    public function test_log_in_to_comment_link_returns_signed_in_users_to_the_comments(): void
    {
        $recipe = Recipe::factory()->create();

        $this->actingAs(User::factory()->create())
            ->get(route('recipes.comment', $recipe))
            ->assertRedirect(route('recipes.show', $recipe).'#comments');
    }

    public function test_comments_are_deleted_with_their_recipe_or_their_user(): void
    {
        $onRecipe = Comment::factory()->create();
        $byUser = Comment::factory()->create();

        $onRecipe->recipe->delete();
        $byUser->user->delete();

        $this->assertModelMissing($onRecipe);
        $this->assertModelMissing($byUser);
    }
}
