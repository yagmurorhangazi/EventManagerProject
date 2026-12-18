<?php

namespace App\Actions\Users;

use App\Enums\UserRole;
use App\Models\User;

class UpdateUserRoleAction
{
    public function execute(User $user, UserRole $role): void
    {
        $user->forceFill(['role' => $role])->save();
    }
}
