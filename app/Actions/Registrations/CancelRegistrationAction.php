<?php

namespace App\Actions\Registrations;

use App\Exceptions\EventAlreadyStartedException;
use App\Exceptions\NotRegisteredException;
use App\Models\Event;
use App\Models\User;
use App\Notifications\RegistrationCancelledNotification;
use Illuminate\Support\Facades\DB;

class CancelRegistrationAction
{
    /**
     * @throws EventAlreadyStartedException
     * @throws NotRegisteredException
     */
    public function execute(Event $event, User $user): void
    {
        if ($event->hasStarted()) {
            throw new EventAlreadyStartedException;
        }

        DB::transaction(function () use ($event, $user) {
            // Etkinlik satırını kilitlemek gerekmez: iptal yalnızca yer açar, kapasiteyi aşamaz.
            $registration = $event->activeRegistrations()->whereBelongsTo($user)->lockForUpdate()->first();

            if ($registration === null) {
                throw new NotRegisteredException;
            }

            $registration->update(['cancelled_at' => now()]);

            $user->notify(new RegistrationCancelledNotification($event));
        });
    }
}
