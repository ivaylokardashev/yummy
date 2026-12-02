@props(['variant' => 'primary', 'href' => null, 'type' => 'button', 'icon' => null, 'size' => 'md'])

@php
    $variants = [
        'primary' => 'bg-yummy-primary text-white shadow-sm hover:bg-yummy-primary-hover focus-visible:ring-yummy-primary',
        'secondary' => 'border-2 border-yummy-primary bg-white text-yummy-primary hover:bg-orange-50 focus-visible:ring-yummy-primary',
        'danger' => 'bg-yummy-danger text-white hover:bg-red-700 focus-visible:ring-yummy-danger',
        'neutral' => 'border border-yummy-border bg-white text-yummy-text hover:bg-yummy-background focus-visible:ring-yummy-primary',
    ];

    $sizes = [
        'md' => 'px-5 py-3 text-sm',
        'sm' => 'px-3.5 py-2 text-xs sm:px-4 sm:text-sm',
    ];

    $classes = [
        'inline-flex items-center justify-center gap-2 rounded-lg font-semibold transition-colors',
        'focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-offset-2',
        'disabled:cursor-not-allowed disabled:opacity-50',
        $sizes[$size] ?? $sizes['md'],
        $variants[$variant] ?? $variants['primary'],
    ];
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->class($classes) }}>
        @if ($icon)
            <x-ui.icon :name="$icon" class="size-4" />
        @endif
        {{ $slot }}
    </a>
@else
    <button type="{{ $type }}" {{ $attributes->class($classes) }}>
        @if ($icon)
            <x-ui.icon :name="$icon" class="size-4" />
        @endif
        {{ $slot }}
    </button>
@endif
