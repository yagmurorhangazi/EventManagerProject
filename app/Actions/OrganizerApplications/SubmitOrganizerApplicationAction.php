<?php

namespace App\Actions\OrganizerApplications;

use App\Exceptions\ApplicationAlreadyPendingException;
use App\Models\OrganizerApplication;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class SubmitOrganizerApplicationAction
{
    /**
     * @param  array{motivation: string}  $data
     *
     * @throws ApplicationAlreadyPendingException
     */
    public function execute(User $user, array $data): OrganizerApplication
    {
        return DB::transaction(function () use ($user, $data) {
            // Aynı anda gelen iki istek (çift tıklama) iki başvuru oluşturmasın.
            User::query()->lockForUpdate()->findOrFail($user->id);

            if ($user->organizerApplications()->pending()->exists()) {
                throw new ApplicationAlreadyPendingException;
            }

            return $user->organizerApplications()->create($data);
        });
    }
}
