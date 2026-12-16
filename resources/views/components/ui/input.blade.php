@props(['name', 'label', 'type' => 'text', 'value' => null, 'required' => false, 'icon' => null, 'help' => null, 'aside' => null])

@php
    $id = $attributes->get('id', $name);
    $hasError = $errors->has($name);
    $describedBy = collect([
        $help ? $name.'-help' : null,
        $hasError ? $name.'-error' : null,
    ])->filter()->implode(' ');
    $keepsOldInput = ! in_array($type, ['password'], true);
@endphp

<div>
    <div class="mb-1.5 flex items-baseline justify-between gap-3">
        <label for="{{ $id }}" class="block text-sm font-semibold text-yummy-text">
            {{ $label }}
            @if ($required)
                <span class="text-yummy-danger" aria-hidden="true">*</span><span class="sr-only"> (required)</span>
            @endif
        </label>

        {{ $aside }}
    </div>

    <div class="relative">
        @if ($icon)
            <x-ui.icon :name="$icon" class="pointer-events-none absolute left-3 top-1/2 size-4 -translate-y-1/2 text-yummy-muted" />
        @endif

        <input id="{{ $id }}" name="{{ $name }}" type="{{ $type }}"
            @if ($keepsOldInput) value="{{ old($name, $value) }}" @endif
            @if ($required) required aria-required="true" @endif
            @if ($hasError) aria-invalid="true" @endif
            @if ($describedBy !== '') aria-describedby="{{ $describedBy }}" @endif
            {{ $attributes->class([
                'w-full rounded-lg border bg-white py-2.5 pr-3 text-sm text-yummy-text transition-colors',
                'placeholder:text-yummy-muted focus:outline-none focus:ring-2',
                'pl-10' => $icon,
                'pl-3' => ! $icon,
                'border-yummy-border focus:border-yummy-primary focus:ring-yummy-primary/20' => ! $hasError,
                'border-red-500 focus:border-red-500 focus:ring-red-500/20' => $hasError,
            ]) }} />
    </div>

    @if ($help)
        <p id="{{ $name }}-help" class="mt-1.5 text-xs text-yummy-muted">{{ $help }}</p>
    @endif

    @error($name)
        <p id="{{ $name }}-error" class="mt-1.5 text-xs font-medium text-red-700">{{ $message }}</p>
    @enderror
</div>
