<?php

namespace App\Http\Controllers\Admin;

use App\Actions\OrganizerApplications\ReviewOrganizerApplicationAction;
use App\Enums\ApplicationStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\OrganizerApplication\ReviewOrganizerApplicationRequest;
use App\Models\OrganizerApplication;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;

class OrganizerApplicationController extends Controller
{
    public function index(): View
    {
        Gate::authorize('viewAny', OrganizerApplication::class);

        return view('admin.organizer-applications.index', [
            'applications' => OrganizerApplication::with('user')->pendingFirst()->latest()->paginate(self::PER_PAGE),
        ]);
    }

    public function show(OrganizerApplication $application): View
    {
        Gate::authorize('review', $application);

        return view('admin.organizer-applications.show', [
            'application' => $application->load('user', 'reviewer'),
        ]);
    }

    public function update(
        ReviewOrganizerApplicationRequest $request,
        OrganizerApplication $application,
        ReviewOrganizerApplicationAction $reviewApplication,
    ): RedirectResponse {
        $reviewApplication->execute(
            $application,
            $request->user(),
            $request->enum('status', ApplicationStatus::class),
            $request->validated('review_note'),
        );

        return to_route('admin.organizer-applications.index')->with('status', 'application-reviewed');
    }
}
