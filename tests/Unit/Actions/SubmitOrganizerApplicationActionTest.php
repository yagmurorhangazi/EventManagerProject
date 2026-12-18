<?php

use App\Actions\OrganizerApplications\SubmitOrganizerApplicationAction;
use App\Enums\ApplicationStatus;
use App\Exceptions\ApplicationAlreadyPendingException;
use App\Models\OrganizerApplication;
use App\Models\User;

it('creates a pending application', function () {
    $user = User::factory()->create();

    $application = (new SubmitOrganizerApplicationAction)->execute($user, ['motivation' => 'Konser düzenliyorum.']);

    expect($application->fresh())
        ->user_id->toBe($user->id)
        ->status->toBe(ApplicationStatus::Pending);
});

it('refuses a second application while one is pending', function () {
    $user = User::factory()->create();
    OrganizerApplication::factory()->for($user)->create();

    expect(fn () => (new SubmitOrganizerApplicationAction)->execute($user, ['motivation' => 'Tekrar.']))
        ->toThrow(ApplicationAlreadyPendingException::class);
});

it('accepts a new application after a rejection', function () {
    $user = User::factory()->create();
    OrganizerApplication::factory()->rejected()->for($user)->create();

    (new SubmitOrganizerApplicationAction)->execute($user, ['motivation' => 'Yeniden başvuruyorum.']);

    expect($user->organizerApplications()->count())->toBe(2);
});
