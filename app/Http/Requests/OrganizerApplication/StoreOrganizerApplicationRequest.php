<?php

namespace App\Http\Requests\OrganizerApplication;

use App\Models\OrganizerApplication;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;

class StoreOrganizerApplicationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return Gate::allows('create', OrganizerApplication::class);
    }

    /**
     * @return array<string, list<string>>
     */
    public function rules(): array
    {
        return [
            'motivation' => ['required', 'string', 'min:30', 'max:1000'],
        ];
    }
}
