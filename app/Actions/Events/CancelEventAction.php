<?php

namespace App\Actions\Events;

use App\Enums\EventStatus;
use App\Exceptions\InvalidEventStatusTransitionException;
use App\Models\Event;
use Illuminate\Support\Facades\DB;

class CancelEventAction
{
    /**
     * @throws InvalidEventStatusTransitionException
     */
    public function execute(Event $event): void
    {
        DB::transaction(function () use ($event) {
            $event = Event::query()->lockForUpdate()->findOrFail($event->id);

            if (! $event->status->canTransitionTo(EventStatus::Cancelled)) {
                throw new InvalidEventStatusTransitionException;
            }

            $event->update(['status' => EventStatus::Cancelled]);
        });
    }
}
