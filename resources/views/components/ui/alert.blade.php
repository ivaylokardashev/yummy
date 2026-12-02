@props(['variant' => 'success', 'title' => null])

@php
    $styles = [
        'success' => 'border-feedback-success-border bg-feedback-success-bg text-feedback-success-text',
        'error' => 'border-feedback-error-border bg-feedback-error-bg text-feedback-error-text',
    ];

    $icon = $variant === 'error' ? 'circle-alert' : 'circle-check';
@endphp

<div data-alert role="{{ $variant === 'error' ? 'alert' : 'status' }}"
    {{ $attributes->class(['flex items-start gap-3 rounded-lg border px-4 py-3 text-sm', $styles[$variant] ?? $styles['success']]) }}>
    <x-ui.icon :name="$icon" class="mt-0.5 size-5 shrink-0" />

    <div class="min-w-0 flex-1">
        @if ($title)
            <p class="font-semibold">{{ $title }}</p>
        @endif

        <div @class(['mt-1' => $title])>{{ $slot }}</div>
    </div>

    <button type="button" data-dismiss-alert aria-label="Dismiss notification"
        class="-m-1 shrink-0 rounded-lg p-1 transition-colors hover:bg-black/5 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-current">
        <x-ui.icon name="x" class="size-4" />
    </button>
</div>
