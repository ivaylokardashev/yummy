<x-layouts.app title="Our Recipe Collection">
    <section aria-labelledby="catalog-heading" class="relative">
        <x-ui.icon name="chef-hat"
            class="pointer-events-none absolute -top-2 right-0 hidden size-24 text-yummy-primary/10 sm:block lg:size-32" />

        <div class="relative">
            <h1 id="catalog-heading" class="font-display text-[32px] font-bold leading-[1.2] text-yummy-text sm:text-[40px]">
                Our Recipe Collection
            </h1>
            <p class="mt-2 text-base text-yummy-muted">Discover delicious recipes for every occasion</p>
            <p class="mt-2 text-sm font-medium text-yummy-muted">
                {{ $recipes->total() }} {{ Str::plural('recipe', $recipes->total()) }}
            </p>
        </div>

        <form method="GET" action="{{ route('recipes.index') }}" role="search" class="mt-6">
            @if ($category !== '')
                <input type="hidden" name="category" value="{{ $category }}">
            @endif

            <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
                <div class="relative w-full lg:max-w-sm">
                    <x-ui.icon name="search"
                        class="pointer-events-none absolute left-3 top-1/2 size-4 -translate-y-1/2 text-yummy-muted" />

                    <input type="search" name="search" value="{{ $search }}" placeholder="Search recipes..."
                        aria-label="Search recipes"
                        class="w-full rounded-lg border border-yummy-border bg-white py-3 pl-10 pr-4 text-sm text-yummy-text transition-colors placeholder:text-yummy-muted focus:border-yummy-primary focus:outline-none focus:ring-2 focus:ring-yummy-primary/20" />
                </div>

                <div class="flex flex-wrap items-center gap-2" role="group" aria-label="Filter recipes by category">
                    <button type="submit" name="category" value=""
                        @if ($category === '') aria-current="true" @endif
                        @class([
                            'rounded-full border px-4 py-2 text-xs font-semibold transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-yummy-primary focus-visible:ring-offset-2',
                            'border-yummy-primary bg-yummy-primary text-white' => $category === '',
                            'border-yummy-border bg-white text-yummy-text hover:border-yummy-primary hover:text-yummy-primary' => $category !== '',
                        ])>
                        All
                    </button>

                    @foreach (\App\Models\Recipe::CATEGORIES as $option)
                        <button type="submit" name="category" value="{{ $option }}"
                            @if ($category === $option) aria-current="true" @endif
                            @class([
                                'rounded-full border px-4 py-2 text-xs font-semibold transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-yummy-primary focus-visible:ring-offset-2',
                                'border-yummy-primary bg-yummy-primary text-white' => $category === $option,
                                'border-yummy-border bg-white text-yummy-text hover:border-yummy-primary hover:text-yummy-primary' => $category !== $option,
                            ])>
                            {{ $option }}
                        </button>
                    @endforeach
                </div>
            </div>
        </form>
    </section>

    @if ($recipes->isEmpty())
        <section class="mt-10" aria-labelledby="empty-heading">
            @if ($search !== '' || $category !== '')
                <div class="rounded-xl border border-yummy-border bg-white px-6 py-14 text-center shadow-card">
                    <span class="mx-auto flex size-16 items-center justify-center rounded-full bg-yummy-background text-yummy-primary">
                        <x-ui.icon name="search" class="size-8" />
                    </span>
                    <h2 id="empty-heading" class="mt-4 font-display text-2xl font-bold text-yummy-text">No recipes found</h2>
                    <p class="mt-2 text-sm text-yummy-muted">Try a different search term or category.</p>
                    <x-ui.button :href="route('recipes.index')" variant="secondary" class="mt-6">Clear filters</x-ui.button>
                </div>
            @else
                <div class="rounded-xl border border-yummy-border bg-white px-6 py-14 text-center shadow-card">
                    <span class="relative mx-auto flex size-24 items-center justify-center rounded-full bg-[#FBF3EA] text-yummy-primary">
                        <x-ui.icon name="book-open" class="size-12" />
                        <span class="absolute -right-1 -top-1 flex size-9 items-center justify-center rounded-full border-4 border-white bg-yummy-primary text-white">
                            <x-ui.icon name="chef-hat" class="size-4" />
                        </span>
                    </span>

                    <h2 id="empty-heading" class="mt-5 font-display text-2xl font-bold text-yummy-text">No recipes yet</h2>
                    @can('create', App\Models\Recipe::class)
                        <p class="mt-2 text-sm text-yummy-muted">Start by adding your first delicious recipe!</p>
                        <x-ui.button :href="route('recipes.create')" icon="plus" class="mt-6">Add Your First Recipe</x-ui.button>
                    @else
                        <p class="mt-2 text-sm text-yummy-muted">Check back soon for delicious new recipes.</p>
                    @endcan
                </div>
            @endif
        </section>
    @else
        <section aria-label="Recipe cards" class="mt-8 grid grid-cols-1 gap-6 md:grid-cols-2 xl:grid-cols-3">
            @foreach ($recipes as $recipe)
                <x-recipes.card :recipe="$recipe" />
            @endforeach
        </section>

        <div class="mt-8 flex flex-col items-center gap-4 border-t border-yummy-border pt-6 sm:flex-row sm:justify-between">
            <p class="text-sm text-yummy-muted">
                Showing {{ $recipes->firstItem() }}&ndash;{{ $recipes->lastItem() }} of {{ $recipes->total() }}
                {{ Str::plural('recipe', $recipes->total()) }}
            </p>

            <div>
                {{ $recipes->links() }}
            </div>
        </div>
    @endif
</x-layouts.app>
