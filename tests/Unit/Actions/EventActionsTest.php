<?php

use App\Actions\Events\CancelEventAction;
use App\Actions\Events\CreateEventAction;
use App\Actions\Events\DeleteEventAction;
use App\Actions\Events\UpdateEventAction;
use App\Contracts\ImageStorage;
use App\Enums\EventStatus;
use App\Exceptions\CapacityBelowRegistrationsException;
use App\Exceptions\InvalidEventStatusTransitionException;
use App\Models\Category;
use App\Models\Event;
use App\Models\Registration;
use App\Models\User;
use App\Notifications\EventCancelledNotification;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Notification;
use Tests\Support\InMemoryImageStorage;

beforeEach(function () {
    Notification::fake();
    $this->images = new InMemoryImageStorage;
    $this->app->instance(ImageStorage::class, $this->images);
});

/** Güncelleme verisi: verilen alanlar dışında etkinlik olduğu gibi kalır. */
function changes(Event $event, array $changes = []): array
{
    return [...$event->only('title', 'capacity'), 'status' => $event->status->value, ...$changes];
}

describe('create', function () {
    it('creates an event for the organizer with a unique slug and a cover', function () {
        Event::factory()->create(['slug' => 'caz-gecesi']);
        $organizer = User::factory()->organizer()->create();

        $event = app(CreateEventAction::class)->execute($organizer, [
            ...Arr::except(Event::factory()->raw(['category_id' => Category::factory()->create()->id]), 'organizer_id'),
            'title' => 'Caz Gecesi',
            'status' => EventStatus::Draft->value,
        ], UploadedFile::fake()->image('kapak.jpg'));

        expect($event->fresh())
            ->organizer_id->toBe($organizer->id)
            ->slug->toBe('caz-gecesi-2')
            ->status->toBe(EventStatus::Draft)
            ->cover_image_path->toBe($this->images->paths[0]);
    });
});

describe('update', function () {
    it('keeps the slug when the title changes', function () {
        $event = Event::factory()->create(['slug' => 'eski-baslik']);

        app(UpdateEventAction::class)->execute($event, changes($event, ['title' => 'Yeni Başlık']));

        expect($event->fresh())->title->toBe('Yeni Başlık')->slug->toBe('eski-baslik');
    });

    it('replaces the cover and deletes the old file', function () {
        $oldPath = $this->images->store(UploadedFile::fake()->image('eski.jpg'), Event::COVER_IMAGE_DIRECTORY);
        $event = Event::factory()->create(['cover_image_path' => $oldPath]);

        app(UpdateEventAction::class)->execute($event, changes($event), UploadedFile::fake()->image('yeni.jpg'));

        expect($event->fresh()->cover_image_path)->not->toBe($oldPath)
            ->and($this->images->paths)->toBe([$event->fresh()->cover_image_path]);
    });

    it('keeps the cover when no new file is given', function () {
        $event = Event::factory()->create(['cover_image_path' => 'event-covers/mevcut.jpg']);

        app(UpdateEventAction::class)->execute($event, changes($event));

        expect($event->fresh()->cover_image_path)->toBe('event-covers/mevcut.jpg');
    });

    it('allows lowering the capacity down to the number of active registrations', function () {
        $event = Event::factory()->create(['capacity' => 10]);
        Registration::factory()->count(3)->for($event)->create();
        Registration::factory()->cancelled()->for($event)->create();

        app(UpdateEventAction::class)->execute($event, changes($event, ['capacity' => 3]));
        expect($event->fresh()->capacity)->toBe(3);

        expect(fn () => app(UpdateEventAction::class)->execute($event, changes($event, ['capacity' => 2])))
            ->toThrow(CapacityBelowRegistrationsException::class);
        expect($event->fresh()->capacity)->toBe(3);
    });

    it('does not touch any file when a rule is broken', function () {
        $event = Event::factory()->create(['cover_image_path' => $this->images->store(UploadedFile::fake()->image('a.jpg'), 'event-covers')]);
        $before = $this->images->paths;

        expect(fn () => app(UpdateEventAction::class)->execute(
            $event, changes($event, ['status' => EventStatus::Draft->value]), UploadedFile::fake()->image('b.jpg'),
        ))->toThrow(InvalidEventStatusTransitionException::class);

        expect($this->images->paths)->toBe($before)
            ->and($event->fresh()->status)->toBe(EventStatus::Published);
    });

    it('publishes a draft', function () {
        $event = Event::factory()->draft()->create();

        app(UpdateEventAction::class)->execute($event, changes($event, ['status' => EventStatus::Published->value]));

        expect($event->fresh()->status)->toBe(EventStatus::Published);
    });
});

describe('cancel', function () {
    it('cancels a published event and tells the people who hold a seat', function () {
        $event = Event::factory()->create();
        $attendees = Registration::factory()->count(2)->for($event)->create()->pluck('user');
        Registration::factory()->cancelled()->for($event)->create();
        Registration::factory()->create();

        app(CancelEventAction::class)->execute($event);

        expect($event->fresh()->status)->toBe(EventStatus::Cancelled);
        Notification::assertSentTo($attendees, EventCancelledNotification::class);
        Notification::assertCount(2);
    });

    it('refuses drafts and already cancelled events', function (string $state) {
        $event = Event::factory()->{$state}()->create();

        expect(fn () => app(CancelEventAction::class)->execute($event))
            ->toThrow(InvalidEventStatusTransitionException::class);
    })->with(['draft', 'cancelled']);
});

describe('delete', function () {
    it('tells the people who hold a seat when the event was still to come', function () {
        $registration = Registration::factory()->create();

        app(DeleteEventAction::class)->execute($registration->event);

        $this->assertSoftDeleted($registration->event);
        Notification::assertSentTo($registration->user, EventCancelledNotification::class);
        Notification::assertCount(1);
    });

    it('stays silent about past events and events that were already cancelled', function (string $state) {
        $event = Registration::factory()->for(Event::factory()->{$state}())->create()->event;

        app(DeleteEventAction::class)->execute($event);

        $this->assertSoftDeleted($event);
        Notification::assertNothingSent();
    })->with(['past', 'cancelled']);
});
