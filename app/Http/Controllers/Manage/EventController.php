<?php

namespace App\Http\Controllers\Manage;

use App\Actions\Events\CancelEventAction;
use App\Actions\Events\CreateEventAction;
use App\Actions\Events\DeleteEventAction;
use App\Actions\Events\UpdateEventAction;
use App\Http\Controllers\Controller;
use App\Http\Requests\Event\StoreEventRequest;
use App\Http\Requests\Event\UpdateEventRequest;
use App\Models\Category;
use App\Models\Event;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Gate;

class EventController extends Controller
{
    public function index(Request $request): View
    {
        Gate::authorize('create', Event::class);

        return view('manage.events.index', [
            'events' => $request->user()->organizedEvents()
                ->with('category')
                ->withCount('activeRegistrations')
                ->latest('starts_at')
                ->paginate(self::PER_PAGE),
        ]);
    }

    public function create(): View
    {
        Gate::authorize('create', Event::class);

        return view('manage.events.create', ['categories' => $this->categoryOptions()]);
    }

    public function store(StoreEventRequest $request, CreateEventAction $createEvent): RedirectResponse
    {
        $event = $createEvent->execute($request->user(), $request->eventData(), $request->file('cover_image'));

        return to_route('events.show', $event)->with('status', 'event-created');
    }

    public function edit(Event $event): View
    {
        Gate::authorize('update', $event);

        return view('manage.events.edit', ['event' => $event, 'categories' => $this->categoryOptions()]);
    }

    public function update(UpdateEventRequest $request, Event $event, UpdateEventAction $updateEvent): RedirectResponse
    {
        $updateEvent->execute($event, $request->eventData(), $request->file('cover_image'));

        return to_route('events.show', $event)->with('status', 'event-updated');
    }

    public function cancel(Event $event, CancelEventAction $cancelEvent): RedirectResponse
    {
        Gate::authorize('cancel', $event);

        $cancelEvent->execute($event);

        return back()->with('status', 'event-cancelled');
    }

    public function destroy(Event $event, DeleteEventAction $deleteEvent): RedirectResponse
    {
        Gate::authorize('delete', $event);

        $deleteEvent->execute($event);

        return back()->with('status', 'event-deleted');
    }

    /**
     * @return Collection<int, string>
     */
    private function categoryOptions(): Collection
    {
        return Category::orderBy('name')->pluck('name', 'id');
    }
}
