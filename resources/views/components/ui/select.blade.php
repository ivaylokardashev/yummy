@props(['name', 'label', 'options' => [], 'value' => null, 'placeholder' => null, 'required' => false])

@php
    $id = $attributes->get('id', $name);
    $selectedValue = old($name, $value);
@endphp

<div>
    <label for="{{ $id }}" class="mb-1.5 block text-sm font-semibold text-yummy-text">
        {{ $label }}
        @if ($required)
            <span class="text-yummy-danger" aria-hidden="true">*</span><span class="sr-only"> (required)</span>
        @endif
    </label>

    <div class="relative">
        <select id="{{ $id }}" name="{{ $name }}"
            @if ($required) required aria-required="true" @endif
            @error($name) aria-invalid="true" aria-describedby="{{ $name }}-error" @enderror
            {{ $attributes->class([
                'w-full appearance-none rounded-lg border bg-white px-3 py-2.5 pr-10 text-sm text-yummy-text transition-colors',
                'focus:outline-none focus:ring-2',
                'border-yummy-border focus:border-yummy-primary focus:ring-yummy-primary/20' => ! $errors->has($name),
                'border-red-500 focus:border-red-500 focus:ring-red-500/20' => $errors->has($name),
            ]) }}>
            @if ($placeholder)
                <option value="" @selected($selectedValue === null || $selectedValue === '') @if ($required) disabled @endif>
                    {{ $placeholder }}
                </option>
            @endif

            @foreach ($options as $option)
                <option value="{{ $option }}" @selected((string) $selectedValue === (string) $option)>
                    {{ $option }}
                </option>
            @endforeach
        </select>

        <x-ui.icon name="chevron-down" class="pointer-events-none absolute right-3 top-1/2 size-4 -translate-y-1/2 text-yummy-muted" />
    </div>

    @error($name)
        <p id="{{ $name }}-error" class="mt-1.5 text-xs font-medium text-red-700">{{ $message }}</p>
    @enderror
</div>
