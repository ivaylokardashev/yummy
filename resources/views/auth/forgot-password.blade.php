<x-layouts.app title="Forgot password" :error-summary="false">
    <x-auth.card title="Forgot your password?" subtitle="Enter your email and we'll send you a link to choose a new one.">
        @if (session('status'))
            <x-ui.alert variant="success" class="mb-5">{{ session('status') }}</x-ui.alert>
        @endif

        <form method="POST" action="{{ route('password.email') }}" class="grid gap-4">
            @csrf

            <x-ui.input name="email" label="Email" type="email" icon="mail" placeholder="you@example.com"
                autocomplete="email" autofocus required />

            <x-ui.button type="submit" icon="mail" class="mt-1 w-full">Email reset link</x-ui.button>
        </form>

        <x-slot:footer>
            <a href="{{ route('login') }}" class="font-semibold text-yummy-primary hover:underline">Back to log in</a>
        </x-slot:footer>
    </x-auth.card>
</x-layouts.app>
