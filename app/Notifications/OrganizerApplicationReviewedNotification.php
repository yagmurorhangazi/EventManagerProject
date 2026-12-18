<?php

namespace App\Notifications;

use App\Enums\ApplicationStatus;
use App\Models\OrganizerApplication;
use App\Models\User;
use Illuminate\Notifications\Messages\MailMessage;

class OrganizerApplicationReviewedNotification extends QueuedMailNotification
{
    public function __construct(private readonly OrganizerApplication $application) {}

    public function toMail(User $notifiable): MailMessage
    {
        return $this->application->status === ApplicationStatus::Approved
            ? $this->approvedMail()
            : $this->rejectedMail();
    }

    private function approvedMail(): MailMessage
    {
        return (new MailMessage)
            ->subject(__('notifications.application_approved.subject'))
            ->line(__('notifications.application_approved.intro'))
            ->action(__('events.create'), route('manage.events.create'));
    }

    private function rejectedMail(): MailMessage
    {
        return (new MailMessage)
            ->subject(__('notifications.application_rejected.subject'))
            ->line(__('notifications.application_rejected.intro'))
            ->line(__('notifications.application_rejected.reason', ['note' => $this->application->review_note]))
            ->line(__('notifications.application_rejected.outro'))
            ->action(__('notifications.apply_again'), route('organizer-application.create'));
    }
}
