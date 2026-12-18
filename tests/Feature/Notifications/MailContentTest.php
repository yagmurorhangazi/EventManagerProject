<?php

use App\Models\Event;
use App\Models\OrganizerApplication;
use App\Models\User;
use App\Notifications\EventCancelledNotification;
use App\Notifications\OrganizerApplicationReviewedNotification;
use App\Notifications\QueuedMailNotification;
use App\Notifications\RegistrationCancelledNotification;
use App\Notifications\RegistrationConfirmedNotification;
use Carbon\CarbonImmutable;

function renderedMail(QueuedMailNotification $notification): string
{
    return (string) $notification->toMail(User::factory()->make())->render();
}

beforeEach(function () {
    $this->event = Event::factory()->startingAt(CarbonImmutable::parse('2027-03-05 20:00'))->create([
        'title' => 'Caz Gecesi',
        'slug' => 'caz-gecesi',
        'venue' => 'İskele Sahne',
        'address' => 'Beşiktaş / İstanbul',
    ]);
});

it('confirms a registration with everything needed to get there', function () {
    $notification = new RegistrationConfirmedNotification($this->event);

    expect($notification->toMail(User::factory()->make())->subject)->toBe('Kaydın alındı: Caz Gecesi')
        ->and(renderedMail($notification))
        ->toContain('5 Mart 2027 Cuma, 20:00', 'İskele Sahne, Beşiktaş / İstanbul', route('events.show', $this->event));
});

it('confirms the cancellation of a registration', function () {
    $notification = new RegistrationCancelledNotification($this->event);

    expect($notification->toMail(User::factory()->make())->subject)->toBe('Kaydın iptal edildi: Caz Gecesi')
        ->and(renderedMail($notification))
        ->toContain('Caz Gecesi', __('notifications.registration_cancelled.outro'), route('events.show', $this->event));
});

it('does not link to the page of a cancelled event, which may have been deleted', function () {
    expect(renderedMail(new EventCancelledNotification($this->event)))
        ->toContain('Caz Gecesi', '5 Mart 2027 Cuma, 20:00', route('events.index'))
        ->not->toContain(route('events.show', $this->event));
});

it('tells applicants the decision and the reason of a rejection', function () {
    $approved = OrganizerApplication::factory()->approved()->create();
    $rejected = OrganizerApplication::factory()->rejected()->create(['review_note' => 'Örnek etkinlik ekle.']);

    expect(renderedMail(new OrganizerApplicationReviewedNotification($approved)))->toContain(route('manage.events.create'))
        ->and(renderedMail(new OrganizerApplicationReviewedNotification($rejected)))
        ->toContain('Örnek etkinlik ekle.', route('organizer-application.create'))
        ->not->toContain(route('manage.events.create'));
});

it('never turns an event title into a link or markup', function () {
    $this->event->title = '[Hediye](https://kotu.test) <img src=x>';

    expect(renderedMail(new RegistrationConfirmedNotification($this->event)))
        ->toContain('[Hediye](https://kotu.test)')
        ->not->toContain('href="https://kotu.test"')
        ->not->toContain('<img src=x>');
});
