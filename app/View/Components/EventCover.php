<?php

namespace App\View\Components;

use App\Contracts\ImageStorage;
use App\Models\Event;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class EventCover extends Component
{
    public readonly ?string $imageUrl;

    public function __construct(public readonly Event $event, ImageStorage $images)
    {
        $this->imageUrl = $event->cover_image_path ? $images->url($event->cover_image_path) : null;
    }

    public function render(): View
    {
        return view('components.event-cover');
    }
}
