<x-layouts.app title="Register" :error-summary="false">
    <x-auth.card title="Join Yummy" subtitle="Create a free account to rate, comment on and save recipes.">
        <form method="POST" action="{{ route('register.store') }}" class="grid gap-4">
            @csrf

            <x-ui.input name="name" label="Name" icon="user" placeholder="Your name" autocomplete="name"
                autofocus required />

            <x-ui.input name="email" label="Email" type="email" icon="mail" placeholder="you@example.com"
                autocomplete="email" required />

            <x-ui.input name="password" label="Password" type="password" icon="lock"
                help="At least 8 characters." autocomplete="new-password" required />

            <x-ui.input name="password_confirmation" label="Confirm password" type="password" icon="lock"
                autocomplete="new-password" required />

            <x-ui.button type="submit" icon="user-plus" class="mt-2 w-full">Create account</x-ui.button>
        </form>

        <x-slot:footer>
            Already have an account?
            <a href="{{ route('login') }}" class="font-semibold text-yummy-primary hover:underline">Log in</a>
        </x-slot:footer>
    </x-auth.card>
</x-layouts.app>
