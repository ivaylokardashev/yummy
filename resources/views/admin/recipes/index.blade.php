<x-layouts.app :title="(auth()->user()->isAdmin() ? 'Admin' : 'Editor').' · Recipes'">
    <x-admin.header active="recipes" />

    <div class="mb-4 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <form method="GET" action="{{ route('admin.recipes.index') }}" role="search" class="flex flex-1 flex-wrap gap-2.5">
            <div class="relative min-w-0 flex-1 sm:max-w-sm">
                <x-ui.icon name="search"
                    class="pointer-events-none absolute left-3 top-1/2 size-4 -translate-y-1/2 text-yummy-muted" />

                <input type="search" name="search" value="{{ $search }}" placeholder="Search recipes..."
                    aria-label="Search recipes"
                    class="w-full rounded-lg border border-yummy-border bg-white py-2.5 pl-10 pr-4 text-sm text-yummy-text transition-colors placeholder:text-yummy-muted focus:border-yummy-primary focus:outline-none focus:ring-2 focus:ring-yummy-primary/20" />
            </div>

            <x-ui.button type="submit" variant="neutral">Search</x-ui.button>
        </form>

        @can('create', App\Models\Recipe::class)
            <x-ui.button :href="route('recipes.create')" icon="plus">Add New Recipe</x-ui.button>
        @endcan
    </div>

    @if ($recipes->isEmpty())
        <section class="rounded-xl border border-yummy-border bg-white px-4 py-12 text-center shadow-card">
            <span class="inline-flex size-16 items-center justify-center rounded-full bg-[#FBF3EA] text-yummy-primary">
                <x-ui.icon name="search-x" class="size-7.5" />
            </span>

            <h2 class="mt-3 font-display text-[22px] font-bold text-yummy-text">No recipes found</h2>

            @if ($search !== '')
                <p class="mt-1 text-sm text-yummy-muted">Nothing matches &ldquo;{{ $search }}&rdquo;. Try another search.</p>
                <x-ui.button :href="route('admin.recipes.index')" variant="neutral" class="mt-4">Clear search</x-ui.button>
            @else
                <p class="mt-1 text-sm text-yummy-muted">There are no recipes yet.</p>
            @endif
        </section>
    @else
        {{-- Desktop and tablet: table --}}
        <div class="hidden overflow-x-auto rounded-xl border border-yummy-border bg-white shadow-card md:block">
            <table class="w-full border-collapse text-sm">
                <caption class="sr-only">Recipes</caption>
                <thead>
                    <tr class="border-b border-yummy-border bg-[#FBFAF7] text-left text-xs font-bold uppercase tracking-wider text-yummy-muted">
                        <th scope="col" class="px-4 py-3">Recipe</th>
                        <th scope="col" class="px-4 py-3">Category</th>
                        <th scope="col" class="px-4 py-3">Difficulty</th>
                        <th scope="col" class="px-4 py-3">Author</th>
                        <th scope="col" class="px-4 py-3">Updated</th>
                        <th scope="col" class="px-4 py-3 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-yummy-border">
                    @foreach ($recipes as $recipe)
                        <tr class="transition-colors hover:bg-[#FDFBF8]">
                            <td class="px-4 py-3">
                                <div class="flex items-center gap-3">
                                    <img src="{{ $recipe->image ? asset('storage/'.$recipe->image) : asset('images/recipe-placeholder.svg') }}"
                                        alt="" loading="lazy" class="size-12 shrink-0 rounded-lg bg-[#F3EEE6] object-cover" />
                                    <div>
                                        <p class="font-semibold text-yummy-text">{{ $recipe->title }}</p>
                                        <p class="text-[13px] text-yummy-muted">{{ $recipe->prep_time }} {{ Str::plural('min', $recipe->prep_time) }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 py-3"><x-ui.badge type="category" :value="$recipe->category" class="!py-1" /></td>
                            <td class="px-4 py-3"><x-ui.badge type="difficulty" :value="$recipe->difficulty" class="!py-1" /></td>
                            <td @class(['px-4 py-3', 'text-yummy-muted' => ! $recipe->author])>{{ $recipe->author?->name ?? '—' }}</td>
                            <td class="whitespace-nowrap px-4 py-3 text-[13px] text-yummy-muted">{{ $recipe->updated_at->format('M j, Y') }}</td>
                            <td class="px-4 py-3">
                                <div class="flex justify-end gap-1">
                                    <a href="{{ route('recipes.show', $recipe) }}" aria-label="View {{ $recipe->title }}"
                                        class="inline-flex size-9 items-center justify-center rounded-lg text-yummy-muted transition-colors hover:bg-[#FBF3EA] hover:text-yummy-primary focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-yummy-primary">
                                        <x-ui.icon name="eye" class="size-4.5" />
                                    </a>

                                    @can('update', $recipe)
                                        <a href="{{ route('recipes.edit', $recipe) }}" aria-label="Edit {{ $recipe->title }}"
                                            class="inline-flex size-9 items-center justify-center rounded-lg text-yummy-muted transition-colors hover:bg-[#FBF3EA] hover:text-yummy-primary focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-yummy-primary">
                                            <x-ui.icon name="pencil" class="size-4.5" />
                                        </a>
                                    @endcan

                                    @can('delete', $recipe)
                                        <button type="button" data-dialog-target="delete-recipe-{{ $recipe->id }}" aria-label="Delete {{ $recipe->title }}"
                                            class="inline-flex size-9 items-center justify-center rounded-lg text-yummy-muted transition-colors hover:bg-red-50 hover:text-yummy-danger focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-yummy-danger">
                                            <x-ui.icon name="trash-2" class="size-4.5" />
                                        </button>
                                    @endcan
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{-- Mobile: cards --}}
        <ul class="space-y-3 md:hidden" aria-label="Recipes">
            @foreach ($recipes as $recipe)
                <li class="rounded-xl border border-yummy-border bg-white p-3.5 shadow-card">
                    <div class="flex items-center gap-3">
                        <img src="{{ $recipe->image ? asset('storage/'.$recipe->image) : asset('images/recipe-placeholder.svg') }}"
                            alt="" loading="lazy" class="size-12 shrink-0 rounded-lg bg-[#F3EEE6] object-cover" />
                        <div class="min-w-0">
                            <p class="truncate font-semibold text-yummy-text">{{ $recipe->title }}</p>
                            <p class="text-[13px] text-yummy-muted">
                                by {{ $recipe->author?->name ?? '—' }} &middot; {{ $recipe->updated_at->format('M j, Y') }}
                            </p>
                        </div>
                    </div>

                    <div class="my-2.5 flex flex-wrap gap-1.5">
                        <x-ui.badge type="category" :value="$recipe->category" class="!py-1" />
                        <x-ui.badge type="difficulty" :value="$recipe->difficulty" class="!py-1" />
                    </div>

                    <div class="flex gap-2 border-t border-yummy-border pt-2.5">
                        <x-ui.button :href="route('recipes.show', $recipe)" variant="neutral" size="sm" icon="eye" class="flex-1">View</x-ui.button>

                        @can('update', $recipe)
                            <x-ui.button :href="route('recipes.edit', $recipe)" variant="neutral" size="sm" icon="pencil" class="flex-1">Edit</x-ui.button>
                        @endcan

                        @can('delete', $recipe)
                            <x-ui.button variant="neutral" size="sm" icon="trash-2" class="flex-1 !text-yummy-danger"
                                data-dialog-target="delete-recipe-{{ $recipe->id }}">Delete</x-ui.button>
                        @endcan
                    </div>
                </li>
            @endforeach
        </ul>

        @foreach ($recipes as $recipe)
            @can('delete', $recipe)
                <x-ui.confirm-dialog :id="'delete-recipe-'.$recipe->id" :title="$recipe->title" :action="route('recipes.destroy', $recipe)" />
            @endcan
        @endforeach

        <div class="mt-4 flex flex-col items-center gap-4 sm:flex-row sm:justify-between">
            <p class="text-sm text-yummy-muted">
                Showing {{ $recipes->firstItem() }}&ndash;{{ $recipes->lastItem() }} of {{ $recipes->total() }}
                {{ Str::plural('recipe', $recipes->total()) }}
            </p>

            <div>{{ $recipes->links() }}</div>
        </div>
    @endif
</x-layouts.app>
