<?php

namespace Tests\Feature\Seeders;

use App\Enums\UserRole;
use App\Models\User;
use Database\Seeders\AdminUserSeeder;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminUserSeederTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_seeds_one_login_account_per_role(): void
    {
        $this->seed(AdminUserSeeder::class);

        $this->assertSame(UserRole::Admin, User::firstWhere('email', 'admin@yummy.test')->role);
        $this->assertSame(UserRole::Editor, User::firstWhere('email', 'editor@yummy.test')->role);
        $this->assertSame(UserRole::Reader, User::firstWhere('email', 'reader@yummy.test')->role);
        $this->assertTrue(Hash::check('password', User::firstWhere('email', 'admin@yummy.test')->password));
    }

    public function test_running_the_seeder_twice_does_not_duplicate_accounts(): void
    {
        $this->seed(AdminUserSeeder::class);
        $this->seed(AdminUserSeeder::class);

        $this->assertDatabaseCount('users', 3);
    }
}
