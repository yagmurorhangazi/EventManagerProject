<?php

namespace App\Http\Controllers;

use App\Actions\OrganizerApplications\SubmitOrganizerApplicationAction;
use App\Http\Requests\OrganizerApplication\StoreOrganizerApplicationRequest;
use App\Models\OrganizerApplication;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class OrganizerApplicationController extends Controller
{
    public function create(Request $request): View
    {
        Gate::authorize('create', OrganizerApplication::class);

        return view('organizer-application.create', [
            'latestApplication' => $request->user()->organizerApplications()->latest('id')->first(),
        ]);
    }

    public function store(
        StoreOrganizerApplicationRequest $request,
        SubmitOrganizerApplicationAction $submitApplication,
    ): RedirectResponse {
        $submitApplication->execute($request->user(), $request->validated());

        return to_route('organizer-application.create')->with('status', 'application-submitted');
    }
}
