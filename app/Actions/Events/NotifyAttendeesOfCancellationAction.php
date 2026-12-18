<?php

namespace App\Actions\Events;

use App\Models\Event;
use App\Models\User;
use App\Notifications\EventCancelledNotification;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Notification;

class NotifyAttendeesOfCancellationAction
{
    private const int CHUNK_SIZE = 500;

    public function execute(Event $event): void
    {
        $event->attendees()->chunkById(
            self::CHUNK_SIZE,
            /** @param Collection<int, User> $attendees */
            fn (Collection $attendees) => Notification::send($attendees, new EventCancelledNotification($event)),
        );
    }
}
