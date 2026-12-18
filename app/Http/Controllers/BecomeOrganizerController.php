<?php

namespace App\Http\Controllers;

use App\Actions\Users\UpdateUserRoleAction;
use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class BecomeOrganizerController extends Controller
{
    public function __invoke(Request $request, UpdateUserRoleAction $updateUserRole): RedirectResponse
    {
        Gate::authorize('becomeOrganizer', User::class);

        $updateUserRole->execute($request->user(), UserRole::Organizer);

        return to_route('manage.events.create')->with('status', 'became-organizer');
    }
}
