<x-layouts.app title="Choose a new password" :error-summary="false">
    <x-auth.card title="Choose a new password" subtitle="Your new password must be at least 8 characters.">
        <form method="POST" action="{{ route('password.update') }}" class="grid gap-4">
            @csrf
            <input type="hidden" name="token" value="{{ $request->route('token') }}" />

            <x-ui.input name="email" label="Email" type="email" icon="mail" :value="$request->query('email')"
                autocomplete="email" required />

            <x-ui.input name="password" label="New password" type="password" icon="lock"
                autocomplete="new-password" autofocus required />

            <x-ui.input name="password_confirmation" label="Confirm new password" type="password" icon="lock"
                autocomplete="new-password" required />

            <x-ui.button type="submit" icon="key-round" class="mt-1 w-full">Reset password</x-ui.button>
        </form>
    </x-auth.card>
</x-layouts.app>
