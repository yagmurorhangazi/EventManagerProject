<?php

use App\Models\Event;
use App\Models\Registration;
use App\Models\User;
use Carbon\CarbonImmutable;

beforeEach(fn () => $this->user = User::factory()->create());

function registeredEvent(User $user, array $attributes = []): Event
{
    return Registration::factory()->for($user)->for(Event::factory()->state($attributes))->create()->event;
}

it('lists the events the user is registered for, upcoming ones first', function () {
    registeredEvent($this->user, ['title' => 'Geçen Haftaki Konser', 'starts_at' => now()->subWeek(), 'ends_at' => now()->subWeek()->addHour()]);
    registeredEvent($this->user, ['title' => 'Uzak Konser', 'starts_at' => now()->addMonth(), 'ends_at' => now()->addMonth()->addHour()]);
    registeredEvent($this->user, ['title' => 'Yakın Konser', 'starts_at' => now()->addDay(), 'ends_at' => now()->addDay()->addHour()]);
    registeredEvent(User::factory()->create(), ['title' => 'Başkasının Konseri']);
    Registration::factory()->cancelled()->for($this->user)->for(Event::factory(['title' => 'Vazgeçilen Konser']))->create();

    $this->actingAs($this->user)->get(route('dashboard'))
        ->assertOk()
        ->assertSeeInOrder([__('dashboard.upcoming'), 'Yakın Konser', 'Uzak Konser', __('dashboard.past'), 'Geçen Haftaki Konser'])
        ->assertDontSee('Başkasının Konseri')
        ->assertDontSee('Vazgeçilen Konser');
});

it('keeps an event that is going on among the upcoming ones, without a cancel button', function () {
    $event = registeredEvent($this->user, ['starts_at' => CarbonImmutable::now()->subHour(), 'ends_at' => CarbonImmutable::now()->addHour()]);

    $this->actingAs($this->user)->get(route('dashboard'))
        ->assertSee($event->title)
        ->assertDontSee(__('dashboard.past'))
        ->assertDontSee(route('events.registration.destroy', $event));
});

it('marks registered events that were cancelled by the organizer', function () {
    $event = Registration::factory()->for($this->user)->for(Event::factory()->cancelled())->create()->event;

    $this->actingAs($this->user)->get(route('dashboard'))
        ->assertSeeInOrder([$event->title, $event->status->label()])
        ->assertDontSee(route('events.registration.destroy', $event));
});

it('cancels a registration without leaving the dashboard', function () {
    $event = registeredEvent($this->user);

    $this->actingAs($this->user)->get(route('dashboard'))->assertSee(route('events.registration.destroy', $event));

    $this->delete(route('events.registration.destroy', $event))->assertRedirect(route('dashboard'));
    $this->get(route('dashboard'))
        ->assertSee(__('flash.registration-cancelled'))
        ->assertSee(__('dashboard.upcoming_empty'))
        ->assertDontSee($event->title);
});

it('shows organizers how full their upcoming events are', function () {
    $organizer = User::factory()->organizer()->create();
    $event = Event::factory()->for($organizer, 'organizer')->create(['title' => 'Dolmakta Olan', 'capacity' => 3]);
    Registration::factory()->count(2)->for($event)->create();
    Registration::factory()->cancelled()->for($event)->create();
    Event::factory()->past()->for($organizer, 'organizer')->create(['title' => 'Çoktan Bitmiş']);
    Event::factory()->create(['title' => 'Başka Organizatörün']);

    $this->actingAs($organizer)->get(route('dashboard'))
        ->assertSeeInOrder([__('dashboard.organized'), 'Dolmakta Olan', '2 / 3', '%66'])
        ->assertDontSee('Çoktan Bitmiş')
        ->assertDontSee('Başka Organizatörün');
});

it('invites organizers without upcoming events to create one', function () {
    $this->actingAs(User::factory()->organizer()->create())->get(route('dashboard'))
        ->assertSee(__('dashboard.organized_empty'))
        ->assertSee(route('manage.events.create'));
});

it('does not show the organizer section to attendees', function () {
    $this->actingAs($this->user)->get(route('dashboard'))
        ->assertDontSee(__('dashboard.organized'))
        ->assertDontSee(route('manage.events.create'));
});

it('offers a button to the events on every panel page except the event list itself', function () {
    $this->actingAs(User::factory()->organizer()->create());

    foreach (['dashboard', 'manage.events.index', 'profile.edit'] as $page) {
        $this->get(route($page))->assertSeeInOrder(['class="panel-topbar"', 'panel-topbar-action" href="'.route('events.index').'"'], escape: false);
    }

    $this->get(route('events.index'))->assertOk()->assertDontSee('panel-topbar-action" href="'.route('events.index').'"', escape: false);
});

it('offers a button to the home page on every panel page', function (string $page) {
    $this->actingAs(User::factory()->admin()->create())->get(route($page))
        ->assertOk()
        ->assertSee('panel-topbar-action" href="'.route('home').'"', escape: false);
})->with(['dashboard', 'events.index', 'manage.events.index', 'profile.edit', 'admin.users.index']);
