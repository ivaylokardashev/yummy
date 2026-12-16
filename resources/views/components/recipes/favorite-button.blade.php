@props(['recipe', 'isFavorite' => false, 'variant' => 'icon'])

@php
    $label = $isFavorite ? "Remove {$recipe->title} from favorites" : "Save {$recipe->title} to favorites";

    $classes = $variant === 'pill'
        ? [
            'inline-flex items-center gap-2 rounded-full border px-4 py-2 text-sm font-semibold transition-colors',
            'focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-yummy-primary focus-visible:ring-offset-2',
            'border-[#F2D3C6] bg-[#FBF3EA] text-yummy-primary hover:border-yummy-primary' => $isFavorite,
            'border-yummy-border bg-white text-yummy-text hover:border-yummy-primary hover:text-yummy-primary' => ! $isFavorite,
        ]
        : [
            'flex size-10 items-center justify-center rounded-full bg-white/90 shadow-[0_2px_8px_rgba(30,41,59,0.15)] transition hover:scale-105 hover:text-yummy-primary',
            'focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-yummy-primary focus-visible:ring-offset-2',
            'text-yummy-primary' => $isFavorite,
            'text-yummy-text' => ! $isFavorite,
        ];

    $iconClass = ($variant === 'pill' ? 'size-4' : 'size-5').($isFavorite ? ' fill-current' : '');
@endphp

@guest
    <a href="{{ route('recipes.save', $recipe) }}" aria-label="{{ $label }}" {{ $attributes->class($classes) }}>
        <x-ui.icon name="heart" :class="$iconClass" />
        @if ($variant === 'pill')
            Save to favorites
        @endif
    </a>
@else
    <form method="POST" action="{{ $isFavorite ? route('recipes.favorite.destroy', $recipe) : route('recipes.favorite.store', $recipe) }}"
        {{ $attributes->only('class') }}>
        @csrf
        @if ($isFavorite)
            @method('DELETE')
        @endif

        <button type="submit" aria-pressed="{{ $isFavorite ? 'true' : 'false' }}" aria-label="{{ $label }}" @class($classes)>
            <x-ui.icon name="heart" :class="$iconClass" />
            @if ($variant === 'pill')
                {{ $isFavorite ? 'Saved' : 'Save to favorites' }}
            @endif
        </button>
    </form>
@endguest
