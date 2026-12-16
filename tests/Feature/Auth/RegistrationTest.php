<?php

namespace Tests\Feature\Auth;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_new_user_is_registered_as_a_reader_logged_in_and_redirected_to_recipes(): void
    {
        $response = $this->post(route('register.store'), [
            'name' => 'Maria Cook',
            'email' => 'maria@example.com',
            'password' => 'secret-password-123',
            'password_confirmation' => 'secret-password-123',
        ]);

        $response->assertRedirect(route('recipes.index'));

        $user = User::sole();

        $this->assertAuthenticatedAs($user);
        $this->assertSame('Maria Cook', $user->name);
        $this->assertSame(UserRole::Reader, $user->role);
    }

    public function test_role_submitted_with_the_registration_form_is_ignored(): void
    {
        $this->post(route('register.store'), [
            'name' => 'Sneaky Cook',
            'email' => 'sneaky@example.com',
            'password' => 'secret-password-123',
            'password_confirmation' => 'secret-password-123',
            'role' => UserRole::Admin->value,
        ]);

        $this->assertSame(UserRole::Reader, User::sole()->role);
    }

    public function test_registration_requires_name_email_and_password(): void
    {
        $this->post(route('register.store'), [])
            ->assertSessionHasErrors(['name', 'email', 'password']);

        $this->assertGuest();
        $this->assertDatabaseCount('users', 0);
    }

    public function test_registration_rejects_an_email_that_is_already_taken(): void
    {
        User::factory()->create(['email' => 'maria@example.com']);

        $this->post(route('register.store'), [
            'name' => 'Maria Cook',
            'email' => 'maria@example.com',
            'password' => 'secret-password-123',
            'password_confirmation' => 'secret-password-123',
        ])->assertSessionHasErrors(['email' => 'The email has already been taken.']);

        $this->assertGuest();
    }
}
