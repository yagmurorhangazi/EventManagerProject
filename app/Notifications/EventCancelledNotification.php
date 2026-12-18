<?php

namespace App\Notifications;

use App\Models\Event;
use App\Models\User;
use Illuminate\Notifications\Messages\MailMessage;

/** İptal edilen ve silinen etkinlikler için ortaktır; silinenin sayfası açılmadığından ona bağlantı verilmez. */
class EventCancelledNotification extends QueuedMailNotification
{
    public function __construct(private readonly Event $event) {}

    public function toMail(User $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject(__('notifications.event_cancelled.subject', ['event' => $this->event->title]))
            ->line(__('notifications.event_cancelled.intro', [
                'event' => $this->event->title,
                'date' => $this->event->starts_at->isoFormat('D MMMM YYYY dddd, HH:mm'),
            ]))
            ->line(__('notifications.event_cancelled.outro'))
            ->action(__('notifications.browse_events'), route('events.index'));
    }
}
