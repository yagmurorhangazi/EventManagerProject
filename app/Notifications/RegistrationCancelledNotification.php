<?php

namespace App\Notifications;

use App\Models\Event;
use App\Models\User;
use Illuminate\Notifications\Messages\MailMessage;

class RegistrationCancelledNotification extends QueuedMailNotification
{
    public function __construct(private readonly Event $event) {}

    public function toMail(User $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject(__('notifications.registration_cancelled.subject', ['event' => $this->event->title]))
            ->line(__('notifications.registration_cancelled.intro', ['event' => $this->event->title]))
            ->line(__('notifications.registration_cancelled.outro'))
            ->action(__('notifications.view_event'), route('events.show', $this->event));
    }
}
