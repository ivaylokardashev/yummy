<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCommentRequest;
use App\Http\Requests\UpdateCommentRequest;
use App\Models\Comment;
use App\Models\Recipe;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;

class CommentController extends Controller
{
    /**
     * Send a signed-in user to the comments of the recipe.
     *
     * Guests are sent to log in first and return here afterwards.
     */
    public function create(Recipe $recipe): RedirectResponse
    {
        return redirect()->to(route('recipes.show', $recipe).'#comments');
    }

    /**
     * Post a new comment on the recipe.
     */
    public function store(StoreCommentRequest $request, Recipe $recipe): RedirectResponse
    {
        $comment = $recipe->comments()->make($request->validated());
        $comment->user()->associate($request->user());
        $comment->save();

        return redirect()
            ->to(route('recipes.show', $recipe).'#comment-'.$comment->id)
            ->with('success', 'Your comment was posted.')
            ->with('highlightComment', $comment->id);
    }

    /**
     * Save changes to the signed-in user's own comment.
     */
    public function update(UpdateCommentRequest $request, Comment $comment): RedirectResponse
    {
        $comment->update($request->validated());

        return redirect()
            ->to(route('recipes.show', $comment->recipe_id).'#comment-'.$comment->id)
            ->with('success', 'Your comment was updated.');
    }

    /**
     * Delete a comment (its author or an admin).
     */
    public function destroy(Comment $comment): RedirectResponse
    {
        Gate::authorize('delete', $comment);

        $comment->delete();

        return redirect()
            ->to(route('recipes.show', $comment->recipe_id).'#comments')
            ->with('success', 'The comment was deleted.');
    }
}
