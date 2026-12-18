<?php

use App\Enums\ApplicationStatus;
use App\Enums\UserRole;
use App\Models\OrganizerApplication;
use App\Models\User;

const MOTIVATION = 'Her ay üniversitede ücretsiz film gösterimleri düzenliyorum.';

it('lets an attendee apply and shows the pending state', function () {
    $this->actingAs(User::factory()->create());

    $this->get(route('organizer-application.create'))->assertOk()->assertSee(__('organizer_applications.apply_submit'));

    $this->followingRedirects()->post(route('organizer-application.store'), ['motivation' => MOTIVATION])
        ->assertSee(__('flash.application-submitted'))
        ->assertSee(__('organizer_applications.pending_title'))
        ->assertDontSee(__('organizer_applications.apply_submit'));
});

it('asks for a meaningful motivation', function (array $data) {
    $this->actingAs(User::factory()->create())
        ->post(route('organizer-application.store'), $data)
        ->assertSessionHasErrors('motivation');

    expect(OrganizerApplication::count())->toBe(0);
})->with([
    'missing' => [[]],
    'empty' => [['motivation' => '']],
    'too short' => [['motivation' => 'Lütfen']],
    'too long' => [['motivation' => str_repeat('a', 1001)]],
    'a list' => [['motivation' => array_fill(0, 30, 'a')]],
]);

it('explains that a second application is not possible while one is pending', function () {
    $application = OrganizerApplication::factory()->create();

    $this->actingAs($application->user)->from(route('organizer-application.create'))->followingRedirects()
        ->post(route('organizer-application.store'), ['motivation' => MOTIVATION])
        ->assertSee(__('business_rules.application_already_pending'));

    expect(OrganizerApplication::count())->toBe(1);
});

it('shows the reason of a rejection and allows applying again', function () {
    $application = OrganizerApplication::factory()->rejected()->create(['review_note' => 'Örnek etkinlik ekle.']);

    $this->actingAs($application->user)->get(route('organizer-application.create'))
        ->assertSee('Örnek etkinlik ekle.')
        ->assertSee(__('organizer_applications.apply_submit'));
});

it('is only open to verified attendees', function () {
    $this->actingAs(User::factory()->organizer()->create())->get(route('organizer-application.create'))->assertForbidden();
    $this->actingAs(User::factory()->organizer()->create())->post(route('organizer-application.store'))->assertForbidden();
    $this->actingAs(User::factory()->unverified()->create())->get(route('organizer-application.create'))
        ->assertRedirect(route('verification.notice'));
});

describe('review', function () {
    beforeEach(fn () => $this->actingAs(User::factory()->admin()->create()));

    it('lists pending applications first', function () {
        OrganizerApplication::factory()->for(User::factory(['name' => 'Bekleyen Kişi']))->create(['created_at' => now()->subDay()]);
        OrganizerApplication::factory()->approved()->for(User::factory(['name' => 'Onaylı Kişi']))->create();

        $this->get(route('admin.organizer-applications.index'))->assertSeeInOrder(['Bekleyen Kişi', 'Onaylı Kişi']);
    });

    it('approves an application', function () {
        $application = OrganizerApplication::factory()->create(['motivation' => MOTIVATION]);

        $this->get(route('admin.organizer-applications.show', $application))->assertOk()->assertSee(MOTIVATION);

        $this->put(route('admin.organizer-applications.update', $application), ['status' => ApplicationStatus::Approved->value])
            ->assertSessionHas('status', 'application-reviewed');

        expect($application->user->fresh()->role)->toBe(UserRole::Organizer);

        $this->get(route('admin.organizer-applications.show', $application))
            ->assertOk()
            ->assertDontSee('name="status"', escape: false);
    });

    it('requires a reason to reject', function () {
        $application = OrganizerApplication::factory()->create();

        $this->put(route('admin.organizer-applications.update', $application), ['status' => ApplicationStatus::Rejected->value])
            ->assertSessionHasErrors(['review_note' => __('organizer_applications.note_required')]);

        expect($application->fresh()->status)->toBe(ApplicationStatus::Pending);
    });

    it('refuses an incomplete or malformed decision', function (array $data, string $field) {
        $application = OrganizerApplication::factory()->create();

        $this->put(route('admin.organizer-applications.update', $application), $data)->assertSessionHasErrors($field);

        expect($application->fresh()->status)->toBe(ApplicationStatus::Pending);
    })->with([
        'no decision' => [[], 'status'],
        'note too long' => [['status' => 'rejected', 'review_note' => str_repeat('a', 501)], 'review_note'],
        'array as note' => [['status' => 'rejected', 'review_note' => ['a']], 'review_note'],
    ]);

    it('does not need a note to approve', function () {
        $this->put(route('admin.organizer-applications.update', OrganizerApplication::factory()->create()), [
            'status' => ApplicationStatus::Approved->value,
            'review_note' => '',
        ])->assertSessionHasNoErrors();
    });

    it('explains that an application was already reviewed', function () {
        $application = OrganizerApplication::factory()->approved()->create();

        $this->from(route('admin.organizer-applications.index'))->followingRedirects()
            ->put(route('admin.organizer-applications.update', $application), ['status' => ApplicationStatus::Approved->value])
            ->assertSee(__('business_rules.application_already_reviewed'));
    });
});
