<?php

namespace App\Actions\Events;

use App\Contracts\ImageStorage;
use App\Enums\EventStatus;
use App\Exceptions\CapacityBelowRegistrationsException;
use App\Exceptions\InvalidEventStatusTransitionException;
use App\Models\Event;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;

class UpdateEventAction
{
    public function __construct(private readonly ImageStorage $images) {}

    /**
     * @param  array<string, mixed>  $data
     *
     * @throws CapacityBelowRegistrationsException
     * @throws InvalidEventStatusTransitionException
     */
    public function execute(Event $event, array $data, ?UploadedFile $coverImage = null): void
    {
        DB::transaction(function () use ($event, $data, $coverImage) {
            // Kayıt alan Action da aynı satırı kilitler; kapasite denetimi ile yeni kayıtlar çakışmaz.
            $event = Event::query()->lockForUpdate()->findOrFail($event->id);

            $this->ensureStatusCanChange($event, EventStatus::from($data['status']));

            if ($data['capacity'] < $event->activeRegistrations()->count()) {
                throw new CapacityBelowRegistrationsException;
            }

            if ($coverImage) {
                $data['cover_image_path'] = $this->replaceCoverImage($event, $coverImage);
            }

            $event->update($data);
        });
    }

    private function ensureStatusCanChange(Event $event, EventStatus $next): void
    {
        if ($event->status !== $next && ! $event->status->canTransitionTo($next)) {
            throw new InvalidEventStatusTransitionException;
        }
    }

    private function replaceCoverImage(Event $event, UploadedFile $coverImage): string
    {
        $previousPath = $event->cover_image_path;

        if ($previousPath) {
            // Güncelleme geri alınırsa eski görsel yerinde kalmalı.
            DB::afterCommit(fn () => $this->images->delete($previousPath));
        }

        return $this->images->store($coverImage, Event::COVER_IMAGE_DIRECTORY);
    }
}
