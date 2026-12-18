<?php

namespace App\Actions\OrganizerApplications;

use App\Actions\Users\UpdateUserRoleAction;
use App\Enums\ApplicationStatus;
use App\Enums\UserRole;
use App\Exceptions\ApplicationAlreadyReviewedException;
use App\Models\OrganizerApplication;
use App\Models\User;
use App\Notifications\OrganizerApplicationReviewedNotification;
use Illuminate\Support\Facades\DB;

class ReviewOrganizerApplicationAction
{
    public function __construct(private readonly UpdateUserRoleAction $updateUserRole) {}

    /**
     * @throws ApplicationAlreadyReviewedException
     */
    public function execute(
        OrganizerApplication $application,
        User $reviewer,
        ApplicationStatus $decision,
        ?string $note = null,
    ): void {
        DB::transaction(function () use ($application, $reviewer, $decision, $note) {
            $application = OrganizerApplication::query()->lockForUpdate()->findOrFail($application->id);

            if ($application->status !== ApplicationStatus::Pending) {
                throw new ApplicationAlreadyReviewedException;
            }

            $application->forceFill([
                'status' => $decision,
                'reviewed_by' => $reviewer->id,
                'reviewed_at' => now(),
                'review_note' => $note,
            ])->save();

            // Başvuru beklerken admin yapılmış bir kullanıcının yetkisi düşürülmesin.
            if ($decision === ApplicationStatus::Approved && $application->user->isAttendee()) {
                $this->updateUserRole->execute($application->user, UserRole::Organizer);
            }

            $application->user->notify(new OrganizerApplicationReviewedNotification($application));
        });
    }
}
