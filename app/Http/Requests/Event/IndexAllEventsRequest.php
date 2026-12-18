<?php

namespace App\Http\Requests\Event;

use App\Enums\EventStatus;
use App\Models\Event;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class IndexAllEventsRequest extends FormRequest
{
    protected $redirectRoute = 'admin.events.index';

    public function authorize(): bool
    {
        return Gate::allows('viewAny', Event::class);
    }

    /**
     * @return array<string, list<mixed>>
     */
    public function rules(): array
    {
        return [
            'q' => ['nullable', 'string', 'max:100'],
            'status' => ['nullable', Rule::enum(EventStatus::class)],
        ];
    }
}
