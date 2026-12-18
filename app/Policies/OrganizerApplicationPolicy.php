<?php

namespace App\Policies;

use App\Models\OrganizerApplication;
use App\Models\User;

class OrganizerApplicationPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isAdmin();
    }

    /** Organizatörlerin ve adminlerin başvurmasına gerek yoktur. */
    public function create(User $user): bool
    {
        return $user->isAttendee();
    }

    public function review(User $user, OrganizerApplication $application): bool
    {
        return $user->isAdmin();
    }
}
