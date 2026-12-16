<?php

namespace App\Http\Controllers\Admin;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateUserRoleRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;

class UserRoleController extends Controller
{
    /**
     * Change the role of the given user.
     *
     * Admins cannot change their own role, which also guarantees the last admin can never be demoted.
     */
    public function update(UpdateUserRoleRequest $request, User $user): RedirectResponse
    {
        if ($user->is($request->user())) {
            return back()->with('error', 'You cannot change your own role.');
        }

        $role = $request->enum('role', UserRole::class);

        $user->forceFill(['role' => $role])->save();

        $article = in_array(strtolower($role->label()[0]), ['a', 'e', 'i', 'o', 'u'], true) ? 'an' : 'a';

        return back()->with('success', "{$user->name} is now {$article} {$role->label()}.");
    }
}
