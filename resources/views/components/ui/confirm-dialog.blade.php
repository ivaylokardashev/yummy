@props(['id', 'title' => null, 'action', 'method' => 'DELETE', 'confirmLabel' => 'Delete', 'message' => null])

<dialog id="{{ $id }}" aria-labelledby="{{ $id }}-title"
    class="m-auto w-[calc(100%-2rem)] max-w-md rounded-xl border border-yummy-border bg-yummy-surface p-6 text-center text-yummy-text shadow-card-hover">
    <div class="relative">
        <button type="button" data-dialog-close aria-label="Close dialog"
            class="absolute -right-3 -top-3 rounded-lg p-2 text-yummy-muted transition-colors hover:bg-yummy-background hover:text-yummy-text focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-yummy-primary">
            <x-ui.icon name="x" class="size-5" />
        </button>

        <span class="mx-auto flex size-14 items-center justify-center rounded-full bg-red-50 text-yummy-danger">
            <x-ui.icon name="trash-2" class="size-7" />
        </span>
    </div>

    <h2 id="{{ $id }}-title" class="mt-4 font-display text-2xl font-bold leading-tight">Are you sure?</h2>

    <p class="mt-2 text-sm leading-relaxed text-yummy-muted">
        This action cannot be undone.
        @if ($message)
            {{ $message }}
        @else
            Do you really want to delete the recipe
            <strong class="font-semibold text-yummy-text">&ldquo;{{ $title }}&rdquo;</strong>?
        @endif
    </p>

    <div class="mt-6 flex flex-wrap justify-center gap-3">
        <x-ui.button type="button" variant="neutral" data-dialog-close>Cancel</x-ui.button>

        <form method="POST" action="{{ $action }}">
            @csrf
            @method($method)

            <x-ui.button type="submit" variant="danger" icon="trash-2">{{ $confirmLabel }}</x-ui.button>
        </form>
    </div>
</dialog>
