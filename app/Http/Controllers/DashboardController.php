<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Event;
use App\Models\Registration;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /** Panel yalnızca özet gösterir; tamamı "Etkinliklerim" sayfasındadır. */
    private const int ORGANIZED_EVENTS_LIMIT = 5;

    public function __invoke(Request $request): View
    {
        $user = $request->user();
        $upcomingEvents = $user->registeredEvents()->notEnded()->orderBy('starts_at')->get();
        $pastEvents = $user->registeredEvents()->ended()->latest('starts_at')->paginate(self::PER_PAGE);
        $organizedEvents = $user->can('create', Event::class)
            ? $user->organizedEvents()
                ->notEnded()
                ->with('category')
                ->withCount('activeRegistrations')
                ->orderBy('starts_at')
                ->limit(self::ORGANIZED_EVENTS_LIMIT)
                ->get()
            : null;

        return view('dashboard', [
            'upcomingEvents' => $upcomingEvents,
            'pastEvents' => $pastEvents,
            'organizedEvents' => $organizedEvents,
            'dashboardStats' => $this->stats($user, $upcomingEvents->count(), $pastEvents->total()),
        ]);
    }

    /**
     * @return list<array{label: string, value: int, icon: string, tone: string}>
     */
    private function stats(User $user, int $upcomingCount, int $pastCount): array
    {
        if ($user->isAdmin()) {
            return [
                $this->stat(__('dashboard.stats.users'), User::count(), 'people', 'primary'),
                $this->stat(__('dashboard.stats.events'), Event::count(), 'calendar2-event', 'violet'),
                $this->stat(__('dashboard.stats.registrations'), Registration::active()->count(), 'ticket-perforated', 'success'),
                $this->stat(__('dashboard.stats.categories'), Category::count(), 'tags', 'warning'),
            ];
        }

        if ($user->isOrganizer()) {
            $attendeeCount = Registration::active()
                ->whereHas('event', fn ($query) => $query
                    ->where('organizer_id', $user->id)
                    ->notEnded())
                ->count();

            return [
                $this->stat(__('dashboard.stats.organized'), $user->organizedEvents()->notEnded()->count(), 'calendar3', 'primary'),
                $this->stat(__('dashboard.stats.attendees'), $attendeeCount, 'people', 'violet'),
                $this->stat(__('dashboard.stats.upcoming'), $upcomingCount, 'bookmark-check', 'success'),
                $this->stat(__('dashboard.stats.past'), $pastCount, 'clock-history', 'warning'),
            ];
        }

        return [
            $this->stat(__('dashboard.stats.upcoming'), $upcomingCount, 'bookmark-check', 'primary'),
            $this->stat(__('dashboard.stats.past'), $pastCount, 'clock-history', 'violet'),
            $this->stat(__('dashboard.stats.available'), Event::published()->notEnded()->count(), 'compass', 'success'),
        ];
    }

    /**
     * @return array{label: string, value: int, icon: string, tone: string}
     */
    private function stat(string $label, int $value, string $icon, string $tone): array
    {
        return compact('label', 'value', 'icon', 'tone');
    }
}
