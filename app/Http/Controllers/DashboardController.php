<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /** Panel yalnızca özet gösterir; tamamı "Etkinliklerim" sayfasındadır. */
    private const int ORGANIZED_EVENTS_LIMIT = 5;

    public function __invoke(Request $request): View
    {
        $user = $request->user();

        return view('dashboard', [
            'upcomingEvents' => $user->registeredEvents()->notEnded()->orderBy('starts_at')->get(),
            'pastEvents' => $user->registeredEvents()->ended()->latest('starts_at')->paginate(self::PER_PAGE),
            'organizedEvents' => $user->can('create', Event::class)
                ? $user->organizedEvents()
                    ->notEnded()
                    ->with('category')
                    ->withCount('activeRegistrations')
                    ->orderBy('starts_at')
                    ->limit(self::ORGANIZED_EVENTS_LIMIT)
                    ->get()
                : null,
        ]);
    }
}
