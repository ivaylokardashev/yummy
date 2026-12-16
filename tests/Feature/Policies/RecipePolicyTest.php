<?php

namespace Tests\Feature\Policies;

use App\Enums\UserRole;
use App\Models\Recipe;
use App\Models\User;
use App\Policies\RecipePolicy;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class RecipePolicyTest extends TestCase
{
    use LazilyRefreshDatabase;

    /**
     * @return array<string, array{0: UserRole|null, 1: bool, 2: bool, 3: bool}>
     */
    public static function permissionMatrix(): array
    {
        return [
            'guest' => [null, false, false, false],
            'reader' => [UserRole::Reader, false, false, false],
            'editor' => [UserRole::Editor, true, true, false],
            'admin' => [UserRole::Admin, true, true, true],
        ];
    }

    #[DataProvider('permissionMatrix')]
    public function test_recipe_permissions_follow_the_user_role(?UserRole $role, bool $canCreate, bool $canUpdate, bool $canDelete): void
    {
        $policy = new RecipePolicy;
        $recipe = Recipe::factory()->make();
        $user = $role === null ? null : User::factory()->withRole($role)->make();

        $this->assertTrue($policy->viewAny($user), 'Everyone may browse recipes.');
        $this->assertTrue($policy->view($user, $recipe), 'Everyone may read a recipe.');
        $this->assertSame($canCreate, $user !== null && $policy->create($user));
        $this->assertSame($canUpdate, $user !== null && $policy->update($user, $recipe));
        $this->assertSame($canDelete, $user !== null && $policy->delete($user, $recipe));
    }

    public function test_editor_may_delete_only_their_own_recipe(): void
    {
        $policy = new RecipePolicy;
        $editor = User::factory()->editor()->create();
        $ownRecipe = Recipe::factory()->for($editor, 'author')->create();
        $otherEditorsRecipe = Recipe::factory()->for(User::factory()->editor(), 'author')->create();

        $this->assertTrue($policy->delete($editor, $ownRecipe));
        $this->assertFalse($policy->delete($editor, $otherEditorsRecipe));
    }

    public function test_reader_may_not_delete_a_recipe_they_wrote_before_losing_the_editor_role(): void
    {
        $policy = new RecipePolicy;
        $reader = User::factory()->reader()->create();
        $recipe = Recipe::factory()->for($reader, 'author')->create();

        $this->assertFalse($policy->delete($reader, $recipe));
    }
}
