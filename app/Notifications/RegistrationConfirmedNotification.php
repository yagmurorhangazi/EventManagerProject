<?php

namespace App\Notifications;

use App\Models\Event;
use App\Models\User;
use Illuminate\Notifications\Messages\MailMessage;

class RegistrationConfirmedNotification extends QueuedMailNotification
{
    public function __construct(private readonly Event $event) {}

    public function toMail(User $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject(__('notifications.registration_confirmed.subject', ['event' => $this->event->title]))
            ->line(__('notifications.registration_confirmed.intro', ['event' => $this->event->title]))
            ->line(__('notifications.when', ['date' => $this->event->starts_at->isoFormat('D MMMM YYYY dddd, HH:mm')]))
            ->line(__('notifications.where', ['venue' => $this->event->venue, 'address' => $this->event->address]))
            ->action(__('notifications.view_event'), route('events.show', $this->event))
            ->line(__('notifications.registration_confirmed.outro'));
    }
}
