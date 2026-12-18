<?php

namespace App\Policies;

use App\Enums\EventStatus;
use App\Models\Event;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class EventPolicy
{
    /** Yönetim ekranındaki tüm etkinlikler listesi; herkese açık liste yetki gerektirmez. */
    public function viewAny(User $user): bool
    {
        return $user->isAdmin();
    }

    /** Taslaklar yetkisizlere 403 yerine 404 döner; varlıkları belli edilmez. */
    public function view(?User $user, Event $event): Response
    {
        $isVisible = $event->status !== EventStatus::Draft
            || ($user !== null && $this->manages($user, $event));

        return $isVisible ? Response::allow() : Response::denyAsNotFound();
    }

    public function create(User $user): bool
    {
        return $user->isAdmin() || $user->isOrganizer();
    }

    public function update(User $user, Event $event): bool
    {
        return $this->manages($user, $event);
    }

    public function delete(User $user, Event $event): bool
    {
        return $this->manages($user, $event);
    }

    public function viewAttendees(User $user, Event $event): bool
    {
        return $this->manages($user, $event);
    }

    private function manages(User $user, Event $event): bool
    {
        return $user->isAdmin()
            || ($user->isOrganizer() && $event->organizer_id === $user->id);
    }
}
