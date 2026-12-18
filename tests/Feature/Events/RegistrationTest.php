<?php

use App\Models\Event;
use App\Models\Registration;
use App\Models\User;
use Illuminate\Support\Facades\URL;

it('registers and cancels from the event page', function () {
    $event = Event::factory()->create();
    $user = User::factory()->create();

    $this->actingAs($user)->get(route('events.show', $event))->assertSee(__('events.register'));

    $this->followingRedirects()->post(route('events.registration.store', $event))
        ->assertSee(__('flash.registered'))
        ->assertSee(__('events.registered'))
        ->assertSee(__('events.cancel_registration'));

    $this->followingRedirects()->delete(route('events.registration.destroy', $event))
        ->assertSee(__('flash.registration-cancelled'))
        ->assertSee(__('events.register'));

    expect($user->isRegisteredFor($event))->toBeFalse();
});

it('explains why a registration was refused', function (Closure $makeEvent, string $rule) {
    $event = $makeEvent();

    $this->actingAs(User::factory()->create())->from(route('events.show', $event))->followingRedirects()
        ->post(route('events.registration.store', $event))
        ->assertOk()
        ->assertSee(__("business_rules.{$rule}"));

    expect(auth()->user()->isRegisteredFor($event))->toBeFalse();
})->with([
    'full' => [fn () => Registration::factory()->for(Event::factory(['capacity' => 1]))->create()->event, 'event_full'],
    'past' => [fn () => Event::factory()->past()->create(), 'event_already_started'],
    'cancelled' => [fn () => Event::factory()->cancelled()->create(), 'event_not_published'],
]);

it('refuses a second registration of the same user', function () {
    $registration = Registration::factory()->create();

    $this->actingAs($registration->user)->from(route('events.show', $registration->event))->followingRedirects()
        ->post(route('events.registration.store', $registration->event))
        ->assertSee(__('business_rules.already_registered'));

    expect(Registration::count())->toBe(1);
});

it('offers no registration button when it would be refused', function (Closure $makeEvent) {
    $event = $makeEvent();

    $this->actingAs(User::factory()->create())->get(route('events.show', $event))
        ->assertOk()
        ->assertDontSee(route('events.registration.store', $event));
})->with([
    'full' => fn () => Registration::factory()->for(Event::factory(['capacity' => 1]))->create()->event,
    'past' => fn () => Event::factory()->past()->create(),
    'cancelled' => fn () => Event::factory()->cancelled()->create(),
]);

it('does not advertise free seats once registration is closed', function (string $state) {
    $event = Event::factory()->{$state}()->create(['capacity' => 48]);

    $this->get(route('events.show', $event))
        ->assertSee(__('events.registration_closed'))
        ->assertDontSee(trans_choice('events.remaining', 48));
})->with(['past', 'cancelled']);

it('brings guests back to the event after they log in', function () {
    $event = Event::factory()->create();
    $user = User::factory()->create();

    $this->from(route('events.show', $event))->post(route('events.registration.store', $event))
        ->assertRedirect(route('login'));

    $this->post(route('login.store'), ['email' => $user->email, 'password' => 'password'])
        ->assertRedirect(route('events.show', $event));
});

it('brings newcomers back to the event after they sign up and verify their email', function () {
    $event = Event::factory()->create();
    $eventPage = route('events.show', $event);

    $this->get($eventPage)->assertSee([route('register'), __('events.sign_up_to_join')]);

    $this->post(route('register.store'), [
        'name' => 'Ayşe Yılmaz',
        'email' => 'ayse@example.com',
        'password' => 'guclu-sifre-1',
        'password_confirmation' => 'guclu-sifre-1',
        'role' => 'attendee',
    ])->assertRedirect($eventPage);

    $this->get($eventPage)
        ->assertSee([route('verification.notice'), __('events.verify_to_join')])
        ->assertDontSee(route('events.registration.store', $event));

    $user = User::firstWhere('email', 'ayse@example.com');
    $verify = URL::temporarySignedRoute('verification.verify', now()->addHour(), ['id' => $user->id, 'hash' => sha1($user->email)]);

    $this->get($verify)->assertRedirect($eventPage);
    $this->get($eventPage)->assertSee(route('events.registration.store', $event));
});

it('does not change where members go after logging in again', function () {
    $event = Event::factory()->create();
    $user = User::factory()->create();

    $this->actingAs($user)->get(route('events.show', $event))->assertSessionMissing('url.intended');
});

it('requires a verified email address', function () {
    $this->actingAs(User::factory()->unverified()->create())
        ->post(route('events.registration.store', Event::factory()->create()))
        ->assertRedirect(route('verification.notice'));

    expect(Registration::count())->toBe(0);
});

it('does not reveal drafts', function () {
    $draft = Event::factory()->draft()->create();
    $this->actingAs(User::factory()->create());

    $this->post(route('events.registration.store', $draft))->assertNotFound();
    $this->delete(route('events.registration.destroy', $draft))->assertNotFound();
});

it('only cancels the registration of the current user', function () {
    $registration = Registration::factory()->create();

    $this->actingAs(User::factory()->create())->delete(route('events.registration.destroy', $registration->event));

    expect($registration->fresh()->isActive())->toBeTrue();
});

it('limits how fast one user can send registration requests', function () {
    $event = Event::factory()->create();
    $this->actingAs(User::factory()->create());

    foreach (range(1, 10) as $attempt) {
        $this->post(route('events.registration.store', $event))->assertRedirect();
    }

    $this->post(route('events.registration.store', $event))->assertTooManyRequests();

    $this->actingAs(User::factory()->create())->post(route('events.registration.store', $event))->assertRedirect();
});
