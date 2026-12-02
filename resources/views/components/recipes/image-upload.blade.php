@props(['recipe' => null])

@php
    $isEdit = $recipe !== null;
    $imageUrl = $recipe?->image ? asset('storage/'.$recipe->image) : asset('images/recipe-placeholder.svg');
@endphp

<div data-image-upload>
    <p class="mb-2 block text-sm font-semibold text-yummy-text">
        {{ $isEdit ? 'Current Image' : 'Recipe Image' }}
    </p>

    @if (! $isEdit)
        <label for="image" data-image-dropzone
            class="flex aspect-[4/3] cursor-pointer flex-col items-center justify-center overflow-hidden rounded-xl border-2 border-dashed border-yummy-border bg-white transition-colors hover:border-yummy-primary hover:bg-orange-50/40 focus-within:border-yummy-primary focus-within:ring-2 focus-within:ring-yummy-primary/20">
            <img data-image-preview src="{{ $imageUrl }}" alt="Selected recipe image preview"
                class="hidden h-full w-full object-cover" />

            <span data-image-placeholder class="flex flex-col items-center gap-1.5 px-6 text-center">
                <x-ui.icon name="cloud-upload" class="mb-1 size-10 text-yummy-primary" />
                <span class="text-sm font-semibold text-yummy-text">Drag &amp; drop an image here</span>
                <span class="text-xs text-yummy-muted">or click to browse</span>
                <span class="mt-1 text-xs text-yummy-muted">JPG, PNG or WebP &middot; up to 5 MB</span>
            </span>

            <input id="image" name="image" type="file" accept="image/jpeg,image/png,image/webp"
                class="sr-only" data-image-input />
        </label>
    @else
        <div class="overflow-hidden rounded-xl border border-yummy-border bg-white shadow-card">
            <img data-image-preview src="{{ $imageUrl }}" alt="Current recipe image"
                class="aspect-[4/3] w-full object-cover" />
        </div>

        <label for="image"
            class="mt-3 flex cursor-pointer items-center justify-center gap-2 rounded-lg border border-yummy-border bg-yummy-background px-4 py-3 text-sm font-semibold text-yummy-text transition-colors hover:border-yummy-primary hover:text-yummy-primary focus-within:ring-2 focus-within:ring-yummy-primary/20">
            <x-ui.icon name="image" class="size-4" />
            Change Image

            <input id="image" name="image" type="file" accept="image/jpeg,image/png,image/webp"
                class="sr-only" data-image-input />
        </label>
    @endif

    <p data-image-error class="mt-2 hidden text-xs font-medium text-red-700" role="alert"></p>

    @error('image')
        <p class="mt-2 text-xs font-medium text-red-700">{{ $message }}</p>
    @enderror
</div>
