<?php

namespace Tests\Feature\Admin;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class UserRoleUpdateTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_admin_changes_another_users_role(): void
    {
        $reader = User::factory()->reader()->create(['name' => 'Maria Cook']);

        $this->actingAs(User::factory()->admin()->create())
            ->from(route('admin.users.index'))
            ->patch(route('admin.users.role.update', $reader), ['role' => UserRole::Editor->value])
            ->assertRedirect(route('admin.users.index'))
            ->assertSessionHas('success', 'Maria Cook is now an Editor.');

        $this->assertSame(UserRole::Editor, $reader->fresh()->role);
    }

    public function test_admin_cannot_change_their_own_role(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->from(route('admin.users.index'))
            ->patch(route('admin.users.role.update', $admin), ['role' => UserRole::Reader->value])
            ->assertRedirect(route('admin.users.index'))
            ->assertSessionHas('error', 'You cannot change your own role.');

        $this->assertSame(UserRole::Admin, $admin->fresh()->role);
    }

    public function test_unknown_role_is_rejected(): void
    {
        $reader = User::factory()->reader()->create();

        $this->actingAs(User::factory()->admin()->create())
            ->patch(route('admin.users.role.update', $reader), ['role' => 'superuser'])
            ->assertSessionHasErrors(['role' => 'The selected role is invalid.']);

        $this->assertSame(UserRole::Reader, $reader->fresh()->role);
    }

    public function test_editor_is_forbidden_from_changing_roles(): void
    {
        $reader = User::factory()->reader()->create();

        $this->actingAs(User::factory()->editor()->create())
            ->patch(route('admin.users.role.update', $reader), ['role' => UserRole::Admin->value])
            ->assertForbidden();

        $this->assertSame(UserRole::Reader, $reader->fresh()->role);
    }

    public function test_guest_is_redirected_to_login(): void
    {
        $reader = User::factory()->reader()->create();

        $this->patch(route('admin.users.role.update', $reader), ['role' => UserRole::Admin->value])
            ->assertRedirect(route('login'));
    }
}
