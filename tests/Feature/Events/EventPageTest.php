<?php

use App\Models\Event;
use App\Models\User;
use Carbon\CarbonImmutable;

it('shows a published event to guests', function () {
    $event = Event::factory()->startingAt(CarbonImmutable::parse('2027-05-20 20:00'))->create(['title' => 'Caz Gecesi']);

    $this->get(route('events.show', $event))
        ->assertOk()
        ->assertSee(['Caz Gecesi', '20 Mayıs 2027 Perşembe, 20:00', $event->venue, $event->organizer->name])
        ->assertDontSee(route('manage.events.edit', $event));
});

it('hides drafts from everyone but their managers', function () {
    $event = Event::factory()->draft()->create();

    $this->get(route('events.show', $event))->assertNotFound();
    $this->actingAs(User::factory()->organizer()->create())->get(route('events.show', $event))->assertNotFound();

    $this->actingAs($event->organizer)->get(route('events.show', $event))
        ->assertOk()
        ->assertSee(__('events.draft_notice'))
        ->assertSee(route('manage.events.edit', $event));
});

it('tells visitors that an event was cancelled', function () {
    $this->get(route('events.show', Event::factory()->cancelled()->create()))
        ->assertOk()
        ->assertSee(__('events.cancelled_notice'));
});

it('does not serve deleted events', function () {
    $event = Event::factory()->create();
    $event->delete();

    $this->get(route('events.show', $event))->assertNotFound();
});

it('escapes everything the organizer typed', function () {
    $payload = '<script>alert(1)</script>';
    $event = Event::factory()->create(array_fill_keys(['title', 'description', 'venue', 'address'], $payload));

    $this->get(route('events.show', $event))->assertOk()->assertDontSee($payload, escape: false);
    $this->get(route('events.index'))->assertOk()->assertDontSee($payload, escape: false);
});
