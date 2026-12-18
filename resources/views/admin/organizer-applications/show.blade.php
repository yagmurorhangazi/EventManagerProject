@use('App\Enums\ApplicationStatus')

<x-page :title="$application->user->name">
    <x-slot:actions>
        <x-status-badge :status="$application->status" class="fs-6" />
    </x-slot>

    <div class="form-panel">
        <x-card :title="__('validation.attributes.motivation')" class="mb-4">
            <p class="text-secondary small">{{ $application->user->email }} · {{ $application->created_at->isoFormat('LLL') }}</p>
            <p class="preserve-lines mb-0">{{ $application->motivation }}</p>
        </x-card>

        <x-card :title="__('organizer_applications.decision')">
            @if ($application->status === ApplicationStatus::Pending)
                <form method="POST" action="{{ route('admin.organizer-applications.update', $application) }}">
                    @csrf
                    @method('PUT')
                    <x-form.textarea name="review_note" :help="__('organizer_applications.note_help')" maxlength="500" rows="3" />
                    <button class="btn btn-primary" type="submit" name="status" value="{{ ApplicationStatus::Approved->value }}">{{ __('organizer_applications.approve') }}</button>
                    <button class="btn btn-outline-danger" type="submit" name="status" value="{{ ApplicationStatus::Rejected->value }}">{{ __('organizer_applications.reject') }}</button>
                </form>
            @else
                <p class="mb-0">{{ __('organizer_applications.reviewed_by', ['name' => $application->reviewer?->name, 'date' => $application->reviewed_at?->isoFormat('LLL')]) }}</p>
                @if ($application->review_note)
                    <p class="preserve-lines text-secondary mt-3 mb-0">{{ $application->review_note }}</p>
                @endif
            @endif
        </x-card>
    </div>
</x-page>
