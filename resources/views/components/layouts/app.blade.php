@props(['title' => null, 'errorSummary' => true])

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="Yummy — your personal recipe catalog. Discover, cook, and enjoy delicious recipes.">

    <title>{{ $title ? $title.' — Yummy' : 'Yummy — Your personal recipe catalog' }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-full flex-col bg-yummy-background font-sans text-yummy-text antialiased">
    <a href="#main-content"
        class="sr-only focus:not-sr-only focus:absolute focus:left-4 focus:top-4 focus:z-50 focus:rounded-lg focus:bg-yummy-primary focus:px-4 focus:py-2 focus:text-sm focus:font-semibold focus:text-white">
        Skip to content
    </a>

    <header class="sticky top-0 z-30 border-b border-yummy-border bg-yummy-surface/95 backdrop-blur">
        <div class="mx-auto flex w-full max-w-6xl items-center justify-between gap-4 px-4 py-3 sm:px-6 lg:px-8">
            <a href="{{ route('recipes.index') }}" class="flex shrink-0 items-center rounded-lg focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-yummy-primary focus-visible:ring-offset-2" aria-label="Yummy home">
                <img src="{{ asset('images/yummy-logo.png') }}" alt="Yummy" class="h-9 w-auto sm:h-11" />
            </a>

            @php
                [$staffAreaLabel, $staffAreaIcon] = auth()->user()?->isAdmin() ? ['Admin', 'shield-check'] : ['Editor', 'settings'];
            @endphp

            <div class="flex items-center gap-2 sm:gap-6">
                <nav aria-label="Main navigation" class="hidden items-center gap-6 md:flex">
                    <a href="{{ route('recipes.index') }}"
                        @if (request()->routeIs('recipes.index')) aria-current="page" @endif
                        @class([
                            'inline-flex items-center rounded text-sm font-semibold leading-5 transition-colors hover:text-yummy-primary focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-yummy-primary focus-visible:ring-offset-2',
                            'text-yummy-primary' => request()->routeIs('recipes.index'),
                            'text-yummy-muted' => ! request()->routeIs('recipes.index'),
                        ])>
                        Home
                    </a>

                    @auth
                        <a href="{{ route('favorites.index') }}"
                            @if (request()->routeIs('favorites.*')) aria-current="page" @endif
                            @class([
                                'inline-flex items-center gap-1.5 rounded text-sm font-semibold leading-5 transition-colors hover:text-yummy-primary focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-yummy-primary focus-visible:ring-offset-2',
                                'text-yummy-primary' => request()->routeIs('favorites.*'),
                                'text-yummy-muted' => ! request()->routeIs('favorites.*'),
                            ])>
                            <x-ui.icon name="heart" class="size-4" />
                            Favorites
                        </a>
                    @endauth

                    @can('access-admin')
                        <a href="{{ route('admin.recipes.index') }}"
                            @if (request()->routeIs('admin.*')) aria-current="page" @endif
                            @class([
                                'inline-flex items-center gap-1.5 rounded text-sm font-semibold leading-5 transition-colors hover:text-yummy-primary focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-yummy-primary focus-visible:ring-offset-2',
                                'text-yummy-primary' => request()->routeIs('admin.*'),
                                'text-yummy-muted' => ! request()->routeIs('admin.*'),
                            ])>
                            <x-ui.icon :name="$staffAreaIcon" class="size-4" />
                            {{ $staffAreaLabel }}
                        </a>
                    @endcan
                </nav>

                @auth
                    <a href="{{ route('favorites.index') }}" aria-label="Favorites"
                        @if (request()->routeIs('favorites.*')) aria-current="page" @endif
                        @class([
                            'rounded p-1 transition-colors hover:text-yummy-primary focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-yummy-primary focus-visible:ring-offset-2 md:hidden',
                            'text-yummy-primary' => request()->routeIs('favorites.*'),
                            'text-yummy-muted' => ! request()->routeIs('favorites.*'),
                        ])>
                        <x-ui.icon name="heart" class="size-5" />
                    </a>
                @endauth

                @can('access-admin')
                    <a href="{{ route('admin.recipes.index') }}" aria-label="{{ $staffAreaLabel }}"
                        @if (request()->routeIs('admin.*')) aria-current="page" @endif
                        @class([
                            'rounded p-1 transition-colors hover:text-yummy-primary focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-yummy-primary focus-visible:ring-offset-2 md:hidden',
                            'text-yummy-primary' => request()->routeIs('admin.*'),
                            'text-yummy-muted' => ! request()->routeIs('admin.*'),
                        ])>
                        <x-ui.icon :name="$staffAreaIcon" class="size-5" />
                    </a>
                @endcan

                @can('create', App\Models\Recipe::class)
                    <x-ui.button :href="route('recipes.create')" icon="plus" size="sm">
                        <span class="hidden sm:inline">Add New Recipe</span>
                        <span class="sm:hidden">Add Recipe</span>
                    </x-ui.button>
                @endcan

                @auth
                    <x-auth.user-menu :user="auth()->user()" />
                @else
                    <a href="{{ route('login') }}" aria-label="Log in"
                        class="inline-flex items-center gap-1.5 rounded p-1 text-sm font-semibold text-yummy-text transition-colors hover:text-yummy-primary focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-yummy-primary focus-visible:ring-offset-2">
                        <x-ui.icon name="log-in" class="size-4.5" />
                        <span class="hidden sm:inline">Log in</span>
                    </a>

                    <x-ui.button :href="route('register')" icon="user-plus" size="sm">Register</x-ui.button>
                @endauth
            </div>
        </div>
    </header>

    <main id="main-content" class="mx-auto w-full max-w-6xl flex-1 px-4 py-8 sm:px-6 sm:py-10 lg:px-8">
        @if (session('success'))
            <x-ui.alert variant="success" class="mb-6">{{ session('success') }}</x-ui.alert>
        @endif

        @if (session('error'))
            <x-ui.alert variant="error" class="mb-6">{{ session('error') }}</x-ui.alert>
        @endif

        @if ($errorSummary && $errors->any())
            <x-ui.alert variant="error" title="Please fix the following errors:" class="mb-6">
                <ul class="list-inside list-disc space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </x-ui.alert>
        @endif

        {{ $slot }}
    </main>

    <footer class="border-t border-yummy-border bg-yummy-surface">
        <div class="mx-auto flex w-full max-w-6xl flex-col items-center gap-2 px-4 py-6 text-center sm:flex-row sm:justify-between sm:px-6 sm:text-left lg:px-8">
            <p class="flex items-center gap-2 font-display text-base font-bold text-yummy-primary">
                <x-ui.icon name="utensils" class="size-4" />
                Good food. Good mood.
            </p>

            <p class="text-xs text-yummy-muted">Yummy &middot; Discover &middot; Cook &middot; Enjoy</p>
        </div>
    </footer>
</body>
</html>
