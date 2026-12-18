<?php

use App\Models\Category;
use App\Models\Event;
use App\Models\Registration;
use Carbon\CarbonImmutable;

it('lists published upcoming events in date order', function () {
    Event::factory()->startingAt(CarbonImmutable::now()->addDays(9))->create(['title' => 'Sonraki Konser']);
    Event::factory()->startingAt(CarbonImmutable::now()->addDays(2))->create(['title' => 'İlk Konser']);
    Event::factory()->draft()->create(['title' => 'Gizli Taslak']);
    Event::factory()->cancelled()->create(['title' => 'İptal Edilen']);
    Event::factory()->past()->create(['title' => 'Geçmiş Konser']);

    $this->get(route('events.index'))
        ->assertOk()
        ->assertSeeInOrder(['İlk Konser', 'Sonraki Konser'])
        ->assertDontSee('Gizli Taslak')
        ->assertDontSee('İptal Edilen')
        ->assertDontSee('Geçmiş Konser');
});

it('combines search, category and date filters', function () {
    $this->travelTo('2027-03-01 12:00');
    $music = Category::factory()->create(['slug' => 'muzik']);
    $at = fn (string $date) => CarbonImmutable::parse($date);

    Event::factory()->for($music)->startingAt($at('2027-03-10 20:00'))->create(['title' => 'Caz Gecesi']);
    Event::factory()->for($music)->startingAt($at('2027-04-10 20:00'))->create(['title' => 'Caz Festivali']);
    Event::factory()->for($music)->startingAt($at('2027-03-11 20:00'))->create(['title' => 'Rock Gecesi']);
    Event::factory()->startingAt($at('2027-03-10 14:00'))->create(['title' => 'Caz Tarihi Semineri']);

    $this->get(route('events.index', ['q' => 'caz', 'category' => 'muzik', 'from' => '2027-03-10', 'to' => '2027-03-10']))
        ->assertOk()
        ->assertSee('Caz Gecesi')
        ->assertDontSee('Caz Festivali')
        ->assertDontSee('Rock Gecesi')
        ->assertDontSee('Caz Tarihi Semineri');
});

it('says so when nothing matches', function () {
    $this->get(route('events.index', ['q' => 'yok']))->assertOk()->assertSee(__('events.empty'));
});

it('treats empty filters as no filter', function () {
    Event::factory()->create(['title' => 'Caz Gecesi']);

    $this->get('/events?q=&category=&from=&to=')->assertOk()->assertSee('Caz Gecesi');
});

it('returns to the plain list when a filter is invalid', function (array $query, string $field) {
    $this->get(route('events.index', $query))
        ->assertRedirect(route('events.index'))
        ->assertSessionHasErrors($field);
})->with([
    'reversed dates' => [['from' => '2027-03-10', 'to' => '2027-03-01'], 'to'],
    'malformed date' => [['from' => 'yarın'], 'from'],
    'end date with a time' => [['from' => '2027-03-10', 'to' => '2027-03-11 20:00'], 'to'],
    'array as search' => [['q' => ['a']], 'q'],
    'search too long' => [['q' => str_repeat('a', 101)], 'q'],
    'array as category' => [['category' => ['a']], 'category'],
    'category too long' => [['category' => str_repeat('a', 101)], 'category'],
]);

it('paginates and keeps the filters in the links', function () {
    Event::factory()->count(13)->create(['title' => 'Caz']);

    $this->get(route('events.index', ['q' => 'caz']))
        ->assertSee(__('pagination.summary', ['from' => 1, 'to' => 12, 'total' => 13]))
        ->assertSee('q=caz&amp;page=2', escape: false);
});

it('shows how many seats are left', function () {
    $event = Event::factory()->create(['capacity' => 3]);
    Registration::factory()->for($event)->create();
    Registration::factory()->cancelled()->for($event)->create();

    $this->get(route('events.index'))->assertSee('2 yer kaldı');

    Registration::factory()->count(2)->for($event)->create();

    $this->get(route('events.index'))->assertSee(__('events.full'));
});

it('features upcoming events on the home page', function () {
    Event::factory()->create(['title' => 'Caz Gecesi']);
    Event::factory()->draft()->create(['title' => 'Gizli Taslak']);

    $this->get(route('home'))->assertOk()->assertSee('Caz Gecesi')->assertDontSee('Gizli Taslak');
});
