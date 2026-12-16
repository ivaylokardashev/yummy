@props(['recipe', 'comments', 'editingCommentId' => null])

@php
    $textareaClasses = 'w-full min-h-24 resize-y rounded-lg border bg-white px-3 py-2.5 text-sm text-yummy-text transition-colors placeholder:text-yummy-muted focus:outline-none focus:ring-2';
    $newCommentHasErrors = $errors->has('body');
@endphp

<section id="comments" aria-labelledby="comments-heading"
    class="mt-6 scroll-mt-24 rounded-xl border border-yummy-border bg-white p-5 shadow-card sm:px-7 sm:py-6">
    <h2 id="comments-heading" class="flex items-center gap-2.5 font-display text-2xl font-bold text-yummy-text">
        <x-ui.icon name="message-circle" class="size-5.5 text-yummy-primary" />
        Comments
        <span class="rounded-full bg-slate-100 px-2.5 py-0.5 font-sans text-[13px] font-semibold text-slate-700">{{ $comments->total() }}</span>
    </h2>

    @guest
        <div class="mt-4 flex flex-wrap items-center justify-between gap-3 rounded-lg border border-yummy-border bg-yummy-background px-4 py-3.5">
            <p class="text-sm text-yummy-muted">Log in to join the conversation.</p>
            <x-ui.button :href="route('recipes.comment', $recipe)" variant="neutral" size="sm" icon="log-in">Log in to comment</x-ui.button>
        </div>
    @else
        <form method="POST" action="{{ route('recipes.comments.store', $recipe) }}" class="mt-4 flex gap-3">
            @csrf

            <span aria-hidden="true" class="hidden size-9 shrink-0 items-center justify-center rounded-full bg-[#FBF3EA] text-[13px] font-bold text-yummy-primary sm:flex">{{ auth()->user()->initials() }}</span>

            <div class="min-w-0 flex-1">
                <label for="comment-body" class="mb-1.5 block text-sm font-semibold text-yummy-text">Add a comment</label>
                <textarea id="comment-body" name="body" rows="3" maxlength="1000"
                    placeholder="Share a tip, a swap or how it turned out…"
                    aria-describedby="{{ $newCommentHasErrors ? 'comment-body-error ' : '' }}comment-body-help"
                    @if ($newCommentHasErrors) aria-invalid="true" @endif
                    @class([
                        $textareaClasses,
                        'border-yummy-border focus:border-yummy-primary focus:ring-yummy-primary/20' => ! $newCommentHasErrors,
                        'border-red-500 focus:border-red-500 focus:ring-red-500/20' => $newCommentHasErrors,
                    ])>{{ $errors->updateComment->any() ? '' : old('body') }}</textarea>

                @error('body')
                    <p id="comment-body-error" class="mt-1.5 flex items-center gap-1.5 text-xs font-medium text-red-700">
                        <x-ui.icon name="circle-alert" class="size-4" />
                        {{ $message }}
                    </p>
                @enderror

                <div class="mt-2 flex flex-wrap items-center justify-between gap-2">
                    <p id="comment-body-help" class="text-xs text-yummy-muted">Up to 1,000 characters.</p>
                    <x-ui.button type="submit" icon="send" class="w-full sm:w-auto">Post comment</x-ui.button>
                </div>
            </div>
        </form>
    @endguest

    @if ($comments->isEmpty())
        <div class="px-3 pb-2 pt-7 text-center">
            <span class="inline-flex size-14 items-center justify-center rounded-full bg-[#FBF3EA] text-yummy-primary">
                <x-ui.icon name="message-circle" class="size-6.5" />
            </span>
            <p class="mt-2.5 font-display text-xl font-bold text-yummy-text">No comments yet</p>
            <p class="text-sm text-yummy-muted">Be the first to share a tip or how it turned out.</p>
        </div>
    @else
        <ol aria-label="Comments, newest first" class="mt-5 border-t border-yummy-border">
            @foreach ($comments as $comment)
                @php
                    $isEditing = $comment->id === $editingCommentId;
                    $isHighlighted = session('highlightComment') === $comment->id;
                    $isByRecipeAuthor = $recipe->user_id !== null && $comment->user_id === $recipe->user_id;
                @endphp

                <li id="comment-{{ $comment->id }}" @class([
                    'flex scroll-mt-24 gap-3 border-b border-yummy-border py-4 last:border-b-0 last:pb-0',
                    '-mx-3 rounded-lg bg-[#FFFBF7] px-3' => $isHighlighted,
                ])>
                    <span aria-hidden="true" class="flex size-9 shrink-0 items-center justify-center rounded-full bg-[#FBF3EA] text-[13px] font-bold text-yummy-primary">{{ $comment->user->initials() }}</span>

                    <div class="min-w-0 flex-1">
                        <div class="flex flex-wrap items-center gap-x-2 gap-y-1">
                            <span class="font-semibold text-yummy-text">{{ $comment->user->name }}</span>

                            @if ($isByRecipeAuthor)
                                <span class="rounded-full bg-[#FBF3EA] px-2 py-px text-[11px] font-semibold text-yummy-primary">Recipe author</span>
                            @endif

                            @if ($isEditing)
                                <span class="text-xs text-yummy-muted">Editing your comment</span>
                            @else
                                <time datetime="{{ $comment->created_at->toIso8601String() }}" title="{{ $comment->created_at->format('M j, Y \a\t H:i') }}"
                                    class="text-xs text-yummy-muted">{{ $comment->created_at->diffForHumans() }}</time>

                                @if ($comment->wasEdited())
                                    <span class="text-xs text-yummy-muted">&middot; edited</span>
                                @endif
                            @endif
                        </div>

                        @if ($isEditing)
                            @php($editHasErrors = $errors->updateComment->has('body'))
                            <form method="POST" action="{{ route('comments.update', $comment) }}" class="mt-2">
                                @csrf
                                @method('PATCH')

                                <label for="edit-comment-{{ $comment->id }}" class="sr-only">Edit your comment</label>
                                <textarea id="edit-comment-{{ $comment->id }}" name="body" rows="3" maxlength="1000"
                                    @if ($editHasErrors) aria-invalid="true" aria-describedby="edit-comment-{{ $comment->id }}-error" @endif
                                    @class([
                                        $textareaClasses,
                                        'border-yummy-border focus:border-yummy-primary focus:ring-yummy-primary/20' => ! $editHasErrors,
                                        'border-red-500 focus:border-red-500 focus:ring-red-500/20' => $editHasErrors,
                                    ])>{{ $errors->updateComment->any() ? old('body') : $comment->body }}</textarea>

                                @if ($editHasErrors)
                                    <p id="edit-comment-{{ $comment->id }}-error" class="mt-1.5 flex items-center gap-1.5 text-xs font-medium text-red-700">
                                        <x-ui.icon name="circle-alert" class="size-4" />
                                        {{ $errors->updateComment->first('body') }}
                                    </p>
                                @endif

                                <div class="mt-2 flex justify-end gap-2">
                                    <x-ui.button :href="route('recipes.show', $recipe).'#comment-'.$comment->id" variant="neutral" size="sm">Cancel</x-ui.button>
                                    <x-ui.button type="submit" size="sm" icon="check">Save changes</x-ui.button>
                                </div>
                            </form>
                        @else
                            <p class="mt-1 text-[15px] leading-relaxed text-yummy-text [overflow-wrap:anywhere]">{!! nl2br(e($comment->body)) !!}</p>

                            @canany(['update', 'delete'], $comment)
                                <div class="-ml-1.5 mt-1.5 flex gap-1">
                                    @can('update', $comment)
                                        <a href="{{ route('recipes.show', ['recipe' => $recipe, 'edit_comment' => $comment->id]) }}#comment-{{ $comment->id }}"
                                            aria-label="Edit your comment"
                                            class="inline-flex items-center gap-1.5 rounded-md px-1.5 py-1 text-[13px] font-semibold text-yummy-muted transition-colors hover:text-yummy-primary focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-yummy-primary">
                                            <x-ui.icon name="pencil" class="size-4" />
                                            Edit
                                        </a>
                                    @endcan

                                    @can('delete', $comment)
                                        <button type="button" data-dialog-target="delete-comment-{{ $comment->id }}"
                                            aria-label="{{ $comment->user_id === auth()->id() ? 'Delete your comment' : 'Delete comment by '.$comment->user->name }}"
                                            class="inline-flex items-center gap-1.5 rounded-md px-1.5 py-1 text-[13px] font-semibold text-yummy-muted transition-colors hover:text-yummy-danger focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-yummy-danger">
                                            <x-ui.icon name="trash-2" class="size-4" />
                                            Delete
                                        </button>
                                    @endcan
                                </div>
                            @endcanany
                        @endif
                    </div>
                </li>
            @endforeach
        </ol>

        @foreach ($comments as $comment)
            @can('delete', $comment)
                <x-ui.confirm-dialog :id="'delete-comment-'.$comment->id" :action="route('comments.destroy', $comment)"
                    message="Do you really want to delete this comment?" confirm-label="Delete comment" />
            @endcan
        @endforeach

        <div class="mt-4 flex flex-col items-center gap-3 sm:flex-row sm:justify-between">
            <p class="text-[13px] text-yummy-muted">
                Showing {{ $comments->firstItem() }}&ndash;{{ $comments->lastItem() }} of {{ $comments->total() }}
                {{ Str::plural('comment', $comments->total()) }}
            </p>

            <div>{{ $comments->links() }}</div>
        </div>
    @endif
</section>
