<?php

use App\Actions\Registrations\RegisterForEventAction;
use App\Exceptions\AlreadyRegisteredException;
use App\Exceptions\EventAlreadyStartedException;
use App\Exceptions\EventFullException;
use App\Exceptions\EventNotPublishedException;
use App\Models\Event;
use App\Models\Registration;
use App\Models\User;
use App\Notifications\RegistrationConfirmedNotification;
use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\Notification;

beforeEach(function () {
    Notification::fake();
    $this->register = new RegisterForEventAction;
    $this->user = User::factory()->create();
});

it('registers a user for an open event', function () {
    $event = Event::factory()->create();

    $registration = $this->register->execute($event, $this->user);

    expect($registration->fresh())
        ->event_id->toBe($event->id)
        ->user_id->toBe($this->user->id)
        ->isActive()->toBeTrue()
        ->and($this->user->isRegisteredFor($event))->toBeTrue();

    Notification::assertSentToTimes($this->user, RegistrationConfirmedNotification::class, 1);
});

it('gives away the last seat but not one more', function () {
    $event = Event::factory()->create(['capacity' => 2]);
    Registration::factory()->for($event)->create();

    $this->register->execute($event, $this->user);

    expect(fn () => $this->register->execute($event, User::factory()->create()))->toThrow(EventFullException::class)
        ->and($event->activeRegistrations()->count())->toBe(2);
});

it('does not count cancelled registrations as taken seats', function () {
    $event = Event::factory()->create(['capacity' => 1]);
    Registration::factory()->cancelled()->for($event)->create();

    $this->register->execute($event, $this->user);

    expect($this->user->isRegisteredFor($event))->toBeTrue();
});

it('refuses to register the same user twice', function () {
    $event = Event::factory()->create();
    $this->register->execute($event, $this->user);

    expect(fn () => $this->register->execute($event, $this->user))->toThrow(AlreadyRegisteredException::class)
        ->and($event->registrations()->count())->toBe(1);
});

it('tells a registered user so, even when the event is full', function () {
    $event = Event::factory()->create(['capacity' => 1]);
    $this->register->execute($event, $this->user);

    expect(fn () => $this->register->execute($event, $this->user))->toThrow(AlreadyRegisteredException::class);
});

it('reopens the same row when a user registers again after cancelling', function () {
    $event = Event::factory()->create();
    $cancelled = Registration::factory()->cancelled()->for($event)->for($this->user)->create();

    $registration = $this->register->execute($event, $this->user);

    expect($registration->id)->toBe($cancelled->id)
        ->and($registration->fresh()->isActive())->toBeTrue()
        ->and($event->registrations()->count())->toBe(1);
});

it('needs a free seat to register again after cancelling', function () {
    $event = Event::factory()->create(['capacity' => 1]);
    Registration::factory()->cancelled()->for($event)->for($this->user)->create();
    Registration::factory()->for($event)->create();

    expect(fn () => $this->register->execute($event, $this->user))->toThrow(EventFullException::class);
});

it('refuses events that have started', function () {
    $this->freezeSecond();
    $past = Event::factory()->past()->create();
    $startingNow = Event::factory()->startingAt(CarbonImmutable::now())->create();

    expect(fn () => $this->register->execute($past, $this->user))->toThrow(EventAlreadyStartedException::class)
        ->and(fn () => $this->register->execute($startingNow, $this->user))->toThrow(EventAlreadyStartedException::class);

    Notification::assertNothingSent();
});

it('refuses events that are not published', function (string $state) {
    $event = Event::factory()->{$state}()->create();

    expect(fn () => $this->register->execute($event, $this->user))->toThrow(EventNotPublishedException::class);
})->with(['draft', 'cancelled']);

it('decides on the stored event, not on the stale copy it was given', function () {
    $stale = Event::factory()->create();
    Event::whereKey($stale->id)->update(['capacity' => 0]);

    expect(fn () => $this->register->execute($stale, $this->user))->toThrow(EventFullException::class);
});
