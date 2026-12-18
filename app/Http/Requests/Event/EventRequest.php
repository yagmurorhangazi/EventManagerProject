<?php

namespace App\Http\Requests\Event;

use App\Enums\EventStatus;
use App\Models\Category;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

abstract class EventRequest extends FormRequest
{
    private const string DATE_FORMAT = 'Y-m-d\TH:i';

    private const int MAX_CAPACITY = 100_000;

    private const int MAX_COVER_IMAGE_KILOBYTES = 2048;

    /**
     * @return array<string, list<mixed>>
     */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:150'],
            'category_id' => ['required', 'integer', Rule::exists(Category::class, 'id')->withoutTrashed()],
            'description' => ['required', 'string', 'max:5000'],
            'venue' => ['required', 'string', 'max:150'],
            'address' => ['required', 'string', 'max:500'],
            'starts_at' => ['required', 'date_format:'.self::DATE_FORMAT],
            'ends_at' => ['required', 'date_format:'.self::DATE_FORMAT, 'after:starts_at'],
            'capacity' => ['required', 'integer', 'between:1,'.self::MAX_CAPACITY],
            // "image" SVG'yi reddeder, "mimes" uzantıya değil dosyanın içeriğine bakar.
            'cover_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:'.self::MAX_COVER_IMAGE_KILOBYTES],
            // İptal, ayrı bir işlemdir (bkz. CancelEventAction).
            'status' => ['required', Rule::enum(EventStatus::class)->except(EventStatus::Cancelled)],
        ];
    }

    /**
     * Etkinliğin sütunlarına yazılacak veriler; yüklenen dosya ayrı ele alınır.
     *
     * @return array<string, mixed>
     */
    public function eventData(): array
    {
        return $this->safe()->except('cover_image');
    }
}
