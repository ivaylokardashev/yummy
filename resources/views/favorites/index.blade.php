<x-layouts.app title="My Favorites">
    <section aria-labelledby="favorites-heading">
        <h1 id="favorites-heading" class="font-display text-[32px] font-bold leading-[1.2] text-yummy-text sm:text-[40px]">
            My Favorites
        </h1>
        <p class="mt-2 text-base text-yummy-muted">Recipes you've saved to cook again.</p>
        <p class="mt-2 text-sm font-medium text-yummy-muted">
            {{ $recipes->total() }} saved {{ Str::plural('recipe', $recipes->total()) }}
        </p>
    </section>

    @if ($recipes->isEmpty())
        <section class="mt-8 rounded-xl border border-yummy-border bg-white px-4 py-12 text-center shadow-card">
            <span class="inline-flex size-18 items-center justify-center rounded-full bg-[#FBF3EA] text-yummy-primary">
                <x-ui.icon name="heart" class="size-8" />
            </span>

            <h2 class="mt-3.5 font-display text-2xl font-bold text-yummy-text">No favorites yet</h2>
            <p class="mt-1 text-sm text-yummy-muted">Tap the heart on any recipe to save it here.</p>

            <x-ui.button :href="route('recipes.index')" icon="book-open" class="mt-5">Browse recipes</x-ui.button>
        </section>
    @else
        <section aria-label="Favorite recipes" class="mt-8 grid grid-cols-1 gap-6 md:grid-cols-2 xl:grid-cols-3">
            @foreach ($recipes as $recipe)
                <x-recipes.card :recipe="$recipe" />
            @endforeach
        </section>

        <div class="mt-8 flex flex-col items-center gap-4 border-t border-yummy-border pt-6 sm:flex-row sm:justify-between">
            <p class="text-sm text-yummy-muted">
                Showing {{ $recipes->firstItem() }}&ndash;{{ $recipes->lastItem() }} of {{ $recipes->total() }}
                saved {{ Str::plural('recipe', $recipes->total()) }}
            </p>

            <div>{{ $recipes->links() }}</div>
        </div>
    @endif
</x-layouts.app>
