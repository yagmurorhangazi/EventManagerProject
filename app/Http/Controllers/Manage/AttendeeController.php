<?php

namespace App\Http\Controllers\Manage;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Services\AttendeeCsvExporter;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Gate;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AttendeeController extends Controller
{
    public function index(Event $event): View
    {
        Gate::authorize('viewAttendees', $event);

        return view('manage.events.attendees', [
            'event' => $event->loadCount('activeRegistrations'),
            'registrations' => $event->activeRegistrations()->with('user')->orderBy('id')->paginate(self::PER_PAGE),
        ]);
    }

    public function export(Event $event, AttendeeCsvExporter $exporter): StreamedResponse
    {
        Gate::authorize('viewAttendees', $event);

        return response()->streamDownload(
            fn () => $exporter->write($event, fopen('php://output', 'w')),
            __('attendees.filename', ['event' => $event->slug]),
            ['Content-Type' => 'text/csv; charset=UTF-8'],
        );
    }
}
