<?php

use App\Actions\OrganizerApplications\ReviewOrganizerApplicationAction;
use App\Enums\ApplicationStatus;
use App\Enums\UserRole;
use App\Exceptions\ApplicationAlreadyReviewedException;
use App\Models\OrganizerApplication;
use App\Models\User;
use App\Notifications\OrganizerApplicationReviewedNotification;
use Illuminate\Support\Facades\Notification;

beforeEach(function () {
    Notification::fake();
    $this->review = app(ReviewOrganizerApplicationAction::class);
    $this->admin = User::factory()->admin()->create();
});

it('promotes the applicant when approved', function () {
    $application = OrganizerApplication::factory()->create();

    $this->review->execute($application, $this->admin, ApplicationStatus::Approved);

    expect($application->fresh())
        ->status->toBe(ApplicationStatus::Approved)
        ->reviewed_by->toBe($this->admin->id)
        ->reviewed_at->not->toBeNull()
        ->and($application->user->fresh()->role)->toBe(UserRole::Organizer);

    Notification::assertSentTo($application->user, OrganizerApplicationReviewedNotification::class);
});

it('leaves the role alone when rejected', function () {
    $application = OrganizerApplication::factory()->create();

    $this->review->execute($application, $this->admin, ApplicationStatus::Rejected, 'Daha fazla bilgi gerekli.');

    expect($application->fresh())
        ->status->toBe(ApplicationStatus::Rejected)
        ->review_note->toBe('Daha fazla bilgi gerekli.')
        ->and($application->user->fresh()->role)->toBe(UserRole::Attendee);
});

it('never demotes an applicant who became an admin in the meantime', function () {
    $application = OrganizerApplication::factory()->for(User::factory()->admin())->create();

    $this->review->execute($application, $this->admin, ApplicationStatus::Approved);

    expect($application->user->fresh()->role)->toBe(UserRole::Admin);
});

it('refuses to review an application twice', function () {
    $application = OrganizerApplication::factory()->rejected()->create();

    expect(fn () => $this->review->execute($application, $this->admin, ApplicationStatus::Approved))
        ->toThrow(ApplicationAlreadyReviewedException::class);

    expect($application->user->fresh()->role)->toBe(UserRole::Attendee);
    Notification::assertNothingSent();
});
