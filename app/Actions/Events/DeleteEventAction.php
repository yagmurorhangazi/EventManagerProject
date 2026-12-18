<?php

namespace App\Actions\Events;

use App\Models\Event;
use Illuminate\Support\Facades\DB;

class DeleteEventAction
{
    public function __construct(private readonly NotifyAttendeesOfCancellationAction $notifyAttendees) {}

    public function execute(Event $event): void
    {
        DB::transaction(function () use ($event) {
            // Kilit, silme sırasında yeni kayıt alınıp o kişinin habersiz kalmasını engeller.
            $event = Event::query()->lockForUpdate()->findOrFail($event->id);

            // İptal edilmiş etkinlikte haber zaten verilmiştir, başlamış etkinlikte ise gereksizdir.
            if ($event->isOpenForRegistration()) {
                $this->notifyAttendees->execute($event);
            }

            $event->delete();
        });
    }
}
