<?php

use App\Enums\EventStatus;
use App\Models\Category;
use App\Models\Event;
use App\Models\Registration;
use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Database\UniqueConstraintViolationException;

it('is a draft until told otherwise', function () {
    expect((new Event)->status)->toBe(EventStatus::Draft);
});

it('lists only published events', function () {
    $published = Event::factory()->create();
    Event::factory()->draft()->create();
    Event::factory()->cancelled()->create();

    expect(Event::published()->pluck('id')->all())->toBe([$published->id]);
});

it('treats an event as upcoming until the moment it starts', function () {
    $this->freezeSecond();
    $upcoming = Event::factory()->startingAt(CarbonImmutable::now()->addSecond())->create();
    $starting = Event::factory()->startingAt(CarbonImmutable::now())->create();
    $past = Event::factory()->past()->create();

    expect(Event::upcoming()->pluck('id')->all())->toBe([$upcoming->id])
        ->and($upcoming->hasStarted())->toBeFalse()
        ->and($starting->hasStarted())->toBeTrue()
        ->and($past->hasStarted())->toBeTrue();
});

it('searches in the title, ignoring case', function () {
    $match = Event::factory()->create(['title' => 'Caz Gecesi']);
    Event::factory()->create(['title' => 'Maraton', 'description' => 'caz yok']);

    expect(Event::search('caz')->pluck('id')->all())->toBe([$match->id])
        ->and(Event::search(null)->count())->toBe(2)
        ->and(Event::search('')->count())->toBe(2);
});

it('filters by category slug', function () {
    $music = Category::factory()->create(['slug' => 'muzik']);
    $match = Event::factory()->for($music)->create();
    Event::factory()->create();

    expect(Event::inCategory('muzik')->pluck('id')->all())->toBe([$match->id])
        ->and(Event::inCategory(null)->count())->toBe(2);
});

it('filters by start date, including both end days', function () {
    $this->travelTo('2027-01-01 12:00');
    $first = Event::factory()->startingAt(CarbonImmutable::parse('2027-02-10 00:00'))->create();
    $last = Event::factory()->startingAt(CarbonImmutable::parse('2027-02-12 23:30'))->create();
    $later = Event::factory()->startingAt(CarbonImmutable::parse('2027-02-13 00:00'))->create();

    $from = CarbonImmutable::parse('2027-02-10 15:00');
    $to = CarbonImmutable::parse('2027-02-12 09:00');

    expect(Event::startingBetween($from, $to)->pluck('id')->all())->toBe([$first->id, $last->id])
        ->and(Event::startingBetween($to->addDay(), null)->pluck('id')->all())->toBe([$later->id])
        ->and(Event::startingBetween(null, null)->count())->toBe(3);
});

it('counts only active registrations towards the capacity', function () {
    $event = Event::factory()->create();
    Registration::factory()->count(2)->for($event)->create();
    Registration::factory()->cancelled()->for($event)->create();

    expect(Event::withCount('activeRegistrations')->sole()->active_registrations_count)->toBe(2);
});

it('cannot hold two registrations of the same user', function () {
    $registration = Registration::factory()->create();

    expect(fn () => Registration::factory()->for($registration->event)->for($registration->user)->create())
        ->toThrow(UniqueConstraintViolationException::class);
});

it('keeps showing the organizer after their account is deleted', function () {
    $event = Event::factory()->create();
    $event->organizer->delete();

    expect($event->fresh()->organizer)->toBeInstanceOf(User::class);
});

it('is over only once its end time has passed', function () {
    $this->freezeSecond();
    $now = CarbonImmutable::now();
    $running = Event::factory()->create(['starts_at' => $now->subHour(), 'ends_at' => $now->addSecond()]);
    $over = Event::factory()->create(['starts_at' => $now->subHour(), 'ends_at' => $now]);

    expect(Event::notEnded()->pluck('id')->all())->toBe([$running->id])
        ->and(Event::ended()->pluck('id')->all())->toBe([$over->id]);
});

it('rounds the occupancy down so that only a full event reads 100%', function (int $taken, int $percentage) {
    $event = Event::factory()->make(['capacity' => 200])->setAttribute('active_registrations_count', $taken);

    expect($event->occupancyPercentage())->toBe($percentage);
})->with([[0, 0], [1, 0], [100, 50], [199, 99], [200, 100]]);

it('never shows a negative number of free seats', function () {
    $event = Event::factory()->make(['capacity' => 2])->setAttribute('active_registrations_count', 3);

    expect($event->remainingSeats())->toBe(0)->and($event->isFull())->toBeTrue();
});
