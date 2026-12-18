<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Event;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;

class HomeController extends Controller
{
    /** Biri üst alanda, kalan altısı ızgarada gösterilir. */
    private const int FEATURED_EVENTS = 7;

    public function __invoke(): View
    {
        $events = Event::published()
            ->upcoming()
            ->with('category')
            ->withCount('activeRegistrations')
            ->orderBy('starts_at')
            ->limit(self::FEATURED_EVENTS)
            ->get();

        return view('home', [
            'nextEvent' => $events->shift(),
            'events' => $events,
            // Boş listeye götüren kategori gösterilmez.
            'categories' => Category::whereHas('events', $this->onlyUpcoming(...))
                ->withCount(['events as upcoming_events_count' => $this->onlyUpcoming(...)])
                ->orderBy('name')
                ->get(),
        ]);
    }

    /**
     * @param  Builder<Event>  $query
     */
    private function onlyUpcoming(Builder $query): void
    {
        $query->published()->upcoming();
    }
}
