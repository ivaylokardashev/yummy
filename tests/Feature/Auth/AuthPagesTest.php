<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class AuthPagesTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_login_page_renders_the_login_form(): void
    {
        $this->get(route('login'))
            ->assertOk()
            ->assertViewIs('auth.login')
            ->assertSee('Welcome back')
            ->assertSee('action="'.route('login.store').'"', false)
            ->assertSee('name="email"', false)
            ->assertSee('name="password"', false)
            ->assertSee('name="remember"', false)
            ->assertSee(route('password.request'), false)
            ->assertSee(route('register'), false);
    }

    public function test_failed_login_shows_the_error_and_keeps_the_email(): void
    {
        User::factory()->create(['email' => 'maria@example.com']);

        $this->followingRedirects()
            ->from(route('login'))
            ->post(route('login.store'), ['email' => 'maria@example.com', 'password' => 'wrong-password'])
            ->assertOk()
            ->assertSee('These credentials do not match our records.')
            ->assertSee('value="maria@example.com"', false)
            ->assertSee('aria-invalid="true"', false);
    }

    public function test_register_page_renders_the_registration_form(): void
    {
        $this->get(route('register'))
            ->assertOk()
            ->assertViewIs('auth.register')
            ->assertSee('Join Yummy')
            ->assertSee('action="'.route('register.store').'"', false)
            ->assertSee('name="name"', false)
            ->assertSee('name="email"', false)
            ->assertSee('name="password"', false)
            ->assertSee('name="password_confirmation"', false)
            ->assertSee(route('login'), false);
    }

    public function test_forgot_password_page_renders_and_confirms_that_the_link_was_sent(): void
    {
        Notification::fake();
        $user = User::factory()->create(['email' => 'maria@example.com']);

        $this->get(route('password.request'))
            ->assertOk()
            ->assertViewIs('auth.forgot-password')
            ->assertSee('action="'.route('password.email').'"', false);

        $this->followingRedirects()
            ->from(route('password.request'))
            ->post(route('password.email'), ['email' => 'maria@example.com'])
            ->assertOk()
            ->assertSee('We have emailed your password reset link.');

        Notification::assertSentTo($user, ResetPassword::class);
    }

    public function test_reset_password_page_carries_the_token_and_email(): void
    {
        $this->get(route('password.reset', ['token' => 'reset-token-123', 'email' => 'maria@example.com']))
            ->assertOk()
            ->assertViewIs('auth.reset-password')
            ->assertSee('Choose a new password')
            ->assertSee('action="'.route('password.update').'"', false)
            ->assertSee('name="token" value="reset-token-123"', false)
            ->assertSee('value="maria@example.com"', false)
            ->assertSee('name="password_confirmation"', false);
    }
}
