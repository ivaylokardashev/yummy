@props(['name', 'label', 'value' => null, 'required' => false, 'rows' => 6])

@php
    $id = $attributes->get('id', $name);
@endphp

<div>
    <label for="{{ $id }}" class="mb-1.5 block text-sm font-semibold text-yummy-text">
        {{ $label }}
        @if ($required)
            <span class="text-yummy-danger" aria-hidden="true">*</span><span class="sr-only"> (required)</span>
        @endif
    </label>

    <textarea id="{{ $id }}" name="{{ $name }}" rows="{{ $rows }}"
        @if ($required) required aria-required="true" @endif
        @error($name) aria-invalid="true" aria-describedby="{{ $name }}-error" @enderror
        {{ $attributes->class([
            'w-full rounded-lg border bg-white px-3 py-2.5 text-sm text-yummy-text transition-colors',
            'placeholder:text-yummy-muted focus:outline-none focus:ring-2',
            'border-yummy-border focus:border-yummy-primary focus:ring-yummy-primary/20' => ! $errors->has($name),
            'border-red-500 focus:border-red-500 focus:ring-red-500/20' => $errors->has($name),
        ]) }}>{{ old($name, $value) }}</textarea>

    @error($name)
        <p id="{{ $name }}-error" class="mt-1.5 text-xs font-medium text-red-700">{{ $message }}</p>
    @enderror
</div>
