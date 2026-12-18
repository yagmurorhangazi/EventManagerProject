<?php

namespace App\Http\Requests\OrganizerApplication;

use App\Enums\ApplicationStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class ReviewOrganizerApplicationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return Gate::allows('review', $this->route('application'));
    }

    /**
     * @return array<string, list<mixed>>
     */
    public function rules(): array
    {
        return [
            'status' => ['required', Rule::enum(ApplicationStatus::class)->except(ApplicationStatus::Pending)],
            'review_note' => [
                Rule::requiredIf($this->input('status') === ApplicationStatus::Rejected->value),
                'nullable', 'string', 'max:500',
            ],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return ['review_note.required' => __('organizer_applications.note_required')];
    }
}
