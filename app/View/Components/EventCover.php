<?php

namespace App\View\Components;

use App\Contracts\ImageStorage;
use App\Models\Event;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class EventCover extends Component
{
    /** resources/scss/app.scss içindeki .event-cover--N sınıflarının sayısı. */
    private const int COLOR_COUNT = 5;

    public readonly ?string $imageUrl;

    public readonly int $color;

    public function __construct(public readonly Event $event, ImageStorage $images)
    {
        $this->imageUrl = $event->cover_image_path ? $images->url($event->cover_image_path) : null;
        $this->color = $event->category_id % self::COLOR_COUNT;
    }

    public function render(): View
    {
        return view('components.event-cover');
    }
}
