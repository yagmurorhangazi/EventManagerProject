<?php

namespace App\Http\Requests\Event;

use App\Models\Event;
use Illuminate\Support\Facades\Gate;

class StoreEventRequest extends EventRequest
{
    public function authorize(): bool
    {
        return Gate::allows('create', Event::class);
    }

    public function rules(): array
    {
        $rules = parent::rules();

        // Yalnızca yeni etkinlikte aranır: başlamış bir etkinliğin metni sonradan düzeltilebilmeli.
        $rules['starts_at'][] = 'after:now';

        return $rules;
    }
}
