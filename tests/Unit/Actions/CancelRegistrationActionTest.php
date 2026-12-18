<?php

use App\Actions\Registrations\CancelRegistrationAction;
use App\Exceptions\EventAlreadyStartedException;
use App\Exceptions\NotRegisteredException;
use App\Models\Event;
use App\Models\Registration;
use App\Models\User;
use App\Notifications\RegistrationCancelledNotification;
use Illuminate\Support\Facades\Notification;

beforeEach(function () {
    Notification::fake();
    $this->cancel = new CancelRegistrationAction;
});

it('frees the seat and keeps the row', function () {
    $registration = Registration::factory()->create();
    $other = Registration::factory()->for($registration->event)->create();

    $this->cancel->execute($registration->event, $registration->user);

    expect($registration->fresh()->isActive())->toBeFalse()
        ->and($other->fresh()->isActive())->toBeTrue()
        ->and($registration->event->activeRegistrations()->count())->toBe(1);

    Notification::assertSentTo($registration->user, RegistrationCancelledNotification::class);
    Notification::assertCount(1);
});

it('refuses users without an active registration', function () {
    $cancelled = Registration::factory()->cancelled()->create();

    expect(fn () => $this->cancel->execute($cancelled->event, $cancelled->user))->toThrow(NotRegisteredException::class)
        ->and(fn () => $this->cancel->execute($cancelled->event, User::factory()->create()))->toThrow(NotRegisteredException::class);

    Notification::assertNothingSent();
});

it('refuses to change the attendance of an event that has started', function () {
    $registration = Registration::factory()->for(Event::factory()->past())->create();

    expect(fn () => $this->cancel->execute($registration->event, $registration->user))
        ->toThrow(EventAlreadyStartedException::class)
        ->and($registration->fresh()->isActive())->toBeTrue();
});
