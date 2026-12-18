<?php

namespace App\Actions\Registrations;

use App\Enums\EventStatus;
use App\Exceptions\AlreadyRegisteredException;
use App\Exceptions\EventAlreadyStartedException;
use App\Exceptions\EventFullException;
use App\Exceptions\EventNotPublishedException;
use App\Models\Event;
use App\Models\Registration;
use App\Models\User;
use App\Notifications\RegistrationConfirmedNotification;
use Illuminate\Support\Facades\DB;

class RegisterForEventAction
{
    /**
     * @throws EventNotPublishedException
     * @throws EventAlreadyStartedException
     * @throws AlreadyRegisteredException
     * @throws EventFullException
     */
    public function execute(Event $event, User $user): Registration
    {
        return DB::transaction(function () use ($event, $user) {
            // Aynı etkinliğe gelen istekler burada sıraya girer: kilit, sayım ile yazma arasında
            // başka bir kaydın son yeri kapmasını engeller. Transaction'ın ilk sorgusu bu olmalı;
            // MySQL'de daha önce yapılan bir okuma, sayımın eski veriyi görmesine yol açar.
            $event = Event::query()->lockForUpdate()->findOrFail($event->id);

            $this->ensureOpenForRegistration($event);

            $registration = $event->registrations()->firstOrNew(['user_id' => $user->id]);

            if ($registration->exists && $registration->isActive()) {
                throw new AlreadyRegisteredException;
            }

            if ($event->activeRegistrations()->count() >= $event->capacity) {
                throw new EventFullException;
            }

            // Daha önce iptal edilmiş kayıt varsa yeni satır açılmaz, aynı satır yeniden etkinleşir.
            $registration->fill(['cancelled_at' => null])->save();

            $user->notify(new RegistrationConfirmedNotification($event));

            return $registration;
        });
    }

    private function ensureOpenForRegistration(Event $event): void
    {
        if ($event->status !== EventStatus::Published) {
            throw new EventNotPublishedException;
        }

        if ($event->hasStarted()) {
            throw new EventAlreadyStartedException;
        }
    }
}
