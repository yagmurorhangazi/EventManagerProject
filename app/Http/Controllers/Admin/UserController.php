<?php

namespace App\Http\Controllers\Admin;

use App\Actions\Users\DeleteUserAction;
use App\Actions\Users\UpdateUserRoleAction;
use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Http\Requests\User\IndexUserRequest;
use App\Http\Requests\User\UpdateUserRoleRequest;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;

class UserController extends Controller
{
    public function index(IndexUserRequest $request): View
    {
        return view('admin.users.index', [
            'users' => User::withTrashed()
                ->search($request->validated('q'))
                ->orderBy('name')
                ->paginate(self::PER_PAGE)
                ->withQueryString(),
        ]);
    }

    public function edit(User $user): View
    {
        Gate::authorize('updateRole', $user);

        return view('admin.users.edit', ['user' => $user]);
    }

    public function update(UpdateUserRoleRequest $request, User $user, UpdateUserRoleAction $updateUserRole): RedirectResponse
    {
        $updateUserRole->execute($user, $request->enum('role', UserRole::class));

        return to_route('admin.users.index')->with('status', 'user-role-updated');
    }

    public function destroy(User $user, DeleteUserAction $deleteUser): RedirectResponse
    {
        Gate::authorize('delete', $user);

        $deleteUser->execute($user);

        return to_route('admin.users.index')->with('status', 'user-deleted');
    }

    public function restore(User $user): RedirectResponse
    {
        Gate::authorize('restore', $user);

        $user->restore();

        return to_route('admin.users.index')->with('status', 'user-restored');
    }
}
