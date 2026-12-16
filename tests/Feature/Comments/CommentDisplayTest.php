<?php

namespace Tests\Feature\Comments;

use App\Models\Comment;
use App\Models\Recipe;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class CommentDisplayTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_guest_reads_comments_and_is_invited_to_log_in(): void
    {
        $recipe = Recipe::factory()->create();
        Comment::factory()->for($recipe)->for(User::factory()->state(['name' => 'Peter Baker']))->create(['body' => 'Family favourite now.']);

        $this->get(route('recipes.show', $recipe))
            ->assertOk()
            ->assertSee('Peter Baker')
            ->assertSee('Family favourite now.')
            ->assertSee('href="'.route('recipes.comment', $recipe).'"', false)
            ->assertDontSee('action="'.route('recipes.comments.store', $recipe).'"', false);
    }

    public function test_recipe_without_comments_shows_the_empty_state(): void
    {
        $this->get(route('recipes.show', Recipe::factory()->create()))
            ->assertOk()
            ->assertSee('No comments yet');
    }

    public function test_signed_in_user_sees_the_comment_form(): void
    {
        $recipe = Recipe::factory()->create();

        $this->actingAs(User::factory()->reader()->create())
            ->get(route('recipes.show', $recipe))
            ->assertOk()
            ->assertSee('action="'.route('recipes.comments.store', $recipe).'"', false)
            ->assertSee('Add a comment')
            ->assertSee('Post comment');
    }

    public function test_comments_are_listed_newest_first_with_a_linked_count(): void
    {
        $recipe = Recipe::factory()->create();
        Comment::factory()->for($recipe)->create(['body' => 'First comment']);
        Comment::factory()->for($recipe)->create(['body' => 'Second comment']);

        $this->get(route('recipes.show', $recipe))
            ->assertOk()
            ->assertSee('href="#comments"', false)
            ->assertSee('2 comments')
            ->assertSeeInOrder(['Second comment', 'First comment']);
    }

    public function test_comment_text_is_escaped_and_keeps_line_breaks(): void
    {
        $recipe = Recipe::factory()->create();
        Comment::factory()->for($recipe)->create(['body' => "Line one\nLine two <script>alert(1)</script>"]);

        $this->get(route('recipes.show', $recipe))
            ->assertOk()
            ->assertSee('Line one<br />', false)
            ->assertSee('&lt;script&gt;', false)
            ->assertDontSee('<script>alert(1)</script>', false);
    }

    public function test_owner_sees_edit_and_delete_on_their_comment_only(): void
    {
        $reader = User::factory()->reader()->create();
        $recipe = Recipe::factory()->create();
        $own = Comment::factory()->for($recipe)->for($reader)->create();
        $other = Comment::factory()->for($recipe)->create();

        $this->actingAs($reader)
            ->get(route('recipes.show', $recipe))
            ->assertOk()
            ->assertSee('href="'.route('recipes.show', ['recipe' => $recipe, 'edit_comment' => $own->id]).'#comment-'.$own->id.'"', false)
            ->assertSee('data-dialog-target="delete-comment-'.$own->id.'"', false)
            ->assertSee('action="'.route('comments.destroy', $own).'"', false)
            ->assertDontSee('edit_comment='.$other->id, false)
            ->assertDontSee('data-dialog-target="delete-comment-'.$other->id.'"', false);
    }

    public function test_admin_sees_delete_but_not_edit_on_other_peoples_comments(): void
    {
        $comment = Comment::factory()->create();

        $this->actingAs(User::factory()->admin()->create())
            ->get(route('recipes.show', $comment->recipe))
            ->assertOk()
            ->assertSee('data-dialog-target="delete-comment-'.$comment->id.'"', false)
            ->assertDontSee('edit_comment='.$comment->id, false);
    }

    public function test_comments_by_the_recipe_author_are_marked(): void
    {
        $author = User::factory()->editor()->create();
        $recipe = Recipe::factory()->for($author, 'author')->create();
        Comment::factory()->for($recipe)->for($author)->create();

        $this->get(route('recipes.show', $recipe))
            ->assertOk()
            ->assertSee('Recipe author');
    }

    public function test_edited_comments_are_marked(): void
    {
        $comment = Comment::factory()->create(['created_at' => now()->subHour(), 'updated_at' => now()]);

        $this->get(route('recipes.show', $comment->recipe))
            ->assertOk()
            ->assertSee('edited');
    }

    public function test_owner_can_open_their_comment_in_edit_mode(): void
    {
        $comment = Comment::factory()->create(['body' => 'Needs more garlic']);

        $this->actingAs($comment->user)
            ->get(route('recipes.show', ['recipe' => $comment->recipe, 'edit_comment' => $comment->id]))
            ->assertOk()
            ->assertSee('action="'.route('comments.update', $comment).'"', false)
            ->assertSee('Save changes')
            ->assertSee('>Needs more garlic</textarea>', false);
    }

    public function test_edit_mode_is_ignored_for_someone_elses_comment(): void
    {
        $comment = Comment::factory()->create();

        $this->actingAs(User::factory()->admin()->create())
            ->get(route('recipes.show', ['recipe' => $comment->recipe, 'edit_comment' => $comment->id]))
            ->assertOk()
            ->assertDontSee('id="edit-comment-'.$comment->id.'"', false)
            ->assertDontSee('Save changes');
    }

    public function test_comments_are_paginated_ten_per_page(): void
    {
        $recipe = Recipe::factory()->create();
        Comment::factory()->for($recipe)->count(11)->create();

        $this->get(route('recipes.show', $recipe))
            ->assertOk()
            ->assertSeeInOrder(['Showing 1&ndash;10 of 11', 'comments'], false)
            ->assertSee('comments_page=2', false);
    }
}
