@props(['average' => null, 'count' => 0, 'size' => 'sm'])

@php
    $count = (int) $count;
    $average = $count > 0 ? round((float) $average, 1) : null;
    $roundedToHalf = $average !== null ? round($average * 2) / 2 : 0;
    $starSize = $size === 'lg' ? 'size-5' : 'size-4';
    $formattedAverage = $average !== null ? number_format($average, 1) : null;
@endphp

@if ($average === null)
    <p {{ $attributes->class(['flex items-center gap-1.5 text-[13px] text-yummy-muted']) }}>
        <span class="flex gap-0.5 text-star-empty" aria-hidden="true">
            @for ($star = 1; $star <= 5; $star++)
                <x-ui.icon name="star" :class="$starSize" />
            @endfor
        </span>
        No ratings yet
    </p>
@else
    <p role="img" aria-label="Rated {{ $formattedAverage }} out of 5 from {{ $count }} {{ Str::plural('rating', $count) }}"
        {{ $attributes->class(['flex items-center gap-1.5 text-[13px] text-yummy-muted']) }}>
        <span class="flex gap-0.5 text-yummy-primary">
            @for ($star = 1; $star <= 5; $star++)
                @if ($star <= $roundedToHalf)
                    <x-ui.icon name="star" :class="$starSize.' fill-current'" />
                @elseif ($star - 0.5 === $roundedToHalf)
                    <span class="relative inline-flex">
                        <x-ui.icon name="star" :class="$starSize.' text-star-empty'" />
                        <span class="absolute inset-y-0 left-0 w-1/2 overflow-hidden">
                            <x-ui.icon name="star" :class="$starSize.' fill-current'" />
                        </span>
                    </span>
                @else
                    <x-ui.icon name="star" :class="$starSize.' text-star-empty'" />
                @endif
            @endfor
        </span>
        <strong class="font-semibold text-yummy-text">{{ $formattedAverage }}</strong>
        @if ($size === 'lg')
            <span>&middot; {{ $count }} {{ Str::plural('rating', $count) }}</span>
        @else
            <span>({{ $count }})</span>
        @endif
    </p>
@endif
