<?php

namespace App\Actions\Users;

use App\Models\Event;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class DeleteUserAction
{
    /**
     * Hesabı siler, başlamamış etkinliklerde tuttuğu yerleri boşaltır ve bekleyen başvurusunu kaldırır.
     * Geçmiş kayıtlar katılımcı listelerinde kalır.
     */
    public function execute(User $user): void
    {
        DB::transaction(function () use ($user) {
            $user->registrations()
                ->active()
                ->whereIn('event_id', Event::upcoming()->select('id'))
                ->update(['cancelled_at' => now()]);

            $user->organizerApplications()->pending()->delete();

            $user->delete();
        });
    }
}
