<x-layouts.app :title="$recipe->title">
    @php
        $imageUrl = $recipe->image ? asset('storage/'.$recipe->image) : asset('images/recipe-placeholder.svg');
        $dialogId = 'delete-recipe-'.$recipe->id;
    @endphp

    <div class="mx-auto w-full max-w-4xl">
        <a href="{{ route('recipes.index') }}"
            class="inline-flex items-center gap-2 rounded-lg text-sm font-semibold text-yummy-muted transition-colors hover:text-yummy-primary focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-yummy-primary focus-visible:ring-offset-2">
            <x-ui.icon name="arrow-left" class="size-4" />
            Back to Recipes
        </a>

        <img src="{{ $imageUrl }}" alt="{{ $recipe->title }}"
            class="mt-4 aspect-[16/9] w-full rounded-xl border border-yummy-border object-cover shadow-card" />

        <div class="mt-5 flex flex-wrap items-center justify-between gap-3">
            <div class="flex flex-wrap gap-2">
                <x-ui.badge type="category" :value="$recipe->category" />
                <x-ui.badge type="difficulty" :value="$recipe->difficulty" />
            </div>

            <x-recipes.favorite-button :recipe="$recipe" :is-favorite="$isFavorite" variant="pill" />
        </div>

        <h1 class="mt-3 font-display text-[32px] font-bold leading-[1.15] text-yummy-text sm:text-[40px]">
            {{ $recipe->title }}
        </h1>

        <div class="mt-3 flex flex-wrap items-center gap-x-5 gap-y-2">
            <p class="flex items-center gap-2 text-sm font-medium text-yummy-muted">
                <x-ui.icon name="clock" class="size-4 text-yummy-primary" />
                {{ $recipe->prep_time }} {{ Str::plural('min', $recipe->prep_time) }}
            </p>

            <x-recipes.rating-summary :average="$recipe->ratings_avg_score" :count="$recipe->ratings_count" size="lg" />

            <p class="flex items-center gap-2 text-sm font-medium text-yummy-muted">
                <x-ui.icon name="message-circle" class="size-4 text-yummy-primary" />
                <a href="#comments"
                    class="rounded transition-colors hover:text-yummy-primary focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-yummy-primary focus-visible:ring-offset-2">
                    {{ $recipe->comments_count }} {{ Str::plural('comment', $recipe->comments_count) }}
                </a>
            </p>
        </div>

        <section aria-labelledby="instructions-heading" class="mt-8 rounded-xl border border-yummy-border bg-white p-5 shadow-card sm:p-7">
            <h2 id="instructions-heading" class="font-display text-2xl font-bold text-yummy-text">Instructions</h2>

            <div class="mt-3 text-base leading-relaxed text-yummy-text">
                {!! nl2br(e($recipe->instructions)) !!}
            </div>
        </section>

        <x-recipes.rating-panel :recipe="$recipe" :user-score="$userScore" />

        <x-recipes.comments :recipe="$recipe" :comments="$comments" :editing-comment-id="$editingCommentId" />

        <p class="mt-4 text-xs text-yummy-muted">
            Created {{ $recipe->created_at->format('M j, Y') }}
            <span aria-hidden="true">&middot;</span>
            Updated {{ $recipe->updated_at->format('M j, Y') }}
        </p>

        <div class="mt-8 flex flex-wrap items-center justify-end gap-3 border-t border-yummy-border pt-6">
            @can('update', $recipe)
                <x-ui.button :href="route('recipes.edit', $recipe)" icon="pencil">
                    Edit Recipe
                </x-ui.button>
            @endcan

            @can('delete', $recipe)
                <x-ui.button type="button" variant="danger" icon="trash-2" data-dialog-target="{{ $dialogId }}">
                    Delete Recipe
                </x-ui.button>
            @endcan
        </div>
    </div>

    @can('delete', $recipe)
        <x-ui.confirm-dialog :id="$dialogId" :title="$recipe->title" :action="route('recipes.destroy', $recipe)"
            confirm-label="Delete Recipe" />
    @endcan
</x-layouts.app>
