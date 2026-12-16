@props(['user'])

@php
    $initials = collect(preg_split('/\s+/', trim($user->name)))
        ->filter()
        ->take(2)
        ->map(fn (string $part): string => mb_strtoupper(mb_substr($part, 0, 1)))
        ->implode('');
    $firstName = \Illuminate\Support\Str::before(trim($user->name), ' ');
@endphp

<details data-user-menu class="relative">
    <summary aria-label="Account menu for {{ $user->name }}"
        class="flex cursor-pointer list-none items-center gap-2 rounded-full border border-yummy-border py-1 pl-1 pr-2.5 text-sm font-semibold text-yummy-text transition-colors hover:border-yummy-primary focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-yummy-primary focus-visible:ring-offset-2 [&::-webkit-details-marker]:hidden">
        <span aria-hidden="true" class="flex size-7 items-center justify-center rounded-full bg-[#FBF3EA] text-xs font-bold text-yummy-primary">{{ $initials }}</span>
        <span class="hidden max-w-32 truncate sm:inline">{{ $firstName }}</span>
        <x-ui.icon name="chevron-down" class="size-4 text-yummy-muted" />
    </summary>

    <div class="absolute right-0 top-[calc(100%+0.5rem)] z-40 w-60 rounded-xl border border-yummy-border bg-yummy-surface p-2 shadow-card-hover">
        <div class="mb-1.5 border-b border-yummy-border px-2.5 pb-2.5 pt-1.5">
            <p class="truncate text-sm font-semibold text-yummy-text">{{ $user->name }}</p>
            <p class="truncate text-xs text-yummy-muted">{{ $user->email }}</p>
            <x-ui.badge type="role" :value="$user->role->label()" class="mt-2 !px-2.5 !py-0.5" />
        </div>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit"
                class="flex w-full items-center gap-2 rounded-lg px-2.5 py-2 text-left text-sm font-semibold text-yummy-text transition-colors hover:bg-[#FBF3EA] hover:text-yummy-primary focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-yummy-primary">
                <x-ui.icon name="log-out" class="size-4" />
                Log out
            </button>
        </form>
    </div>
</details>
