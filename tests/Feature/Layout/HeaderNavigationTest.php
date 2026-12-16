<?php

namespace Tests\Feature\Layout;

use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class HeaderNavigationTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_guest_sees_log_in_and_register_links(): void
    {
        $this->get(route('recipes.index'))
            ->assertOk()
            ->assertSee(route('login'), false)
            ->assertSee(route('register'), false)
            ->assertDontSee('data-user-menu', false)
            ->assertDontSee(route('logout'), false);
    }

    public function test_reader_sees_an_account_menu_with_role_and_log_out_but_no_add_recipe(): void
    {
        $reader = User::factory()->reader()->create(['name' => 'Maria Cook', 'email' => 'maria@example.com']);

        $this->actingAs($reader)
            ->get(route('recipes.index'))
            ->assertOk()
            ->assertSee('data-user-menu', false)
            ->assertSee('Maria Cook')
            ->assertSee('maria@example.com')
            ->assertSee('Reader')
            ->assertSee('action="'.route('logout').'"', false)
            ->assertDontSee(route('recipes.create'), false)
            ->assertDontSee('href="'.route('login').'"', false);
    }

    public function test_editor_sees_add_recipe_and_the_editor_role(): void
    {
        $this->actingAs(User::factory()->editor()->create())
            ->get(route('recipes.index'))
            ->assertOk()
            ->assertSee(route('recipes.create'), false)
            ->assertSee('Editor');
    }

    public function test_editor_sees_the_admin_link(): void
    {
        $this->actingAs(User::factory()->editor()->create())
            ->get(route('recipes.index'))
            ->assertOk()
            ->assertSee('href="'.route('admin.recipes.index').'"', false)
            ->assertSee('aria-label="Editor"', false)
            ->assertDontSee('aria-label="Admin"', false);
    }

    public function test_admin_sees_the_admin_link_labelled_admin(): void
    {
        $this->actingAs(User::factory()->admin()->create())
            ->get(route('recipes.index'))
            ->assertOk()
            ->assertSee('aria-label="Admin"', false)
            ->assertDontSee('aria-label="Editor"', false);
    }

    public function test_reader_does_not_see_the_admin_link(): void
    {
        $this->actingAs(User::factory()->reader()->create())
            ->get(route('recipes.index'))
            ->assertOk()
            ->assertDontSee(route('admin.recipes.index'), false);
    }
}
