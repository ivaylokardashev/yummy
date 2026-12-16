@props(['title', 'subtitle' => null, 'footer' => null])

<div class="flex justify-center sm:py-6">
    <section aria-labelledby="auth-title"
        class="w-full max-w-md rounded-xl border border-yummy-border bg-yummy-surface p-6 shadow-card sm:p-8">
        <div class="mb-5 hidden justify-center sm:flex">
            <img src="{{ asset('images/yummy-logo.png') }}" alt="Yummy" class="h-12 w-auto" />
        </div>

        <h1 id="auth-title" class="text-center font-display text-[28px] font-bold leading-tight text-yummy-text">{{ $title }}</h1>

        @if ($subtitle)
            <p class="mt-1.5 text-center text-sm text-yummy-muted">{{ $subtitle }}</p>
        @endif

        <div class="mt-6">
            {{ $slot }}
        </div>

        @if ($footer)
            <p class="mt-5 border-t border-yummy-border pt-5 text-center text-sm text-yummy-muted">{{ $footer }}</p>
        @endif
    </section>
</div>
