<?php

namespace App\Policies;

use App\Models\User;

class UserPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isAdmin();
    }

    /** Yöneticiler zaten etkinlik oluşturabilir; bu yolla yetkilerini düşürmesinler. */
    public function becomeOrganizer(User $user): bool
    {
        return $user->isAttendee();
    }

    public function updateRole(User $user, User $target): bool
    {
        return $this->managesOther($user, $target);
    }

    public function delete(User $user, User $target): bool
    {
        return $this->managesOther($user, $target);
    }

    public function restore(User $user, User $target): bool
    {
        return $user->isAdmin();
    }

    /** Admin kendi rolünü düşüremez, hesabını silemez; böylece sistem yöneticisiz kalmaz. */
    private function managesOther(User $user, User $target): bool
    {
        return $user->isAdmin() && $user->isNot($target);
    }
}
