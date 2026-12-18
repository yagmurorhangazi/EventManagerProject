<?php

namespace App\Http\Controllers;

use App\Actions\Registrations\CancelRegistrationAction;
use App\Actions\Registrations\RegisterForEventAction;
use App\Models\Event;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class RegistrationController extends Controller
{
    public function store(Request $request, Event $event, RegisterForEventAction $register): RedirectResponse
    {
        Gate::authorize('view', $event);

        $register->execute($event, $request->user());

        return to_route('events.show', $event)->with('status', 'registered');
    }

    public function destroy(Request $request, Event $event, CancelRegistrationAction $cancelRegistration): RedirectResponse
    {
        Gate::authorize('view', $event);

        $cancelRegistration->execute($event, $request->user());

        // İptal hem etkinlik sayfasından hem panelden yapılabilir.
        return back()->with('status', 'registration-cancelled');
    }
}
