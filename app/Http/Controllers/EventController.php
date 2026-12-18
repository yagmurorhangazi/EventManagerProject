<?php

namespace App\Http\Controllers;

use App\Http\Requests\Event\BrowseEventsRequest;
use App\Models\Category;
use App\Models\Event;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class EventController extends Controller
{
    /** Kart ızgarası 2 ve 3 sütunda da tam dolar. */
    protected const int PER_PAGE = 12;

    public function index(BrowseEventsRequest $request): View
    {
        return view('events.index', [
            'events' => Event::published()
                ->upcoming()
                ->search($request->validated('q'))
                ->inCategory($request->validated('category'))
                ->startingBetween($request->date('from'), $request->date('to'))
                ->with('category')
                ->withCount('activeRegistrations')
                ->orderBy('starts_at')
                ->paginate(self::PER_PAGE)
                ->withQueryString(),
            'categories' => Category::orderBy('name')->pluck('name', 'slug'),
        ]);
    }

    public function show(Request $request, Event $event): View
    {
        Gate::authorize('view', $event);

        // Katılmak için üye olan, giriş yapan ya da e-postasını doğrulayan kişi bu sayfaya geri döner.
        if (! $request->user()?->hasVerifiedEmail()) {
            redirect()->setIntendedUrl(route('events.show', $event));
        }

        return view('events.show', [
            'event' => $event->load('category', 'organizer')->loadCount('activeRegistrations'),
            'isRegistered' => $request->user()?->isRegisteredFor($event) ?? false,
        ]);
    }
}
