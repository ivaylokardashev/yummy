@props(['active'])

@php
    $isAdmin = auth()->user()->isAdmin();

    $tabs = [
        ['key' => 'recipes', 'label' => 'Recipes', 'icon' => 'book-open', 'route' => 'admin.recipes.index', 'count' => $recipeCount],
    ];

    if ($userCount !== null) {
        $tabs[] = ['key' => 'users', 'label' => 'Users', 'icon' => 'users', 'route' => 'admin.users.index', 'count' => $userCount];
    }
@endphp

<div>
    <h1 class="flex items-center gap-2.5 font-display text-[32px] font-bold leading-[1.2] text-yummy-text">
        <x-ui.icon :name="$isAdmin ? 'shield-check' : 'settings'" class="size-7 text-yummy-primary" />
        {{ $isAdmin ? 'Admin' : 'Editor' }}
    </h1>
    <p class="mt-1 text-[15px] text-yummy-muted">{{ $isAdmin ? 'Manage recipes and who can edit them.' : 'Add and edit recipes.' }}</p>

    <nav aria-label="Admin sections" class="mb-5 mt-6 flex gap-1 overflow-x-auto border-b border-yummy-border">
        @foreach ($tabs as $tab)
            @php($isActive = $tab['key'] === $active)
            <a href="{{ route($tab['route']) }}" @if ($isActive) aria-current="page" @endif
                @class([
                    '-mb-px inline-flex items-center gap-2 whitespace-nowrap rounded-t border-b-2 px-3.5 py-2.5 text-sm font-semibold transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-inset focus-visible:ring-yummy-primary',
                    'border-yummy-primary text-yummy-primary' => $isActive,
                    'border-transparent text-yummy-muted hover:text-yummy-primary' => ! $isActive,
                ])>
                <x-ui.icon :name="$tab['icon']" class="size-4" />
                {{ $tab['label'] }}
                <span @class([
                    'rounded-full px-2 text-xs',
                    'bg-[#FBF3EA] text-yummy-primary' => $isActive,
                    'bg-slate-100 text-slate-700' => ! $isActive,
                ])>{{ $tab['count'] }}</span>
            </a>
        @endforeach
    </nav>
</div>
