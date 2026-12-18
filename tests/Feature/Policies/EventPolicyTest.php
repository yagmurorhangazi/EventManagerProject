<?php

use App\Models\Event;
use App\Models\User;
use Illuminate\Support\Facades\Gate;

beforeEach(function () {
    $this->owner = User::factory()->organizer()->create();
    $this->event = Event::factory()->for($this->owner, 'organizer')->create();
});

it('lets the owner and admins manage an event', function (string $ability) {
    $admin = User::factory()->admin()->create();

    expect($this->owner->can($ability, $this->event))->toBeTrue()
        ->and($admin->can($ability, $this->event))->toBeTrue();
})->with(['update', 'delete', 'viewAttendees']);

it('keeps everyone else away from managing it', function (string $ability) {
    $otherOrganizer = User::factory()->organizer()->create();
    $attendee = User::factory()->create();

    expect($otherOrganizer->can($ability, $this->event))->toBeFalse()
        ->and($attendee->can($ability, $this->event))->toBeFalse();
})->with(['update', 'delete', 'viewAttendees']);

it('takes management away from an owner who is no longer an organizer', function () {
    $formerOrganizer = User::factory()->create();
    $event = Event::factory()->for($formerOrganizer, 'organizer')->create();

    expect($formerOrganizer->can('update', $event))->toBeFalse();
});

it('decides who can create events and see all of them', function () {
    expect($this->owner->can('create', Event::class))->toBeTrue()
        ->and(User::factory()->admin()->create()->can('create', Event::class))->toBeTrue()
        ->and(User::factory()->create()->can('create', Event::class))->toBeFalse()
        ->and($this->owner->can('viewAny', Event::class))->toBeFalse()
        ->and(User::factory()->admin()->create()->can('viewAny', Event::class))->toBeTrue();
});

it('shows published and cancelled events to guests', function () {
    expect(Gate::forUser(null)->allows('view', $this->event))->toBeTrue()
        ->and(Gate::forUser(null)->allows('view', Event::factory()->cancelled()->create()))->toBeTrue();
});

it('hides drafts as if they did not exist', function () {
    $draft = Event::factory()->draft()->for($this->owner, 'organizer')->create();

    expect(Gate::forUser(null)->inspect('view', $draft)->status())->toBe(404)
        ->and(Gate::forUser(User::factory()->create())->inspect('view', $draft)->status())->toBe(404)
        ->and($this->owner->can('view', $draft))->toBeTrue()
        ->and(User::factory()->admin()->create()->can('view', $draft))->toBeTrue();
});
