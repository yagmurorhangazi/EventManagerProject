<?php

namespace App\Http\Requests\Event;

use Illuminate\Foundation\Http\FormRequest;

class BrowseEventsRequest extends FormRequest
{
    /** Geçersiz filtreyle açılan adres kendine geri dönüp döngüye girmesin. */
    protected $redirectRoute = 'events.index';

    /**
     * @return array<string, list<string>>
     */
    public function rules(): array
    {
        return [
            'q' => ['nullable', 'string', 'max:100'],
            'category' => ['nullable', 'string', 'max:100'],
            'from' => ['nullable', 'date_format:Y-m-d'],
            'to' => ['nullable', 'date_format:Y-m-d', 'after_or_equal:from'],
        ];
    }
}
