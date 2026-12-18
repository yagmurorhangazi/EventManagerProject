<?php

namespace App\Http\Controllers\Admin;

use App\Enums\EventStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Event\IndexAllEventsRequest;
use App\Models\Event;
use Illuminate\Contracts\View\View;

/** Yalnızca listeler; düzenleme, iptal ve silme Manage\EventController üzerinden yürür. */
class EventController extends Controller
{
    public function index(IndexAllEventsRequest $request): View
    {
        return view('admin.events.index', [
            'events' => Event::search($request->validated('q'))
                ->withStatus($request->enum('status', EventStatus::class))
                ->with('category', 'organizer')
                ->withCount('activeRegistrations')
                ->latest('starts_at')
                ->paginate(self::PER_PAGE)
                ->withQueryString(),
        ]);
    }
}
