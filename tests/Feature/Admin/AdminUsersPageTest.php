<?php

namespace Tests\Feature\Admin;

use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class AdminUsersPageTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_editor_is_forbidden(): void
    {
        $this->actingAs(User::factory()->editor()->create())
            ->get(route('admin.users.index'))
            ->assertForbidden();
    }

    public function test_admin_sees_users_with_roles_and_a_role_form_for_others(): void
    {
        $admin = User::factory()->admin()->create(['name' => 'Yummy Admin']);
        $reader = User::factory()->reader()->create(['name' => 'Maria Cook', 'email' => 'maria@example.com']);

        $this->actingAs($admin)
            ->get(route('admin.users.index'))
            ->assertOk()
            ->assertSee('Maria Cook')
            ->assertSee('maria@example.com')
            ->assertSee('Reader')
            ->assertSee('action="'.route('admin.users.role.update', $reader).'"', false)
            ->assertSee('Role for Maria Cook')
            ->assertDontSee('action="'.route('admin.users.role.update', $admin).'"', false)
            ->assertSee("You can't change your own role.", false);
    }

    public function test_search_matches_name_or_email(): void
    {
        $admin = User::factory()->admin()->create(['name' => 'Yummy Admin', 'email' => 'admin@yummy.test']);
        User::factory()->create(['name' => 'Maria Cook', 'email' => 'maria@example.com']);
        User::factory()->create(['name' => 'Peter Baker', 'email' => 'peter@example.com']);

        $this->actingAs($admin)
            ->get(route('admin.users.index', ['search' => 'maria@']))
            ->assertOk()
            ->assertSee('Maria Cook')
            ->assertDontSee('Peter Baker');
    }

    public function test_role_filter_shows_only_that_role(): void
    {
        $admin = User::factory()->admin()->create(['name' => 'Yummy Admin']);
        User::factory()->editor()->create(['name' => 'Maria Cook']);
        User::factory()->reader()->create(['name' => 'Peter Baker']);

        $this->actingAs($admin)
            ->get(route('admin.users.index', ['role' => 'editor']))
            ->assertOk()
            ->assertSee('Maria Cook')
            ->assertDontSee('Peter Baker');
    }
}
