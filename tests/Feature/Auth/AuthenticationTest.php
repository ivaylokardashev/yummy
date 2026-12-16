<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_user_with_valid_credentials_is_logged_in_and_redirected_to_recipes(): void
    {
        $user = User::factory()->create(['email' => 'maria@example.com']);

        $this->post(route('login.store'), [
            'email' => 'maria@example.com',
            'password' => 'password',
        ])->assertRedirect(route('recipes.index'));

        $this->assertAuthenticatedAs($user);
    }

    public function test_wrong_password_is_rejected_and_the_user_stays_a_guest(): void
    {
        User::factory()->create(['email' => 'maria@example.com']);

        $this->post(route('login.store'), [
            'email' => 'maria@example.com',
            'password' => 'wrong-password',
        ])->assertSessionHasErrors(['email' => 'These credentials do not match our records.']);

        $this->assertGuest();
    }

    public function test_logged_in_user_is_logged_out(): void
    {
        $this->actingAs(User::factory()->create())
            ->post(route('logout'))
            ->assertRedirect('/');

        $this->assertGuest();
    }
}
