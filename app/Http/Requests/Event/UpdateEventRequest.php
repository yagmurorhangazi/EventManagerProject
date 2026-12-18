<?php

namespace App\Http\Requests\Event;

use Illuminate\Support\Facades\Gate;

class UpdateEventRequest extends EventRequest
{
    public function authorize(): bool
    {
        return Gate::allows('update', $this->route('event'));
    }
}
