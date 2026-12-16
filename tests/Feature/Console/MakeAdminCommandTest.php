<?php

namespace Tests\Feature\Console;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class MakeAdminCommandTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_promotes_an_existing_user_to_admin(): void
    {
        $user = User::factory()->reader()->create(['email' => 'maria@example.com']);

        $this->artisan('yummy:make-admin', ['email' => 'maria@example.com'])
            ->expectsOutputToContain('maria@example.com is now an admin.')
            ->assertSuccessful();

        $this->assertSame(UserRole::Admin, $user->fresh()->role);
    }

    public function test_fails_when_no_user_has_the_email(): void
    {
        $this->artisan('yummy:make-admin', ['email' => 'nobody@example.com'])
            ->expectsOutputToContain('No user found with the email nobody@example.com.')
            ->assertFailed();
    }

    public function test_reports_when_the_user_is_already_an_admin(): void
    {
        User::factory()->admin()->create(['email' => 'admin@example.com']);

        $this->artisan('yummy:make-admin', ['email' => 'admin@example.com'])
            ->expectsOutputToContain('admin@example.com is already an admin.')
            ->assertSuccessful();
    }
}
