<?php

use App\Models\Category;
use App\Models\Event;
use App\Models\User;
use Carbon\CarbonImmutable;

it('shows a published event to guests', function () {
    $event = Event::factory()->startingAt(CarbonImmutable::parse('2027-05-20 20:00'))->create(['title' => 'Caz Gecesi']);

    $this->get(route('events.show', $event))
        ->assertOk()
        ->assertSee(['Caz Gecesi', '20 Mayıs 2027 Perşembe, 20:00', $event->venue, $event->organizer->name])
        ->assertDontSee(__('events.registered'))
        ->assertDontSee(route('manage.events.edit', $event));
});

it('offers a link to share only for published events', function () {
    $event = Event::factory()->create();

    $this->get(route('events.show', $event))
        ->assertSee(__('events.share.title'))
        ->assertSee('value="'.route('events.show', $event).'"', escape: false);

    foreach ([Event::factory()->draft()->create(), Event::factory()->cancelled()->create()] as $unpublished) {
        $this->actingAs($unpublished->organizer)->get(route('events.show', $unpublished))
            ->assertOk()
            ->assertDontSee(__('events.share.title'));
    }
});

it('describes the event in link previews', function () {
    $event = Event::factory()->create(['title' => 'Caz Gecesi', 'description' => "İlk satır.\n\nİkinci satır."]);

    $this->get(route('events.show', $event))
        ->assertSee('<meta property="og:title" content="Caz Gecesi">', escape: false)
        ->assertSee('<meta property="og:description" content="İlk satır. İkinci satır.">', escape: false);
});

it('gives every category one of the six cover colors', function () {
    $event = Event::factory()->for(Category::factory()->state(['id' => 7]))->create();

    $this->get(route('events.show', $event))->assertSee('category-color--1');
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
