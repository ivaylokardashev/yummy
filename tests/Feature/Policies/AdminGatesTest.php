<?php

namespace Tests\Feature\Policies;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Support\Facades\Gate;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class AdminGatesTest extends TestCase
{
    /**
     * @return array<string, array{0: UserRole, 1: bool, 2: bool}>
     */
    public static function roleMatrix(): array
    {
        return [
            'reader' => [UserRole::Reader, false, false],
            'editor' => [UserRole::Editor, true, false],
            'admin' => [UserRole::Admin, true, true],
        ];
    }

    #[DataProvider('roleMatrix')]
    public function test_admin_area_and_user_management_follow_the_user_role(UserRole $role, bool $canAccessAdmin, bool $canManageUsers): void
    {
        $user = User::factory()->withRole($role)->make();

        $this->assertSame($canAccessAdmin, Gate::forUser($user)->allows('access-admin'));
        $this->assertSame($canManageUsers, Gate::forUser($user)->allows('manage-users'));
    }
}
