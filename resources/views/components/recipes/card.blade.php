@props(['recipe'])

@php
    $imageUrl = $recipe->image ? asset('storage/'.$recipe->image) : asset('images/recipe-placeholder.svg');
    $dialogId = 'delete-recipe-'.$recipe->id;
@endphp

<article id="recipe-{{ $recipe->id }}"
    class="flex scroll-mt-24 flex-col overflow-hidden rounded-xl border border-yummy-border bg-white shadow-card transition-shadow hover:shadow-card-hover">
    <div class="relative">
        <img src="{{ $imageUrl }}" alt="{{ $recipe->title }}" loading="lazy"
            class="aspect-[4/3] w-full object-cover" />

        <x-recipes.favorite-button :recipe="$recipe" :is-favorite="(bool) $recipe->is_favorite" class="absolute right-3 top-3" />
    </div>

    <div class="flex flex-1 flex-col gap-3 p-4">
        <div class="flex flex-wrap gap-2">
            <x-ui.badge type="category" :value="$recipe->category" />
            <x-ui.badge type="difficulty" :value="$recipe->difficulty" />
        </div>

        <h3 class="font-display text-xl font-bold leading-[1.3] text-yummy-text">
            <a href="{{ route('recipes.show', $recipe) }}"
                class="rounded transition-colors hover:text-yummy-primary focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-yummy-primary focus-visible:ring-offset-2">
                {{ $recipe->title }}
            </a>
        </h3>

        <x-recipes.rating-summary :average="$recipe->ratings_avg_score" :count="$recipe->ratings_count" />

        <p class="flex items-center gap-2 text-sm text-yummy-muted">
            <x-ui.icon name="clock" class="size-4 text-yummy-primary" />
            {{ $recipe->prep_time }} {{ Str::plural('min', $recipe->prep_time) }}
        </p>

        <div class="mt-auto flex items-center justify-between gap-2 border-t border-yummy-border pt-3 text-sm font-semibold">
            <a href="{{ route('recipes.show', $recipe) }}"
                class="inline-flex items-center gap-1.5 rounded text-yummy-muted transition-colors hover:text-yummy-primary focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-yummy-primary focus-visible:ring-offset-2">
                <x-ui.icon name="eye" class="size-4" />
                View
            </a>

            @can('update', $recipe)
            <a href="{{ route('recipes.edit', $recipe) }}"
                class="inline-flex items-center gap-1.5 rounded text-yummy-primary transition-colors hover:text-yummy-primary-hover focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-yummy-primary focus-visible:ring-offset-2">
                <x-ui.icon name="pencil" class="size-4" />
                Edit
            </a>
            @endcan

            @can('delete', $recipe)
            <button type="button" data-dialog-target="{{ $dialogId }}"
                class="inline-flex items-center gap-1.5 rounded text-yummy-danger transition-colors hover:text-red-700 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-yummy-danger focus-visible:ring-offset-2">
                <x-ui.icon name="trash-2" class="size-4" />
                Delete
            </button>
            @endcan
        </div>
    </div>
</article>

@can('delete', $recipe)
    <x-ui.confirm-dialog :id="$dialogId" :title="$recipe->title" :action="route('recipes.destroy', $recipe)" />
@endcan
