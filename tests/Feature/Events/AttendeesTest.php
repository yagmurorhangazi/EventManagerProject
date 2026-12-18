<?php

use App\Models\Event;
use App\Models\Registration;
use App\Models\User;

beforeEach(function () {
    $this->organizer = User::factory()->organizer()->create();
    $this->event = Event::factory()->for($this->organizer, 'organizer')->create(['slug' => 'caz-gecesi', 'capacity' => 4]);
});

it('lists the people who hold a seat', function () {
    $attendees = Registration::factory()->count(2)->for($this->event)->create()->pluck('user');
    $cancelled = Registration::factory()->cancelled()->for($this->event)->create()->user;
    $elsewhere = Registration::factory()->create()->user;

    $this->actingAs($this->organizer)->get(route('manage.events.attendees.index', $this->event))
        ->assertOk()
        ->assertSee([...$attendees->pluck('email'), '2 / 4', '%50'])
        ->assertSee(route('manage.events.attendees.export', $this->event))
        ->assertDontSee($cancelled->email)
        ->assertDontSee($elsewhere->email);
});

it('has nothing to download before the first registration', function () {
    $this->actingAs($this->organizer)->get(route('manage.events.attendees.index', $this->event))
        ->assertSee(__('attendees.empty'))
        ->assertDontSee(route('manage.events.attendees.export', $this->event));
});

it('downloads the attendees as a csv file', function () {
    $attendee = Registration::factory()->for($this->event)->create()->user;
    $cancelled = Registration::factory()->cancelled()->for($this->event)->create()->user;

    $response = $this->actingAs($this->organizer)->get(route('manage.events.attendees.export', $this->event))
        ->assertOk()
        ->assertDownload('caz-gecesi-katilimcilar.csv')
        ->assertHeader('Content-Type', 'text/csv; charset=UTF-8');

    expect($response->streamedContent())->toContain($attendee->email)->not->toContain($cancelled->email);
});

it('keeps deleted accounts on the list of a past event', function () {
    $registration = Registration::factory()->for(Event::factory()->past()->for($this->organizer, 'organizer'))->create();
    $registration->user->delete();

    $this->actingAs($this->organizer)->get(route('manage.events.attendees.index', $registration->event))
        ->assertSee($registration->user->email);
});

it('shows attendees only to the organizer of the event and to admins', function (string $route) {
    Registration::factory()->for($this->event)->create();

    $this->get(route($route, $this->event))->assertRedirect(route('login'));

    $this->actingAs(User::factory()->create())->get(route($route, $this->event))->assertForbidden();
    $this->actingAs(User::factory()->organizer()->create())->get(route($route, $this->event))->assertForbidden();
    $this->actingAs(User::factory()->admin()->create())->get(route($route, $this->event))->assertOk();
})->with(['manage.events.attendees.index', 'manage.events.attendees.export']);

it('links to the attendees only for people who may see them', function () {
    $link = route('manage.events.attendees.index', $this->event);

    $this->actingAs($this->organizer)->get(route('events.show', $this->event))->assertSee($link);
    $this->get(route('manage.events.index'))->assertSee($link);

    $this->actingAs(User::factory()->create())->get(route('events.show', $this->event))->assertDontSee($link);
});
