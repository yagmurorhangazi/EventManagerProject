<?php

namespace App\Actions\Events;

use App\Contracts\ImageStorage;
use App\Models\Event;
use App\Models\User;
use App\Services\SlugGenerator;
use Illuminate\Http\UploadedFile;

class CreateEventAction
{
    public function __construct(
        private readonly SlugGenerator $slugs,
        private readonly ImageStorage $images,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public function execute(User $organizer, array $data, ?UploadedFile $coverImage = null): Event
    {
        return $organizer->organizedEvents()->create([
            ...$data,
            'slug' => $this->slugs->generate(Event::class, $data['title']),
            'cover_image_path' => $coverImage ? $this->images->store($coverImage, Event::COVER_IMAGE_DIRECTORY) : null,
        ]);
    }
}
