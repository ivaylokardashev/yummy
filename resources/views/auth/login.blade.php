<x-layouts.app title="Log in" :error-summary="false">
    <x-auth.card title="Welcome back" subtitle="Log in to rate, comment on and save your favorite recipes.">
        @error('email')
            <x-ui.alert variant="error" class="mb-5">{{ $message }}</x-ui.alert>
        @enderror

        <form method="POST" action="{{ route('login.store') }}" class="grid gap-4">
            @csrf

            <x-ui.input name="email" label="Email" type="email" icon="mail" placeholder="you@example.com"
                autocomplete="email" autofocus required />

            <x-ui.input name="password" label="Password" type="password" icon="lock"
                autocomplete="current-password" required>
                <x-slot:aside>
                    <a href="{{ route('password.request') }}"
                        class="rounded text-xs font-semibold text-yummy-primary hover:underline focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-yummy-primary focus-visible:ring-offset-2 sm:text-sm">
                        Forgot password?
                    </a>
                </x-slot:aside>
            </x-ui.input>

            <label class="flex items-center gap-2 text-sm font-medium text-yummy-text">
                <input type="checkbox" name="remember" value="1" @checked(old('remember'))
                    class="size-4 rounded border-yummy-border accent-yummy-primary focus-visible:ring-2 focus-visible:ring-yummy-primary" />
                Remember me
            </label>

            <x-ui.button type="submit" icon="log-in" class="mt-1 w-full">Log in</x-ui.button>
        </form>

        <x-slot:footer>
            New to Yummy?
            <a href="{{ route('register') }}" class="font-semibold text-yummy-primary hover:underline">Create an account</a>
        </x-slot:footer>
    </x-auth.card>
</x-layouts.app>
