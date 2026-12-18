<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Event;
use Illuminate\Contracts\View\View;

class HomeController extends Controller
{
    private const int FEATURED_EVENTS = 6;

    public function __invoke(): View
    {
        return view('home', [
            'events' => Event::published()
                ->upcoming()
                ->with('category')
                ->withCount('activeRegistrations')
                ->orderBy('starts_at')
                ->limit(self::FEATURED_EVENTS)
                ->get(),
            'categories' => Category::orderBy('name')->pluck('name', 'slug'),
        ]);
    }
}
